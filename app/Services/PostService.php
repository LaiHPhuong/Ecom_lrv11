<?php

namespace App\Services;

use App\Services\Interfaces\PostServiceInterface;

use App\Models\Post;

use App\Repositories\Interfaces\PostRepositoryInterface as PostRepository;

// sử dụng thư viện DB để lấy dữ liệu
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
// Password
use Illuminate\Support\Facades\Hash;

//sử dụng thư viện Carbon để format ngày tháng năm, fix timezone trong AppServiceProvider.php
use Illuminate\Support\Carbon;

//gọi thông tin tài khoản
use Illuminate\Support\Facades\Auth;

use App\Services\BaseService;


//use App\Repositories\Interfaces\ActivityLogRepositoryInterface as ActivityLogRepository;

/**
 * Class PostService
 * @package App\Services
 */
class PostService extends BaseService implements PostServiceInterface
{
    protected $postRepository;

    //protected $activityLogRepository;

    public function __construct(
        PostRepository $postRepository,

        //ActivityLogRepository $activityLogRepository,
     ){
        $this->postRepository = $postRepository;

        //$this->activityLogRepository = $activityLogRepository;
    }

    public function paginate($request, $languageId)
    {   
        //$select = ['*'];
        $select = $this->paginateSelect();
        $condition['keyword'] = addslashes($request->input('keyword'));
        $condition['publish_filter'] = $request->integer('publish_filter');
        $condition['where'] = [
            ['tb2.language_id' ,'=', $languageId],
            //[vân vân và mây mây],
        ];
        if($request->input('perpage')){
            $perpage = (int)$request->input('perpage');
        }else{
            $perpage = 20;
        } 
        $extend = [
            'path' => 'post/index',
            'groupBy' => $this->paginateSelect()
        ];
        $data = $this->postRepository->pagination(
            $select,
            $condition,
            $perpage,
            $extend,
            [
                'posts.id' , 'DESC'
            ],
            [
                ['posts_translations as tb2', 'tb2.post_id', '=' ,'posts.id'],
                ['posts_category_post as tb3', 'posts.id', '=', 'tb3.post_id']
            ],
            [
                'M_posts_category_post' => fn($q) => $q->withFallbackTranslation(),
            ],
            $this->whereRaw($request)
        );
        //dd($data);
        return $data;
    }

    // Thêm mới
    public function create($request, $languageId)
    {
        DB::beginTransaction();
        try {
            $payload = $request->only([
                'post_category_id',
                
                'canonical',
                'view',
                'meta_title',
                'image',
                'icon',
                'album',
                'meta_title',
                'meta_description',
                'meta_keyword',
                'order',
                'publish',
                'follow'
            ]);

            // Kiểm tra và xử lý album
            if (isset($payload['album']) && !empty($payload['album'])) {
                // Nếu album tồn tại và không rỗng, mã hóa nó thành JSON
                $payload['album'] = json_encode($payload['album']);
            } else {
                // Nếu không có album, gán giá trị null
                $payload['album'] = null;
            }
            
            $payload['user_id'] = Auth::id();

            // 1. Tạo bài viết chính
            $insert = $this->postRepository->create($payload);

            // 2. Lưu nội dung cho từng ngôn ngữ
            if($insert->id > 0){

                foreach ($request->translations as $languageId_key => $translation) {
                    if (!empty($translation['name']) ) {

                        $payloadTranslations=[
                            'name' => $translation['name'],
                            'description' => $translation['description'],
                            'content' => $translation['content'],

                            'post_id' => $insert->id,
                            'language_id' => $languageId_key,
                        ];

                        $insert->M_translations()->create($payloadTranslations);
                    }
                }

                $category = $this->category_request($request);
                //insert vào bảng posts_category_post
                $insert->M_posts_category_post()->sync($category);

                // ghi log
                // $now = Carbon::now()->format('H:i:s');
                // $action = $now . " Thêm bài viết " . $insert->id;
                // $this->activityLogRepository->logInsert(Auth::id(),$action);
            }

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            // Log::error($e->getMessage());
            echo $e->getMessage();
            die();
            return false;
        }
    }

