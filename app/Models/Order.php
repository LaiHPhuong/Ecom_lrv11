<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

//sử dụng thư viện xóa mền
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Traits\QueryScopes;

class Order extends Model
{
    use HasFactory, SoftDeletes, QueryScopes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'code',

        'fullname',
        'email',
        'phone',
        'address',
        'province_id',
        'district_id',
        'ward_id',
        'description',

        'fullname_recipient',
        'phone_recipient',

        'name_company',
        'address_company',
        'taxcode_company',

        'method',

        'coupon',
        'discount_total',

        'shipping',
        
        'cart',
        
        'status',
        
        'customer_id',
        'deleted_at',  
    ];
    protected $table = 'orders';
    
    protected $casts = [
        'coupon' => 'json',
        'cart' => 'json'
    ];

    public function M_provinces()
    {
        return $this->belongsTo(Province::class,  'province_id', 'id');
    }

    public function M_districts()
    {
        return $this->belongsTo(District::class,  'district_id', 'id');
    }

    public function M_wards()
    {
        return $this->belongsTo(Ward::class,  'ward_id', 'id');
    }

    // products có s đòng nghĩa với đặt giống tên bảng: tự quy định
    public function M_products(){
        return $this->belongsToMany(Product::class, 'orders_product' , 'order_id', 'product_id')
        ->withPivot(
            'uuid',
            'quantity',
            'price_old',
            'price',
            'option',

            'name_default',
            'name_locale',
            'locale',
        );
    }

    public function M_orders_payment()
    {
        return $this->hasOne(OrderPayment::class);
    }

    public function M_customers()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }
}