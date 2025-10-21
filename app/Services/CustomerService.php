<?php

namespace App\Services;

use App\Services\Interfaces\CustomerServiceInterface;

use App\Models\Customer;

use App\Repositories\Interfaces\CustomerRepositoryInterface as CustomerRepository;


// sử dụng thư viện DB để lấy dữ liệu
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
// Password
use Illuminate\Support\Facades\Hash;

//sử dụng thư viện Carbon để format ngày tháng năm, fix timezone trong AppServiceProvider.php
use Illuminate\Support\Carbon;

/**
 * Class CustomerService
 * @package App\Services
 */
class CustomerService implements CustomerServiceInterface
{
    protected $customerRepository;

    public function __construct(CustomerRepository $customerRepository)
    {
        $this->customerRepository = $customerRepository;
    }

    public function paginate($request)
    {   
        //$select = ['*'];
        $select = $this->paginateSelect();
        $condition['keyword'] = addslashes($request->input('keyword'));
        $condition['publish_filter'] = $request->integer('publish_filter');

        if($request->input('customer_category_id')){
            $condition['where'] = [
                //['customer_category_id' , '=', $request->integer('customer_category_id')],
                //[vân vân và mây mây],
            ];
        }

        if($request->input('perpage')){
            $perpage = (int)$request->input('perpage');
        }else{
            $perpage = 5;
        }
        
        $extend = [
            'path' => 'customer/index',
        ];
        $customers = $this->customerRepository->pagination(
            $select,
            $condition,
            $perpage,
            $extend,
            [
                'customers.id' , 'DESC'
            ],
            [],
            [
                'M_Province',
                'M_District',
                'M_Ward',
                'M_orders'
            ],
            []
        );
        return $customers;
    }

    // Thêm mới
    public function create($request)
    {
        DB::beginTransaction();
        try {
            //$payload = $request->input();
            //sử dụng except để loại bỏ trường không cần insert db
            $payload = $request->except('_token', 're_password');
            if ($request->input('brithday')) {
                $payload['brithday'] = $this->converBrithday($payload['brithday']);
            }
            $payload['password'] = Hash::make($payload['password']);

            $insert_customer = $this->customerRepository->create($payload);

            //dd($insert_customer);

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
            $customer = $this->customerRepository->findById($id);

            $payload = $request->except('_token', 're_password', 'send');
            if ($request->input('brithday')) {
                $payload['brithday'] = $this->converBrithday($payload['brithday']);
            }
            if ($request->filled('password')) {
                $payload['password'] = Hash::make($payload['password']);
            }else{
                $payload['password'] = $customer->password;
            }
            
            $update_customer = $this->customerRepository->update($id, $payload);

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
            // xóa mềm khai báo SoftDeletes trong CustomerModel
            //$delete_customer = $this->customerRepository->forceDelete($id);
            $delete_customer = $this->customerRepository->delete($id);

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
            
            $update_customer = $this->customerRepository->update($post['modelId'], $payload);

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
            $update_customer = $this->customerRepository->updateByWhereIn('id',$post['id'], $payload);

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
            'province_id',
            'district_id',
            'ward_id',
        ];
    }

    // Cập nhật
    public function updateProfile($id, $request)
    {
        DB::beginTransaction();
        try {
            $payload = $request->except('_token');

            if ($request->has('image') && !empty($request->input('image'))) {
                // Chuyển đổi tên tệp thành định dạng hợp lệ
                $safeFilename = convertStringName($payload['name']);

                $uploadDir = 'uploads/image/customer/';
                if (!is_dir($uploadDir)) {
                    mkdir($uploadDir, 0777, true);
                }
                $base64String = $request->input('image');
                $data = explode(',', $base64String);
                $base64ImageData = $data[1];
                $imageType = explode(';', explode(':', $data[0])[1])[0];
                $extension = explode('/', $imageType)[1];

                
                // Tạo tên tệp ngẫu nhiên
                $filename = $uploadDir . $safeFilename . '-' . rand(0, 9999). '.' . $extension;
                $decodedImage = base64_decode($base64ImageData);
                if (file_put_contents($filename, $decodedImage)) {
                    //echo 'File uploaded successfully: ' . $filename . '<br>';
                } else {
                    //echo 'Failed to upload file: ' . $filename . '<br>';
                }

                $payload['image'] = $filename;
            }

            //dd($payload);
            
            if ($payload['brithday']) {
                $brithdayCarbon = Carbon::createFromFormat('Y-m-d', $payload['brithday']);
                $payload['brithday'] = $brithdayCarbon->format('Y-m-d H:i:s');  
            }
            
            $update_customer = $this->customerRepository->update($id, $payload);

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

    public function statistic(){
        return [
            'totalCustomers' => $this->customerRepository->totalCustomer(),
        ];
    }

}