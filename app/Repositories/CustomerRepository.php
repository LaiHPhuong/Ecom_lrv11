<?php

namespace App\Repositories;

use App\Models\Customer;
use App\Repositories\Interfaces\CustomerRepositoryInterface;
use App\Repositories\BaseRepository;

class CustomerRepository extends BaseRepository implements CustomerRepositoryInterface
{

    protected $model;

    public function __construct(
        Customer $model
    ) {
        $this->model = $model;
    }
    

    public function totalCustomer(){
        return $this->model->count();
    }
}