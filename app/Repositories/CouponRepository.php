<?php

namespace App\Repositories;

use App\Models\Coupon;
use App\Repositories\Interfaces\CouponRepositoryInterface;
use App\Repositories\BaseRepository;

class CouponRepository extends BaseRepository implements CouponRepositoryInterface
{
    protected $model;

    public function __construct(
        Coupon $model
    ) {
        $this->model = $model;
    }

    public function getCouponCheckout(){
        return $this->model->select([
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
            'coupons.user_id',
        ])
        ->where('publish', '=', 1)
        ->where('startDate', '<=', now())
        ->where(function($q) {
                $q->where('endDate', '>=', now())
                ->orWhere('neverEndDate', '=', 'accept');
            })
        //->orderByRaw("FIELD(type, 'shipping', 'order', 'special')")
        //->orderBy('type', 'DESC')
        ->get();
    }
    
}