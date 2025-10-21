<?php

namespace App\Repositories;

use App\Models\Product;
use App\Repositories\Interfaces\ProductRepositoryInterface;
use App\Repositories\BaseRepository;

use App\Models\Language;

class ProductRepository extends BaseRepository implements ProductRepositoryInterface
{
    protected $model;

    public function __construct(
        Product $model
    ) {
        $this->model = $model;
    }

    public function getProductWithFallbackById(string $id = '', int $language_id = 0, int $defaultLanguageId = 0) {
        return $this->model->select([
            'products.id',
        ])

        // fallback từng field bằng COALESCE
        // ->selectRaw('COALESCE(tb_cur.name, tb_def.name) as name')
        // ->selectRaw('COALESCE(tb_cur.description, tb_def.description) as description')
        // ->selectRaw('COALESCE(tb_cur.content, tb_def.content) as content')

        // ->leftJoin('products_translations as tb_cur', function ($join) use ($language_id) {
        //     $join->on('tb_cur.product_id', '=', 'products.id')
        //         ->where('tb_cur.language_id', '=', $language_id);
        //     })
        // ->leftJoin('products_translations as tb_def', function ($join) use ($defaultLanguageId) {
        //     $join->on('tb_def.product_id', '=', 'products.id')
        //         ->where('tb_def.language_id', '=', $defaultLanguageId);
        // })

        ->withFallbackTranslation()

        ->with(
            [
                'M_products_category_product' => fn($q) => $q->withFallbackTranslation(),
                'M_product_variants.M_attributes' => fn($q) => $q->withFallbackTranslation()
            ]
        )
        
        ->where('products.id', $id)
        ->where('products.publish', '=' , 1)
        ->first();
    }
    
    public function getProductByCanonical(string $canonical = '', int $language_id = 0, int $defaultLanguageId = 0) {
        return $this->model->select([
            'products.id',
        ])

        // fallback từng field bằng COALESCE
        // ->selectRaw('COALESCE(tb_cur.name, tb_def.name) as name')
        // ->selectRaw('COALESCE(tb_cur.description, tb_def.description) as description')
        // ->selectRaw('COALESCE(tb_cur.content, tb_def.content) as content')

        // //Nếu tb_cur.description = null → tự động lấy tb_def.description.

        // ->leftJoin('products_translations as tb_cur', function ($join) use ($language_id) {
        //     $join->on('tb_cur.product_id', '=', 'products.id')
        //         ->where('tb_cur.language_id', '=', $language_id);
        //     })
        // ->leftJoin('products_translations as tb_def', function ($join) use ($defaultLanguageId) {
        //     $join->on('tb_def.product_id', '=', 'products.id')
        //         ->where('tb_def.language_id', '=', $defaultLanguageId);
        // })

        ->withFallbackTranslation()

        ->with(
            [
                'M_products_category_product' => fn($q) => $q->withFallbackTranslation(),
                'M_product_variants.M_attributes' => fn($q) => $q->withFallbackTranslation(),
            ]
        )
        
        ->where('products.canonical', $canonical)
        ->where('products.publish', '=' , 1)
        ->first();
        //->append(['attributeCategory', 'groupedIdAttribute', 'variant']);
    }

    // Bài viết liên quan
    public function related($data, $languageId, int $limit = 5)
    {
        $query = $this->model->select(
            'products.id',
            'products.canonical',
            'products.image',
            'products.icon',
            'products.order',
            'products.publish',

            'tb2.name',
            'tb2.description',
            'tb2.content',
            'tb2.created_at',
            'tb2.updated_at',
        );
        $query
        ->where('products.id', '<>', $data->id)
        ->where('tb2.language_id' ,'=', $languageId)
        ->join('products_translations as tb2', 'tb2.product_id', '=', 'products.id')
        ->join('products_category_product as tb3', 'products.id', '=', 'tb3.product_id')
        ->with(
            [
                'M_products_category_product' => fn($q) => $q->withFallbackTranslation(),
                //'M_product_variants.M_attributes' => fn($q) => $q->withFallbackTranslation()
            ]
        )
        ->whereRaw(
            'tb3.product_category_id IN (
                SELECT id
                FROM product_categorys
                WHERE lft >= (SELECT lft FROM product_categorys as pc WHERE pc.id = ?)
                AND rgt <= (SELECT rgt FROM product_categorys as pc WHERE pc.id = ?)
            )',
            [$data->product_category_id, $data->product_category_id]
        )
        ->orderBy('tb2.updated_at', 'DESC')
        ->groupBy([
            'products.id',
            'products.canonical',
            'products.image',
            'products.icon',
            'products.order',
            'products.publish',

            'tb2.name',
            'tb2.description',
            'tb2.content',
            'tb2.created_at',
            'tb2.updated_at',
        ])
        ->limit($limit);

