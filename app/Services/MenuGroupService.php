<?php

namespace App\Services;

use App\Services\Interfaces\MenuGroupServiceInterface;

use App\Models\Menu;

use App\Repositories\Interfaces\MenuGroupRepositoryInterface as MenuGroupRepository;

// sử dụng thư viện DB để lấy dữ liệu
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
// Password
use Illuminate\Support\Facades\Hash;

//sử dụng thư viện Carbon để format ngày tháng năm, fix timezone trong AppServiceProvider.php
use Illuminate\Support\Carbon;

//gọi thông tin tài khoản
use Illuminate\Support\Facades\Auth;

// Sử dụng tự tạo duong-dan
use Illuminate\Support\Str;

use App\Services\BaseService;

/**
 * Class MenuGroupService
 * @package App\Services
 */
class MenuGroupService extends BaseService implements MenuGroupServiceInterface
{
    protected $menuGroupRepository;

    public function __construct(
        MenuGroupRepository $menuGroupRepository,
     ){
        $this->menuGroupRepository = $menuGroupRepository;
    }

    public function paginate($request)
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
            'path' => 'menu/index',
        ];
        $data = $this->menuGroupRepository->pagination(
            $select,
            $condition,
            $perpage,
            $extend,
            [
                //'menu_categorys.id' , 'ASC'
            ],
            [   
                // join
                //['attribute_categorys_language as tb2', 'tb2.attribute_category_id', '=' ,'attribute_categorys.id']
            ],
            ['M_user'],
        );
        //dd($data);
        return $data;
    }

    // Thêm mới
    public function create($request)
    {
        DB::beginTransaction();
        try {
            $payload = $request->only([
                'name',
                'keyword'
            ]);
            //$payload['keyword'] = Str::slug($payload['name']);
            $payload['user_id'] = Auth::id();
            //dd($payload);
            $insert = $this->menuGroupRepository->create($payload);

            DB::commit();
            return [
                'id' => $insert->id,
                'title' => $insert->name,
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            // Log::error($e->getMessage());
            echo $e->getMessage();
            die();
            return false;
        }
    }

    // Cập nhật
    public function update($request)
    {
        DB::beginTransaction();
        try {
            //tìm dữ liệu dựa vào id trước
            $id = $request->input('id');
            $menuGroup = $this->menuGroupRepository->findById($id);
            
            $payload = $request->only([
                'name',
                'keyword',
                'publish',
            ]);
            $payload['user_id'] = Auth::id();

            $update = $this->menuGroupRepository->update($id, $payload);

            DB::commit();
            return [
                'id' => $update->id,
                'title' => $update->name,
            ];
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
            //$delete = $this->menuGroupRepository->forceDelete($id);
            $delete = $this->menuGroupRepository->delete($id);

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

    public function updateStatus($menuCategory = [])
    {
        DB::beginTransaction();
        try {
            $payload = [
                $menuCategory['field'] => (($menuCategory['value']==1)?0:1)
            ];

            //$payload[$menuCategory['field']] = (($menuCategory['value']==1)?0:1);
            
            $update_Status = $this->menuGroupRepository->update($menuCategory['modelId'], $payload);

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

    public function updateStatusAll($menuCategory = [])
    {
        DB::beginTransaction();
        try {
            $payload = [
                $menuCategory['field'] => $menuCategory['value'],
            ];
            //Tìm cột id có mảng [1,2,3,...] Cập nhật $payload
            $update_StatusAll = $this->menuGroupRepository->updateByWhereIn('id',$menuCategory['id'], $payload);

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
            'menu_categorys.id',
            'menu_categorys.name',
            'menu_categorys.keyword',
            'menu_categorys.user_id',
            'menu_categorys.publish',
            'menu_categorys.deleted_at',
        ];
    }

}