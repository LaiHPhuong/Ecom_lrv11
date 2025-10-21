<?php

namespace App\Repositories;

use App\Models\OrderPayment;
use App\Repositories\Interfaces\OrderPaymentRepositoryInterface;
use App\Repositories\BaseRepository;

class OrderPaymentRepository extends BaseRepository implements OrderPaymentRepositoryInterface
{
    protected $model;

    public function __construct(
        OrderPayment $model
    ) {
        $this->model = $model;
    }

}