        // $sql = $query->toSql();
        // $bindings = $query->getBindings();
        // foreach ($bindings as $binding) {
        //     $value = is_numeric($binding) ? $binding : "'{$binding}'";
        //     $sql = preg_replace('/\?/', $value, $sql, 1);
        // }
        //echo $sql;
        //exit;
        //dd($sql);
        //dump($sql);
        
        return $query->get();
    }

    public function getProductByIdDefaultLanguage(string $id = '') {
        $language = Language::where('code', env('APP_LOCALE'))->first();

        return $this->model->select([
            'products.id',

            'tb2.name',
        ])

        ->join('products_translations as tb2', 'tb2.product_id', '=', 'products.id')
        ->where('products.id', '=', $id)
        ->where('products.publish', '=', 1)
        ->where('tb2.language_id', '=', $language->id)
        ->first();
    }

    // Ajax lọc sản phẩm ở trang Danh mục
    public function getProductFilterAjax($cat, $condition = [], $orderBy = [], $language_id){
        $catId = $cat->id;
        $whereRaw = [
                'tb3.product_category_id IN (
                    SELECT product_categorys.id
                    FROM product_categorys
                    WHERE lft >= (SELECT lft FROM product_categorys as pc WHERE pc.id = ?)
                    AND rgt <= (SELECT rgt FROM product_categorys as pc WHERE pc.id = ?)
                )',
                [$catId, $catId]
        ];

        $select = [
            'products.id',
            'products.canonical',
            'products.image',
            'products.price',
            'products.sale_price',
            //'products.user_id',

            'tb2.name',
            'tb2.description',
            'tb2.content',
            'tb2.created_at',
            'tb2.updated_at',

            // sẽ có 1 m_products_category_count tương ứng với relations M_products_category
        ];

        $query = $this->model->newQuery();
        $query->select($select);

        $query->join('products_translations as tb2', 'tb2.product_id', '=' ,'products.id');
        $query->join('products_category_product as tb3', 'products.id', '=', 'tb3.product_id');

        $query->with(
            [
                'M_products_category_product' => fn($q) => $q->withFallbackTranslation(),
                'M_product_variants.M_attributes' => fn($q) => $q->withFallbackTranslation(),
            ]
        );

        // Thêm withCount để tính số lượng review
        $query->withCount(['M_reviews' => function ($query) {
            $query->where('publish', 1)->where('parent_id', 0);
        }]);

        $query->where('tb2.language_id', '=', $language_id);
        $query->where('products.publish', '=', 1);
        
        if (!empty($condition['where'])) {
            foreach ($condition['where'] as $cond) {
                $query->where($cond[0], $cond[1], $cond[2]);
            }
        }

        //Tìm giá
        if (!empty($condition['whereBetween'])) {
            $ranges = $condition['whereBetween'];

            $query->where(function ($q) use ($ranges) {
                foreach ($ranges as $range) {
                    $q->orWhere(function ($sub) use ($range) {
                        // sản phẩm KHÔNG có biến thể => check theo products.price
                        $sub->whereDoesntHave('M_product_variants')
                            ->whereBetween('products.price', $range);
                    })
                    ->orWhere(function ($sub) use ($range) {
                        // sản phẩm CÓ biến thể => check theo variants.price
                        $sub->whereHas('M_product_variants', function ($variant) use ($range) {
                            $variant->whereBetween('price', $range);
                        });
                    });
                }
            });
        }
        
        // Tìm thuộc tính
        if (!empty($condition['whereInName'])) {
            $values = $condition['whereInName'];

            $query->whereHas('M_product_variants.M_attributes', function ($q) use ($values) {
                $q->whereIn('canonical', $values);
            });
        }

        $query->whereRaw($whereRaw[0], $whereRaw[1]);

        if (!empty($orderBy)) {
            foreach ($orderBy as $order) {
                $query->orderBy($order[0], $order[1]);
            }
        } else {
            $query->orderBy('products.id', 'desc');
        }

        $query->groupBy($select);

        // $sql = $query->toSql();
        // $bindings = $query->getBindings();
        // foreach ($bindings as $binding) {
        //     $value = is_numeric($binding) ? $binding : "'{$binding}'";
        //     $sql = preg_replace('/\?/', $value, $sql, 1);
        // }
        // echo $sql;
        // exit;
        // dd($sql);
        // dump($sql);

        return $query->paginate(8);
    }

    public function searchAutoCompleteByKeyword($keyword)
    {
        return $this->model->select([
            'products.id',
            'products.name',
            'products.description',
            'products.canonical',
            'products.image',
            'products.updated_at',
        ])
        ->where('products.name', 'LIKE' , '%' . $keyword . '%')
        ->where('products.publish', '=' , 1)
        ->limit(10)
        ->get();
    }
}