    // Cập nhật
    public function update($id, $request, $languageId)
    {
        DB::beginTransaction();
        try {
            //tìm dữ liệu dựa vào id trước
            $post = $this->postRepository->findById($id);
            
            $payload = $request->only([
                'post_category_id',
                
                'canonical',
                'view',
                'meta_title',
                'image',
                'icon',
                'album',
                'meta_title',
                'meta_description',
                'meta_keyword',
                'order',
                'publish',
                'follow'
            ]);

            // Kiểm tra và xử lý album
            if (isset($payload['album']) && !empty($payload['album'])) {
                // Nếu album tồn tại và không rỗng, mã hóa nó thành JSON
                $payload['album'] = json_encode($payload['album']);
            } else {
                // Nếu không có album, gán giá trị null
                $payload['album'] = null;
            }

            $payload['user_id'] = Auth::id();

            // 1. Cập nhật bài viết chính
            $update = $this->postRepository->update($id, $payload);

            // 2. Lưu nội dung cho từng ngôn ngữ
            if($update==TRUE){

                foreach ($request->translations as $languageId_key => $translation) {
                    // Nếu có nhập name => cập nhật hoặc thêm mới
                    if (!empty($translation['name']) ) {

                        $conditionTranslations = [
                            'post_id' => $id,
                            'language_id' => $languageId_key,
                        ];

                        $payloadTranslations=[
                            'name' => $translation['name'],
                            'description' => $translation['description'],
                            'content' => $translation['content'],
                        ];

                        $update->M_translations()->updateOrCreate(
                            $conditionTranslations, // Điều kiện tìm kiếm (key-value)
                            $payloadTranslations // Dữ liệu để cập nhật nếu tìm thấy bản ghi
                        );
                    } else {
                        // Nếu name rỗng => xóa luôn bản dịch của ngôn ngữ này (nếu có)
                        $update->M_translations()->where('language_id', $languageId_key)->delete();
                    }
                }

                $category = $this->category_request($request);
                //insert vào bảng posts_category_post
                $post->M_posts_category_post()->sync($category);

                // ghi log
                // $now = Carbon::now()->format('H:i:s');
                // $action = $now . " Sửa bài viết " . $id;
                // $this->activityLogRepository->logInsert(Auth::id(),$action);
            }

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            // Log::error($e->getMessage());
            echo $e->getMessage();
            die();
            return false;
        }
    }

    // Xóa
    public function delete($id)
    {
        DB::beginTransaction();
        try {
            // xóa mềm khai báo SoftDeletes trong UserModel
            //$delete = $this->postCatelogueRepository->forceDelete($id);
            $delete = $this->postRepository->delete($id);

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            // Log::error($e->getMessage());
            echo $e->getMessage();
            die();
            return false;
        }
    }

    public function updateStatus($post = [])
    {
        DB::beginTransaction();
        try {
            $payload = [
                $post['field'] => (($post['value']==1)?0:1)
            ];

            //$payload[$post['field']] = (($post['value']==1)?0:1);
            
            $update_Status = $this->postRepository->update($post['modelId'], $payload);

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            // Log::error($e->getMessage());
            echo $e->getMessage();
            die();
            return false;
        }
    }

    public function updateStatusAll($post = [])
    {
        DB::beginTransaction();
        try {
            $payload = [
                $post['field'] => $post['value'],
            ];
            //Tìm cột id có mảng [1,2,3,...] Cập nhật $payload
            $update_StatusAll = $this->postRepository->updateByWhereIn('id',$post['id'], $payload);

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            // Log::error($e->getMessage());
            echo $e->getMessage();
            die();
            return false;
        }
    }

