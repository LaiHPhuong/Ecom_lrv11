<?php

namespace App\Repositories;

use App\Models\Order;
use App\Repositories\Interfaces\OrderRepositoryInterface;
use App\Repositories\BaseRepository;

use Illuminate\Support\Facades\DB;

class OrderRepository extends BaseRepository implements OrderRepositoryInterface
{
    protected $model;

    public function __construct(
        Order $model
    ) {
        $this->model = $model;
    }
    
    public function pagination(
        array $column = ['*'], 
        array $condition = [],
        int $perpage = 20,
        array $extend = [],
        array $orderby = ['id','DESC'],
        array $join = [],
        array $relations = [],
        array $rawquery = []
    ){
        $query = $this->model->select($column);
        $query
        ->CustomKeyword(
            $condition['keyword'] ?? NULL, 
            ['fullname', 'phone', 'email', 'address', 'code'], 
            ['field' => 'orders_product.name_default', 'relation' => 'M_products']
            )
        ->customerCreatedAt($condition['created_at'] ?? null)
        ->CustomPublish($condition['publish_filter'] ?? NULL)
        ->CustomWhere($condition['where'] ?? NULL)
        ->CustomWhereRaw($rawquery['whereRaw'] ?? NULL)
        ->CustomRelations($relations ?? NULL)
        ->CustomJoin($join ?? NULL)
        ->CustomGroupBy($extend['groupBy'] ?? NULL)
        ->CustomOrderBy($orderby ?? NULL);
        //echo $query->toSql();die;
        return $query->paginate($perpage)
        ->withQueryString()
        ->withPath(env('APP_URL').$extend['path']);

        //Sử dụng Traits để query
    }

    public function getOrderById(int $id = 0) {
        // with tên hàm trong model Order , KHÔNG PHẢI liên quan đến bảng trong db

        return $this->model->select([
            'orders.*',
        ])
        ->with(
            'M_products',
            'M_customers',
        )
        ->find($id);
    }

    // THỐNG KÊ
    public function getOrderByTime($month, $year) {
        return $this->model
        ->whereMonth('created_at', $month)
        ->whereYear('created_at', $year)
        ->count();
    }

    public function getTotalOrders(){
        return $this->model->count();
    }

    public function getCancleOrders(){
        return $this->model->where('status', '=', 'cancelled')->count();
    }

    public function revenueOrders($month, $year){
        return $this->model
        ->join('orders_product as tb2', 'tb2.order_id', '=', 'orders.id')
        ->whereMonth('orders.created_at', $month)
        ->whereYear('orders.created_at', $year)
        ->where('orders.status', '=', 'completed')
        ->sum(DB::raw('tb2.price * tb2.qty - COALESCE(orders.coupon_value, 0)'));
    }

    public function revenueAllOrders(){
        return $this->model
        ->join('orders_product as tb2', 'tb2.order_id', '=', 'orders.id')
        ->where('orders.status', '=', 'completed')
        ->sum(DB::raw('tb2.price * tb2.qty - COALESCE(orders.coupon_value, 0)'));
    }

    public function revenueByYear($year){
        return $this->model->select(
            DB::raw('
                months.month, 
                COALESCE(SUM(
                    JSON_UNQUOTE(JSON_EXTRACT(orders.cart, "$.cartTotal")) - COALESCE(orders.coupon_value, 0)
                ), 0) as monthly_revenue
            ')
        )
        ->from(DB::raw('(
            SELECT 1 AS month
                UNION SELECT 2
                UNION SELECT 3
                UNION SELECT 4
                UNION SELECT 5
                UNION SELECT 6
                UNION SELECT 7
                UNION SELECT 8
                UNION SELECT 9
                UNION SELECT 10
                UNION SELECT 11
                UNION SELECT 12
        ) as months'))
        ->leftJoin('orders', function($join) use ($year){
            $join->on(DB::raw('months.month'), '=', DB::raw('MONTH(orders.created_at)'))
            ->where('orders.status', '=', 'completed')
            ->where(DB::raw('YEAR(orders.created_at)'), '=', $year);
        })
        ->groupBy('months.month')
        ->get();

    }

    public function revenue7Day(){
        return $this->model->select(
            DB::raw('
            dates.date,
            COALESCE(SUM(
                JSON_UNQUOTE(JSON_EXTRACT(orders.cart, "$.cartTotal")) - COALESCE(orders.coupon_value, 0) 
                ), 0) as daily_revenue
            ')
        )
        ->from(DB::raw('(
            SELECT CURDATE() - INTERVAL (a.a + (10*b.a) + (100 * c.a)) DAY as date
            FROM (
                SELECT 0 AS a UNION ALL
                SELECT 1 UNION ALL
                SELECT 2 UNION ALL
                SELECT 3 UNION ALL
                SELECT 4 UNION ALL
                SELECT 5 UNION ALL
                SELECT 6 UNION ALL
                SELECT 7 UNION ALL
                SELECT 8 UNION ALL
                SELECT 9
            ) as a
            CROSS JOIN (
                SELECT 0 AS a UNION ALL 
                SELECT 1 UNION ALL 
                SELECT 2 UNION ALL 
                SELECT 3 UNION ALL 
                SELECT 4 UNION ALL 
                SELECT 5 UNION ALL 
                SELECT 6 UNION ALL 
                SELECT 7 UNION ALL 
                SELECT 8 UNION ALL 
                SELECT 9
            ) as b
            CROSS JOIN (
                SELECT 0 AS a UNION ALL 
                SELECT 1 UNION ALL 
                SELECT 2 UNION ALL 
                SELECT 3 UNION ALL 
                SELECT 4 UNION ALL 
                SELECT 5 UNION ALL 
                SELECT 6 UNION ALL 
                SELECT 7 UNION ALL 
                SELECT 8 UNION ALL 
                SELECT 9
            ) as c
        ) as dates'))
        
        ->leftJoin('orders', function($join){
            $join->on(DB::raw('DATE(orders.created_at)'), '=', DB::raw('dates.date'))
            ->where('orders.status', '=', 'completed');
        })
        ->where(DB::raw('dates.date'), '>=', DB::raw('CURDATE() - INTERVAL 6 DAY'))
        ->groupBy(DB::raw('dates.date'))
        ->orderBy(DB::raw('dates.date'), 'ASC')
        ->get();
    }

    public function revenueCurrentMonth($currentMonth, $currentYear){
        return $this->model->select(
            DB::raw('DAY(created_at) as day'),
            DB::raw('COALESCE(SUM(
                JSON_UNQUOTE(JSON_EXTRACT(orders.cart, "$.cartTotal")) - COALESCE(orders.coupon_value, 0)
            ), 0) as daily_revenue')
        )
        ->where('status', '=', 'completed')
        ->whereMonth('created_at', $currentMonth)
        ->whereYear('created_at', $currentYear)
        ->groupBy('day')
        ->orderBy('day')
        ->get()->toArray();
    }

    public function newOrder($startDate, $endDate){
        return $this->model
        ->whereDate('orders.created_at', '>=', $startDate)
        ->whereDate('orders.created_at', '<=', $endDate)
        ->with('M_products')
        ->get();
    }
}