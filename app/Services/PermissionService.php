<?php

namespace App\Services;

use App\Services\Interfaces\PermissionServiceInterface;

use App\Models\Permission;

use App\Repositories\Interfaces\PermissionRepositoryInterface as PermissionRepository;

// sử dụng thư viện DB để lấy dữ liệu
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;


/**
 * Class PermissionService
 * @package App\Services
 */
class PermissionService implements PermissionServiceInterface
{
    protected $permissionRepository;

    public function __construct(
        PermissionRepository $permissionRepository,
     ){
        $this->permissionRepository = $permissionRepository;
    }

    public function paginate($request)
    {   
        //$select = ['*'];
        $select = $this->paginateSelect();
        $condition['keyword'] = addslashes($request->input('keyword'));
        
        if($request->input('perpage')){
            $perpage = (int)$request->input('perpage');
        }else{
            $perpage = 15;
        }
        
        $extend = [
            'path' => 'permission/index',
        ];

        $users = $this->permissionRepository->pagination(
            $select,
            $condition,
            $perpage,
            $extend,
            ['id','DESC'],
            [],
            []
        );

        //dd($users);

        return $users;
    }

    // Thêm mới
    public function create($request)
    {
        DB::beginTransaction();
        try {
            //$payload = $request->input();
            //sử dụng except để loại bỏ trường không cần insert db
            $payload = $request->except('_token', 'send');
            
            $insert = $this->permissionRepository->create($payload);

            //dd($insert);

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
            $payload = $request->except('_token', 'send');
            
            $update = $this->permissionRepository->update($id, $payload);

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
            //$delete_user = $this->userRepository->forceDelete($id);
            $delete = $this->permissionRepository->delete($id);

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
            
            $update_Status = $this->permissionRepository->update($post['modelId'], $payload);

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
            $update_StatusAll = $this->permissionRepository->updateByWhereIn('id',$post['id'], $payload);
            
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
            '*',
        ];
    }
}