    public function deleteAll($post = [])
    {
        DB::beginTransaction();
        try {
            $payload = [
                $post['field'] => $post['value'],
            ];
            //Tìm cột id có mảng [1,2,3,...] Cập nhật $payload
            $update_StatusAll = $this->productRepository->updateByWhereIn('id',$post['id'], $payload);

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            // Log::error($e->getMessage());
            echo $e->getMessage();
            die();
            return false;
        }
    }

    private function paginateSelect() {
        return [
            'posts.id',
            'posts.canonical',
            'posts.image',
            'posts.icon',
            'posts.order',
            'posts.publish',

            'tb2.name',
            'tb2.created_at',
            'tb2.updated_at',
        ];
    }

    private function category_request($request){
        if($request->input('category') != null){
            return array_unique(array_merge($request->input('category'), [$request->input('post_category_id')]));
        }
        return [$request->input('post_category_id')];
    }

    private function whereRaw($request){
        $rawCondition = [];
        if($request->integer('post_category_id') > 0){
            $rawCondition['whereRaw'] = [
                [
                    'tb3.post_category_id IN (
                        SELECT id
                        FROM post_categorys
                        WHERE lft >= (SELECT lft FROM post_categorys as pc WHERE pc.id = ?)
                        AND rgt <= (SELECT rgt FROM post_categorys as pc WHERE pc.id = ?)
                    )',
                    [$request->integer('post_category_id'), $request->integer('post_category_id')]
                ]
            ];
        }
        return $rawCondition;
    }

    // FRONTEND
    public function paginateFE($request, $languageId, $postCategory = null, $extend = [], $page = 1, $rawQuery = TRUE){   

        $select = $this->paginateSelectFE();
        $condition = [
            'keyword' => addslashes($request->input('keyword')),
            'publish_filter' => $request->integer('publish_filter'),
            'where' => [
                ['tb2.language_id' ,'=', $languageId],
            ]
        ];
        
        $perpage = 8;

        $extend = [
            'path' => $extend['path'],
            'groupBy' => $this->paginateSelectFE()
        ];

        if($rawQuery){
            $rawQuery = $this->whereRawFE($request,$postCategory);
        }else{
            $rawQuery = [];
        }
        
        //dd($rawQuery);
        
        $data = $this->postRepository->pagination(
            $select,
            $condition,
            $perpage,
            $extend,
            [
                'posts.id' , 'DESC'
            ],
            [
                ['posts_translations as tb2', 'tb2.post_id', '=' ,'posts.id'],
                ['posts_category_post as tb3', 'posts.id', '=', 'tb3.post_id']
            ],
            [
                'M_posts_category_post' => fn($q) => $q->withFallbackTranslation(),
            ],
            $rawQuery
        );

        //dd($data);
        return $data;
    }

    private function whereRawFE($request, $postCategory = null){
        $rawCondition = [];
        if($request->integer('post_category_id') > 0 || !is_null($postCategory)){
            $catId = ($request->integer('post_category_id') > 0) ? $request->integer('post_category_id') : $postCategory->id;
            $rawCondition['whereRaw'] = [
                [
                    'tb3.post_category_id IN (
                        SELECT post_categorys.id
                        FROM post_categorys
                        WHERE lft >= (SELECT lft FROM post_categorys as pc WHERE pc.id = ?)
                        AND rgt <= (SELECT rgt FROM post_categorys as pc WHERE pc.id = ?)
                    )',
                    [$catId, $catId]
                ]
            ];
        }
        return $rawCondition;
    }

    private function paginateSelectFE() {
        return [
            'posts.id',
            'posts.canonical',
            'posts.image',
            'posts.icon',
            'posts.order',
            'posts.publish',

            'tb2.name',
            'tb2.description',
            'tb2.content',
            'tb2.created_at',
            'tb2.updated_at',

            // sẽ có 1 m_posts_category_count tương ứng với relations M_posts_category
        ];
    }
}