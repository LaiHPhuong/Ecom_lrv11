<?php

namespace App\Services;

use App\Services\Interfaces\SlideServiceInterface;

use App\Models\Slide;

use App\Repositories\Interfaces\SlideRepositoryInterface as SlideRepository;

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

/**
 * Class SlideService
 * @package App\Services
 */
class SlideService extends BaseService implements SlideServiceInterface
{
    protected $slideRepository;

    public function __construct(
        SlideRepository $slideRepository,
     ){
        $this->slideRepository = $slideRepository;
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
            $perpage = 5;
        } 
        $extend = [
            'path' => 'slide/index',
            'groupBy' => $this->paginateSelect()
        ];
        $data = $this->slideRepository->pagination(
            $select,
            $condition,
            $perpage,
            $extend,
            [
                'slides.id' , 'DESC'
            ],
            [
                // join
                ['slides_translations as tb2', 'tb2.slide_id', '=' ,'slides.id'],
            ],
            [
                // relation
            ],
        );
        //dd($data);
        return $data;
    }

    // Thêm mới
    public function create($request)
    {
        DB::beginTransaction();
        try {
            $payload = $request->only(
                [
                    'name', 'keyword', 'description', 'setting', 'publish',
                ]
            );

            $payload['user_id'] = Auth::id();

            
            
            // 1. Tạo bài viết chính
            $insert = $this->slideRepository->create($payload);  
            
            // 2. Lưu nội dung cho từng ngôn ngữ
            if($insert->id > 0){
                foreach ($request->translations as $languageId_key => $translation) {
                    if (!empty($translation['image']) ) {

                        $payloadTranslations=[
                            'album' => [
                                'image' => $translation['image'] ?? [],
                                'name' => $translation['name'] ?? [],
                                'description' => $translation['description'] ?? [],
                                'button' => $translation['button'] ?? [],
                                'url' => $translation['url'] ?? [],
                                'window' => $translation['window'] ?? [],
                            ],
                            'slide_id' => $insert->id,
                            'language_id' => $languageId_key,
                        ];

                        $insert->M_translations()->create($payloadTranslations);
                    }
                }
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
    public function update($id, $request)
    {
        DB::beginTransaction();
        try {
            $slide = $this->slideRepository->findById($id);
            $slideItem = $slide->album;

            $payload = $request->only(
                [
                    'name', 'keyword', 'description', 'setting', 'publish',
                ]
            );

            $payload['user_id'] = Auth::id();

            // 1. Cập nhật bài viết chính
            $update = $this->slideRepository->update($id, $payload);

            // 2. Lưu nội dung cho từng ngôn ngữ
            if($update==TRUE){

                foreach ($request->translations as $languageId_key => $translation) {
                    // Nếu có nhập name => cập nhật hoặc thêm mới
                    if (!empty($translation['image']) ) {

                        $conditionTranslations = [
                            'slide_id' => $id,
                            'language_id' => $languageId_key,
                        ];

                        $payloadTranslations=[
                            'album' => [
                                'image' => $translation['image'] ?? [],
                                'name' => $translation['name'] ?? [],
                                'description' => $translation['description'] ?? [],
                                'button' => $translation['button'] ?? [],
                                'url' => $translation['url'] ?? [],
                                'window' => $translation['window'] ?? [],
                            ],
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
            //$delete = $this->slideCatelogueRepository->forceDelete($id);
            $delete = $this->slideRepository->delete($id);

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

    public function updateStatus($slide = [])
    {
        DB::beginTransaction();
        try {
            $payload = [
                $slide['field'] => (($slide['value']==1)?0:1)
            ];

            //$payload[$slide['field']] = (($slide['value']==1)?0:1);
            
            $update_Status = $this->slideRepository->update($slide['modelId'], $payload);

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

    public function updateStatusAll($slide = [])
    {
        DB::beginTransaction();
        try {
            $payload = [
                $slide['field'] => $slide['value'],
            ];
            //Tìm cột id có mảng [1,2,3,...] Cập nhật $payload
            $update_StatusAll = $this->slideRepository->updateByWhereIn('id',$slide['id'], $payload);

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
            'slides.id',
            'slides.name',
            'slides.keyword',
            'slides.description',
            'slides.setting',
            'slides.publish',

            'tb2.album',
            'tb2.created_at',
            'tb2.updated_at',
        ];
    }

    // ajax sắp xếp ảnh ở danh sách trang index
    public function orderSlideIndex($data, $languageId)
    {

        //dd($data);
        
        $slideId = $data[0]['id'];
        
        // $temp = array_map(function($item){
        //     unset($item['id']);
        //     return $item;
        // }, $data);

        $converted = [
            'image' => [],
            'name' => [],
            'description' => [], // từ 'alt'
            'button' => [],      // từ 'description'
            'url' => [],         // từ 'canonical'
            'window' => [],
        ];

        // Lặp và đưa vào đúng vị trí
        foreach ($data as $item) {
            $converted['image'][] = $item['image'];
            $converted['name'][] = $item['name'];
            $converted['description'][] = $item['alt'];          // map alt → description
            $converted['button'][] = $item['description'];       // map description → button
            $converted['url'][] = $item['canonical'];            // map canonical → url
            $converted['window'][] = $item['window'];
        }

        //dd($converted);

        $slide = $this->slideRepository->findById($slideId);

        ///dd(['album' => $converted]);

        $slide->M_translations()->where('language_id', $languageId)->update(['album' => $converted]);
    }
}