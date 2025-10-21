<?php

namespace App\Services;

use App\Services\Interfaces\OrderServiceInterface;

use App\Models\Order;

use App\Repositories\Interfaces\OrderRepositoryInterface as OrderRepository;

use App\Repositories\Interfaces\OrderPaymentRepositoryInterface as OrderPaymentRepository;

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
 * Class OrderService
 * @package App\Services
 */
class OrderService extends BaseService implements OrderServiceInterface
{
    protected $orderRepository;

    public function __construct(
        OrderRepository $orderRepository,
        
        OrderPaymentRepository $orderPaymentRepository,
     ){
        $this->orderRepository = $orderRepository;
        
        $this->orderPaymentRepository = $orderPaymentRepository;
    }

    public function paginate($request)
    {   
        
        //$select = ['*'];
        $select = $this->paginateSelect();
        $condition['keyword'] = addslashes($request->input('keyword'));
        $condition['created_at'] = $request->input('created_at');
        if($request->input('status')){
            $condition['where'] = [
                ['status' ,'=', $request->input('status')],
                //[vân vân và mây mây],
            ];
        }
        
        if($request->input('perpage')){
            $perpage = (int)$request->input('perpage');
        }else{
            $perpage = 20;
        } 
        $extend = [
            'path' => 'order/index',
            'groupBy' => $this->paginateSelect()
        ];
        $data = $this->orderRepository->pagination(
            $select,
            $condition,
            $perpage,
            $extend,
            [
                'orders.id' , 'DESC'
            ],
            [
                //['orders_product as tb2', 'tb2.order_id', '=' ,'orders.id'],
            ],
            [
                'M_orders_payment'
            ],
            //whereRaw
        );
        //dd($data);
        return $data;
    }

    // Cập nhật
    public function update($id, $request)
    {
        DB::beginTransaction();
        try {
            $payload = $request->except('_token','send');
            //dd($payload);
            
            $update = $this->orderRepository->update($id, $payload);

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
            //$delete = $this->orderCatelogueRepository->forceDelete($id);
            $delete = $this->orderRepository->delete($id);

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

    public function updateStatusOrder($order = [])
    {
        DB::beginTransaction();
        try {
            $payload = [
                $order['field'] => $order['value']
            ];

            //$payload[$order['field']] = (($order['value']==1)?0:1);
            
            $update_Status = $this->orderRepository->update($order['modelId'], $payload);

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

    public function updateStatus($order = [])
    {
        DB::beginTransaction();
        try {
            $payload = [
                $order['field'] => (($order['value']==1)?0:1)
            ];

            //$payload[$order['field']] = (($order['value']==1)?0:1);
            
            $update_Status = $this->orderRepository->update($order['modelId'], $payload);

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

    public function updateStatusAll($order = [])
    {
        DB::beginTransaction();
        try {
            $payload = [
                $order['field'] => $order['value'],
            ];
            //Tìm cột id có mảng [1,2,3,...] Cập nhật $payload
            $update_StatusAll = $this->orderRepository->updateByWhereIn('id',$order['id'], $payload);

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

    public function updatePaymentOnline($payload = [], $order = []){
        DB::beginTransaction();
        try {  
            $update = $this->orderRepository->update($order->id, $payload);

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

    public function createInfo_PaymentOnline($payload = []){
        DB::beginTransaction();
        try {  
            $create = $this->orderPaymentRepository->create($payload);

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
            'orders.id',
            'orders.code',
            
            'orders.fullname',
            'orders.email',
            'orders.phone',
            'orders.address',
            'orders.province_id',
            'orders.district_id',
            'orders.ward_id',
            'orders.description',

            'orders.fullname_recipient',
            'orders.phone_recipient',
            'orders.name_company',
            'orders.address_company',
            'orders.taxcode_company',

            'orders.method',

            'orders.coupon',
            'orders.discount_total',

            'orders.shipping',

            'orders.cart',

            'orders.status',
            
            'orders.customer_id',

            'orders.created_at',
        ];
    }

    public function statistic(){

        // tháng, năm hiện tại
        $month = now()->month;
        $year  = now()->year;

        // tháng trước, năm hiện tại
        $previousMonth = ($month == 1) ? 12 : $month - 1;
        $previousYear = ($month == 1) ? $year - 1 : $year;

        $orderCurrentMonth = $this->orderRepository->getOrderByTime($month, $year);
        $orderPreviousMonth = $this->orderRepository->getOrderByTime( $previousMonth, $previousYear);

        return [
            'orderCurrentMonth' => $orderCurrentMonth,
            'orderPreviousMonth' => $orderPreviousMonth,
            'grow' => growth($orderCurrentMonth, $orderPreviousMonth),
            'totalOrders' => $this->orderRepository->getTotalOrders(),
            'cancleOrders' => $this->orderRepository->getCancleOrders(),
            'revenue' => $this->orderRepository->revenueOrders($month, $year),
            'revenueAll' => $this->orderRepository->revenueAllOrders(),
            'revenueChart' => convertRevenueChartData($this->orderRepository->revenueByYear($year)),
        ];
    }

    public function ajaxOrderChart($request){
        $type = $request->input('chartType');
        switch ($type) {
            case 1:
                $year  = now()->year;
                $response = convertRevenueChartData($this->orderRepository->revenueByYear($year));
                break;
            case 7:
              $response = convertRevenueChartData($this->orderRepository->revenue7Day(), 'daily_revenue', 'date', 'Ngày');
              break;
            case 30:

                $currentMonth = now()->month;
                $currentYear  = now()->year;
                $daysInMonth = Carbon::createFromDate($currentYear, $currentMonth, 1)->daysInMonth;

                $allDays = range(1, $daysInMonth);
                $temp = $this->orderRepository->revenueCurrentMonth($currentMonth, $currentYear);
                $label = [];
                $data = [];
                $temp2 = array_map(function($day) use ($temp, &$label, &$data){
                    $found = collect($temp)->first(function($record) use ($day){
                        return $record['day'] == $day;
                    });
                    $label[] = 'Ngày ' . $day;
                    $data[] = $found ? $found['daily_revenue'] : 0;

                }, $allDays);
                $response = [
                    'label' => $label,
                    'data' => $data,
                ];
              break;
        }
        return $response;

    }
    
}