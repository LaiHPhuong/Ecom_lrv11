<?php

namespace App\Services;

use App\Services\Interfaces\RoleServiceInterface;

use App\Models\Role;
use App\Models\RolePermission;

use App\Repositories\Interfaces\RoleRepositoryInterface as RoleRepository;
use App\Repositories\Interfaces\UserRepositoryInterface as UserRepository;

// sử dụng thư viện DB để lấy dữ liệu
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;


/**
 * Class RoleService
 * @package App\Services
 */
class RoleService implements RoleServiceInterface
{
    protected $roleRepository;
    protected $userRepository;

    public function __construct(
        RoleRepository $roleRepository,
        UserRepository $userRepository
     ){
        $this->roleRepository = $roleRepository;
        $this->userRepository = $userRepository;
    }

    public function paginate($request)
    {   
        //$select = ['*'];
        $select = $this->paginateSelect();
        $condition['keyword'] = addslashes($request->input('keyword'));
        $condition['publish_filter'] = $request->integer('publish_filter');
        
        if($request->input('perpage')){
            $perpage = (int)$request->input('perpage');
        }else{
            $perpage = 5;
        }
        
        $extend = [
            'path' => 'role/index',
        ];

        $users = $this->roleRepository->pagination(
            $select,
            $condition,
            $perpage,
            $extend,['id','DESC'],
            [],
            ['M_users']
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

            $insert = $this->roleRepository->create($payload);
            //dd($insert);
            if($insert){
                $permission = $request->input('permission');

                if($permission != ''){
                    $insert->M_permissions()->sync($permission);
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
            $payload = $request->except('_token', 'send');
            
            $update = $this->roleRepository->update($id, $payload);

            if($update){
                $permission = $request->input('permission');
                $update->M_permissions()->detach();
                if($permission != ''){
                    $update->M_permissions()->sync($permission);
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
            //$delete_user = $this->userRepository->forceDelete($id);
            $delete = $this->roleRepository->delete($id);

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

    public function updateStatus($post = []){
        DB::beginTransaction();
        try {
            $payload = [
                $post['field'] => (($post['value']==1)?0:1)
            ];

            //$payload[$post['field']] = (($post['value']==1)?0:1);
            
            $update_Status = $this->roleRepository->update($post['modelId'], $payload);
            $this->ChangeStatus_User($post['modelId'], $post['value']);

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

    public function updateStatusAll($post = []){
        DB::beginTransaction();
        try {
            $payload = [
                $post['field'] => $post['value'],
            ];
            //Tìm cột id có mảng [1,2,3,...] Cập nhật $payload
            $update_StatusAll = $this->roleRepository->updateByWhereIn('id',$post['id'], $payload);
            $array = $this->ChangeStatus_User($post['id'], (($post['value'])?0:1));
            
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

    private function ChangeStatus_User($post, $value, $array = []){
        DB::beginTransaction();
        try {
            if(!is_array($post)){
                $array[] = $post;
            }else{
                $array = $post;
            }
            $payload = [
                'publish' => (($value==1)?0:1),
            ];
            $this->userRepository->updateByWhereIn('role_id',$array,$payload);
            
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