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
            //['tb2.language_id' ,'=', $languageId],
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
            ],
            [
                // relation
            ],
        );
        //dd($data);
        return $data;
    }

    // Thêm mới
    public function create($request, $languageId)
    {
        DB::beginTransaction();
        try {
            $payload = $request->only(
                [
                    'name', 'keyword', 'description', 'setting', 'publish',
                ]
            );
            $payload['album'] = $this->handleSlideItem($request->input('slide'), $languageId);
            $payload['user_id'] = Auth::id();
            
            //dd($payload);
            $insert = $this->slideRepository->create($payload);    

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
            $slide = $this->slideRepository->findById($id);
            $slideItem = $slide->album;
            unset($slideItem[$languageId]);

            // unset đề xóa phần tử có key là $languageId ra khỏi mảng $slideItem 
            //  VD: $slideItem: 'vn' => [ 1 2 3], 'en' => [ 4 5 6], unset($slideItem['vn']);
            //      $slideItem: 'en' => [ 4 5 6],

            $payload = $request->only(
                [
                    'name', 'keyword', 'description', 'setting', 'publish',
                ]
            );
            $payload['album'] = $this->handleSlideItem($request->input('slide'), $languageId) + $slideItem;
            $payload['user_id'] = Auth::id();

            $update = $this->slideRepository->update($id, $payload);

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
    
    //Xử lý mạng lưu theo từng ngôn ngữ
    private function handleSlideItem($payload, $languageId){
        $temp = [];
        foreach($payload['image'] as $key => $val){
            $temp[$languageId][] = [
                'image' => $val,
                'description' => $payload['description'][$key],
                'canonical' => $payload['canonical'][$key],
                'window' => $payload['window'][$key],
                'name' => $payload['name'][$key],
                'alt' => $payload['alt'][$key],  
            ];
        }
        return $temp;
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
            'slides.album',
            'slides.setting',
            'slides.publish',
        ];
    }

    // ajax sắp xếp ảnh ở danh sách trang index
    public function orderSlideIndex($data, $languageId){
        $slideId = $data[0]['id'];
        
        $temp = array_map(function($item){
            unset($item['id']);
            return $item;
        }, $data);

        //dd($temp);
        $slide = $this->slideRepository->findById($slideId);
        $slideItem = $slide->album;
        unset($slideItem[$languageId]);

        $payload['album'][$languageId] = $temp + $slideItem;
        $slide = $this->slideRepository->update($slideId, $payload);
    }
}