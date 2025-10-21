<?php

namespace App\Services;

use App\Services\Interfaces\UserServiceInterface;

use App\Models\User;

use App\Repositories\Interfaces\UserRepositoryInterface as UserRepository;


// sử dụng thư viện DB để lấy dữ liệu
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
// Password
use Illuminate\Support\Facades\Hash;

//sử dụng thư viện Carbon để format ngày tháng năm, fix timezone trong AppServiceProvider.php
use Illuminate\Support\Carbon;

//gọi thông tin tài khoản
use Illuminate\Support\Facades\Auth;

/**
 * Class UserService
 * @package App\Services
 */
class UserService implements UserServiceInterface
{
    protected $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function paginate($request)
    {   
        //$select = ['*'];
        $select = $this->paginateSelect();
        $condition['keyword'] = addslashes($request->input('keyword'));
        $condition['publish_filter'] = $request->integer('publish_filter');
        $condition['where'] = [
            ['users.id' ,'!=', Auth::user()->id],
            //[vân vân và mây mây],
        ];
        if($request->input('perpage')){
            $perpage = (int)$request->input('perpage');
        }else{
            $perpage = 5;
        }
        
        $extend = [
            'path' => 'user/index',
        ];
        $users = $this->userRepository->pagination(
            $select,
            $condition,
            $perpage,
            $extend,
            [
                'users.id' , 'DESC'
            ],
            [],
            ['M_roles','M_permissions'],
            []
        );
        return $users;
    }

    // Thêm mới
    public function create($request)
    {
        DB::beginTransaction();
        try {
            //$payload = $request->input();
            //sử dụng except để loại bỏ trường không cần insert db
            $payload = $request->except('_token', 're_password');
            if ($payload['brithday']) {
                $payload['brithday'] = $this->converBrithday($payload['brithday']);
            }
            $payload['password'] = Hash::make($payload['password']);

            $insert = $this->userRepository->create($payload);

            if($insert->id > 0){
                $role = $request->input('role');

                if($role != ''){
                    $insert->M_roles()->sync($role);
                }

                $permission = $request->input('permission');

                if($permission != ''){
                    $insert->M_permissions()->sync($permission);
                }

            }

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
            $user = $this->userRepository->findById($id);

            $payload = $request->except('_token', 're_password', 'send');
            if ($payload['brithday']) {
                $payload['brithday'] = $this->converBrithday($payload['brithday']);
            }
            if ($request->filled('password')) {
                $payload['password'] = Hash::make($payload['password']);
            }else{
                $payload['password'] = $user->password;
            }
            
            $update = $this->userRepository->update($id, $payload);

            if($update){
                $role = $request->input('role');
                $update->M_roles()->detach();
                if($role != ''){
                    $update->M_roles()->sync($role);
                }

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
            $delete_user = $this->userRepository->delete($id);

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
            
            $update_user = $this->userRepository->update($post['modelId'], $payload);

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
            $update_user = $this->userRepository->updateByWhereIn('id',$post['id'], $payload);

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

    private function converBrithday($brithday = '')
    {
        $brithdayCarbon = Carbon::createFromFormat('Y-m-d', $brithday);
        $brithday = $brithdayCarbon->format('Y-m-d H:i:s');
        return $brithday;
    }

    private function paginateSelect() {
        return [
            //'*',
            'id',
            'email',
            'phone',
            'address',
            'name',
            'image',
            'publish',
        ];
    }
}