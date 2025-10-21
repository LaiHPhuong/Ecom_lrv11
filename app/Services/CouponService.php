<?php

namespace App\Services;

use App\Services\Interfaces\CouponServiceInterface;

use App\Models\Coupon;

use App\Repositories\Interfaces\CouponRepositoryInterface as CouponRepository;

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
 * Class CouponService
 * @package App\Services
 */
class CouponService extends BaseService implements CouponServiceInterface
{
    protected $couponRepository;

    public function __construct(
        CouponRepository $couponRepository,
     ){
        $this->couponRepository = $couponRepository;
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
            $perpage = 20;
        } 
        $extend = [
            'path' => 'coupon/index',
            'groupBy' => $this->paginateSelect()
        ];
        $data = $this->couponRepository->pagination(
            $select,
            $condition,
            $perpage,
            $extend,
            [
                'coupons.id' , 'DESC'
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
    public function create($request)
    {
        DB::beginTransaction();
        try {
            
            $payload = $request->only(
                [
                    'name',
                    'description',

                    'code',

                    'type',
                    'discount_type',
                    'is_free_shipping',

                    'quantity',
                    'quantity_used',

                    'discount',
                    'max_discount',
                    'payment_limit',

                    'startDate',
                    'endDate',
                    'neverEndDate',
                    
                    'show',
                    'publish',
                ]
            );
            $payload['discount'] = convert_price($payload['discount']);
            $payload['max_discount'] = convert_price($payload['max_discount']);
            $payload['payment_limit'] = convert_price($payload['payment_limit']);

            $payload['user_id'] = Auth::id();

            $payload['startDate'] = Carbon::createFromFormat('d/m/Y H:i', $payload['startDate']);
            if(isset($payload['endDate'])){
                $payload['endDate'] = Carbon::createFromFormat('d/m/Y H:i', $payload['endDate']);
                $payload['neverEndDate'] = NULL;
            }else{
                $payload['endDate'] = NULL;
            }

            $payload['is_free_shipping'] = $request->has('is_free_shipping') ? 1 : 0;

            $insert = $this->couponRepository->create($payload);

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
            
            $payload = $request->only(
                [
                    'name',
                    'description',

                    'code',

                    'type',
                    'discount_type',
                    'is_free_shipping',

                    'quantity',
                    'quantity_used',

                    'discount',
                    'max_discount',
                    'payment_limit',

                    'startDate',
                    'endDate',
                    'neverEndDate',
                    
                    'show',
                    'publish',
                ]
            );
            $payload['discount'] = convert_price($payload['discount']);
            $payload['max_discount'] = convert_price($payload['max_discount']);
            $payload['payment_limit'] = convert_price($payload['payment_limit']);
            
            $payload['user_id'] = Auth::id();

            $payload['startDate'] = Carbon::createFromFormat('d/m/Y H:i', $payload['startDate']);
            if(isset($payload['endDate'])){
                $payload['endDate'] = Carbon::createFromFormat('d/m/Y H:i', $payload['endDate']);
                $payload['neverEndDate'] = NULL;
            }else{
                $payload['endDate'] = NULL;
            }

            $payload['is_free_shipping'] = $request->has('is_free_shipping') ? 1 : 0;

            $update = $this->couponRepository->update($id, $payload);
            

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
            //$delete = $this->couponRepository->forceDelete($id);
            $delete = $this->couponRepository->delete($id);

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

    public function updateStatus($promotion = [])
    {
        DB::beginTransaction();
        try {
            $payload = [
                $promotion['field'] => (($promotion['value']==1)?0:1)
            ];

            //$payload[$promotion['field']] = (($promotion['value']==1)?0:1);
            
            $update_Status = $this->couponRepository->update($promotion['modelId'], $payload);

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

    public function updateStatusAll($promotion = [])
    {
        DB::beginTransaction();
        try {
            $payload = [
                $promotion['field'] => $promotion['value'],
            ];
            //Tìm cột id có mảng [1,2,3,...] Cập nhật $payload
            $update_StatusAll = $this->couponRepository->updateByWhereIn('id',$promotion['id'], $payload);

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
            'coupons.id',
            'coupons.name',
            'coupons.description',

            'coupons.code',

            'coupons.type',
            'coupons.discount_type',
            'coupons.is_free_shipping',

            'coupons.quantity',
            'coupons.quantity_used',

            'coupons.discount',
            'coupons.max_discount',
            'coupons.payment_limit',

            'coupons.startDate',
            'coupons.endDate',
            'coupons.neverEndDate',
            
            'coupons.show',
            'coupons.publish',
        ];
    }
}