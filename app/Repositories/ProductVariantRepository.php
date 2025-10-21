<?php

namespace App\Repositories;

use App\Models\ProductVariant;
use App\Repositories\Interfaces\ProductVariantRepositoryInterface;
use App\Repositories\BaseRepository;

class ProductVariantRepository extends BaseRepository implements ProductVariantRepositoryInterface
{
    protected $model;

    public function __construct(
        ProductVariant $model
    ) {
        $this->model = $model;
    }

    // Tìm Biến thể Frontend, chi tiết sản phẩm
    public function findVariant($code, $productId , $get = false){
        $code = trim($code);
        $query = $this->model->newQuery();

        $query->where(
            [
                ['product_id', '=', $productId],
                ['code', 'like', "%{$code}%"],
            ]
        );

        return ($get == false) ? $query->get() : $query->first();
    }
}