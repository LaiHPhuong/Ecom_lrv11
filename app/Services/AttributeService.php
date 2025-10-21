<?php

namespace App\Services;

use App\Services\Interfaces\AttributeServiceInterface;

use App\Models\Attribute;

use App\Repositories\Interfaces\AttributeRepositoryInterface as AttributeRepository;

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
 * Class AttributeService
 * @package App\Services
 */
class AttributeService extends BaseService implements AttributeServiceInterface
{
    protected $attributeRepository;

    //protected $activityLogRepository;

    public function __construct(
        AttributeRepository $attributeRepository,

        //ActivityLogRepository $activityLogRepository,
     ){
        $this->attributeRepository = $attributeRepository;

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
            'path' => 'attribute/index',
            'groupBy' => $this->paginateSelect()
        ];
        $data = $this->attributeRepository->pagination(
            $select,
            $condition,
            $perpage,
            $extend,
            [
                'attributes.id' , 'DESC'
            ],
            [
                ['attributes_translations as tb2', 'tb2.attribute_id', '=' ,'attributes.id'],
            ],
            [
                'M_attribute_categorys' => fn($q) => $q->withFallbackTranslation(),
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
            $payload = $request->only([
                'attribute_category_id',
                'canonical',
                'image',
                'publish',
            ]);
            
            $payload['user_id'] = Auth::id();

            $insert = $this->attributeRepository->create($payload);

            if($insert->id > 0){
                foreach ($request->translations as $languageId_key => $translation) {
                    if (!empty($translation['name']) ) {

                        $payloadTranslations=[
                            'name' => $translation['name'],
                            'description' => $translation['description'],

                            'attribute_id' => $insert->id,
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
    public function update($id, $request, $languageId)
    {
        DB::beginTransaction();
        try {
            //tìm dữ liệu dựa vào id trước
            $post = $this->attributeRepository->findById($id);
            
            $payload = $request->only([
                'attribute_category_id',
                'name',
                'description',
                'canonical',
                'image',
                'publish',
            ]);

            $payload['user_id'] = Auth::id();
            $update = $this->attributeRepository->update($id, $payload);

            if($update==TRUE){
                foreach ($request->translations as $languageId_key => $translation) {
                    // Nếu có nhập name => cập nhật hoặc thêm mới
                    if (!empty($translation['name']) ) {

                        $conditionTranslations = [
                            'attribute_id' => $id,
                            'language_id' => $languageId_key,
                        ];

                        $payloadTranslations=[
                            'name' => $translation['name'],
                            'description' => $translation['description'],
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
            //$delete = $this->postCatelogueRepository->forceDelete($id);
            $delete = $this->attributeRepository->delete($id);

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
            

            //$payload[$post['field']] = (($post['']==1)?0:1);
            
            $update_Status = $this->attributeRepository->update($post['modelId'], $payload);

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
                $post['field'] => $post[''],
            ];
            //Tìm cột id có mảng [1,2,3,...] Cập nhật $payload
            $update_StatusAll = $this->attributeRepository->updateByWhereIn('id',$post['id'], $payload);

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
            'attributes.id',
            'attributes.attribute_category_id',
            'attributes.publish',
            'attributes.canonical',
            'attributes.image',

            'tb2.name',
            'tb2.created_at',
            'tb2.updated_at',
        ];
    }

}