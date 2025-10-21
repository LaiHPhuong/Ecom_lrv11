<?php

namespace App\Repositories;

use App\Models\Review;
use App\Repositories\Interfaces\ReviewRepositoryInterface;
use App\Repositories\BaseRepository;

class ReviewRepository extends BaseRepository implements ReviewRepositoryInterface
{
    protected $model;

    public function __construct(
        Review $model
    ) {
        $this->model = $model;
    }

    // tìm đánh giá cho sản phẩm
    public function getReviewForProduct($condition = [], $relation = [], $orderBy = [], $get = FALSE){
        $query = $this->model->newQuery();
        $query->select([
            '*',
        ]);
        if (!empty($condition)) {
            foreach ($condition as $cond) {
                $query->where($cond[0], $cond[1], $cond[2]);
            }
        }

        if(!empty($relation)){
			$query->with($relation);
		}

        if (!empty($orderBy)) {
            foreach ($orderBy as $order) {
                $query->orderBy($order[0], $order[1]);
            }
        } else {
            $query->orderBy('id', 'desc'); // Sắp xếp mặc định nếu không có điều kiện
        }

        
        //dd($query->toSql());
        return $get ? $query->get() : $query->paginate(5);
    }

}