<?php

namespace App\Repositories;

use App\Models\ProductCategory;
use App\Repositories\Interfaces\ProductCategoryRepositoryInterface;
use App\Repositories\BaseRepository;

class ProductCategoryRepository extends BaseRepository implements ProductCategoryRepositoryInterface
{
    protected $model;

    public function __construct(
        ProductCategory $model
    ) {
        $this->model = $model;
    }

    public function getProductCategoryByCanonical(string $canonical = '', int $language_id = 0, int $defaultLanguageId = 0)
    {
        return $this->model->select([
                'product_categorys.id',
            ])

            // fallback từng field bằng COALESCE
            // ->selectRaw('COALESCE(tb_cur.name, tb_def.name) as name')
            // ->selectRaw('COALESCE(tb_cur.description, tb_def.description) as description')
            // ->selectRaw('COALESCE(tb_cur.content, tb_def.content) as content')
            // ->selectRaw('COALESCE(tb_cur.created_at, tb_def.created_at) as created_at')
            // ->selectRaw('COALESCE(tb_cur.updated_at, tb_def.updated_at) as updated_at')

            //Nếu tb_cur.description = null → tự động lấy tb_def.description.

            // ->leftJoin('product_categorys_translations as tb_cur', function ($join) use ($language_id) {
            //     $join->on('tb_cur.product_category_id', '=', 'product_categorys.id')
            //         ->where('tb_cur.language_id', '=', $language_id);
            //     })
            // ->leftJoin('product_categorys_translations as tb_def', function ($join) use ($defaultLanguageId) {
            //     $join->on('tb_def.product_category_id', '=', 'product_categorys.id')
            //         ->where('tb_def.language_id', '=', $defaultLanguageId);
            // })

            ->withFallbackTranslation()
            ->where('product_categorys.canonical', '=', $canonical)
            ->where('product_categorys.publish', '=', 1)
            ->first();
    }

}