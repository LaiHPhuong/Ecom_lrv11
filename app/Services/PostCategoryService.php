<?php

namespace App\Services;

use App\Services\Interfaces\PostCategoryServiceInterface;

use App\Models\PostCategory;

use App\Repositories\Interfaces\PostCategoryRepositoryInterface as PostCategoryRepository;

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

use App\Classes\Nestedsetbie;

/**
 * Class PostCategoryService
 * @package App\Services
 */
class PostCategoryService extends BaseService implements PostCategoryServiceInterface
{
    protected $postCategoryRepository;

    public function __construct(
        PostCategoryRepository $postCategoryRepository,
     ){
        $this->postCategoryRepository = $postCategoryRepository;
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
            $perpage = 10;
        } 
        $extend = [
            'path' => 'postcategory/index',
        ];
        $data = $this->postCategoryRepository->pagination(
            $select,
            $condition,
            $perpage,
            $extend,
            [
                'post_categorys.lft' , 'ASC'
            ],
            [
                ['post_categorys_translations as tb2', 'tb2.post_category_id', '=' ,'post_categorys.id']
            ],
            [],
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
                'parent_id',
                
                'canonical',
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

            if($payload['album']!=''){
                $payload['album'] = json_encode($payload['album']);
            }
            
            $payload['user_id'] = Auth::id();

            // 1. Tạo bài viết chính
            $insert = $this->postCategoryRepository->create($payload);

            // 2. Lưu nội dung cho từng ngôn ngữ
            if($insert->id > 0){

                foreach ($request->translations as $languageId_key => $translation) {
                    if (!empty($translation['name']) ) {

                        $payloadTranslations=[
                            'name' => $translation['name'],
                            'description' => $translation['description'],
                            'content' => $translation['content'],

                            'post_category_id' => $insert->id,
                            'language_id' => $languageId_key,
                        ];

                        $insert->M_translations()->create($payloadTranslations);
                    }
                }
            }

            // 3. Tính toán lại nestedset
            if($insert->id > 0){
                $this->nestedset = new Nestedsetbie([
                    'table' => 'post_categorys',
                    'foreignkey' => 'post_category_id',
                    'language_id' => $languageId,
                ]);

                $this->nestedset->Get();
                $this->nestedset->Recursive(0, $this->nestedset->Set());
                $this->nestedset->Action();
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
            $payload = $request->only([
                'parent_id',

                'canonical',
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

            if($payload['album']==NULL){
                $payload['album'] = $payload['album'];
            }else{
                $payload['album'] = json_encode($payload['album']);
            }
            $payload['user_id'] = Auth::id();


            // 1. Cập nhật bài viết chính
            $update = $this->postCategoryRepository->update($id, $payload);

            // 2. Lưu nội dung cho từng ngôn ngữ
            if($update==TRUE){

                foreach ($request->translations as $languageId_key => $translation) {
                    // Nếu có nhập name => cập nhật hoặc thêm mới
                    if (!empty($translation['name']) ) {

                        $conditionTranslations = [
                            'post_category_id' => $id,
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

            }

            // 3. Tính toán lại nestedset
            if($update==TRUE){
                $this->nestedset = new Nestedsetbie([
                    'table' => 'post_categorys',
                    'foreignkey' => 'post_category_id',
                    'language_id' => $languageId,
                ]);

                $this->nestedset->Get();
                $this->nestedset->Recursive(0, $this->nestedset->Set());
                $this->nestedset->Action();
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
            //$delete = $this->postCategoryRepository->forceDelete($id);
            $delete = $this->postCategoryRepository->delete($id);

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
            
            $update_Status = $this->postCategoryRepository->update($post['modelId'], $payload);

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
            $update_StatusAll = $this->postCategoryRepository->updateByWhereIn('id',$post['id'], $payload);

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
            'post_categorys.id',
            'post_categorys.level',
            'post_categorys.image',
            'post_categorys.icon',
            'post_categorys.order',
            'post_categorys.publish',
            'post_categorys.canonical',

            'tb2.name',
            'tb2.created_at',
            'tb2.updated_at',
        ];
    }
}