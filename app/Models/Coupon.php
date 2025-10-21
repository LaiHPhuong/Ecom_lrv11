<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

//sử dụng thư viện xóa mền
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Traits\QueryScopes;

class Coupon extends Model
{
    use HasFactory, SoftDeletes, QueryScopes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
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

        'user_id',
        
        'deleted_at',
    ];
    protected $table = 'coupons';
    protected $primaryKey = 'id';
}