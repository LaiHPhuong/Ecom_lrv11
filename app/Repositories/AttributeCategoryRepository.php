<?php

namespace App\Repositories;

use App\Models\AttributeCategory;
use App\Repositories\Interfaces\AttributeCategoryRepositoryInterface;
use App\Repositories\BaseRepository;

class AttributeCategoryRepository extends BaseRepository implements AttributeCategoryRepositoryInterface
{
    protected $model;

    public function __construct(
        AttributeCategory $model
    ) {
        $this->model = $model;
    }

    // lấy "Loại thuộc tính" theo ngôn ngữ mặc định $this->defaultLanguageId
    public function getAllByLanguageDef(int $defaultLanguageId = 0)
    {
        return $this->model
            ->select([
                'attribute_categorys.id',
                'attribute_categorys.canonical',
                'attribute_categorys.publish',

                'tb2.name'
            ])
            ->join('attribute_categorys_translations as tb2', 'tb2.attribute_category_id', '=', 'attribute_categorys.id')
            ->where('tb2.language_id', '=' ,$defaultLanguageId)
            ->where('attribute_categorys.publish', 1)
            ->orderBy('attribute_categorys.id', 'ASC')
            ->get();
    }

    // lấy "Loại thuộc tính" theo ngôn ngữ nếu không có thì lấy ngôn ngữ mặc định
    public function getAllByLanguageWithFallback(int $language_id = 0, int $defaultLanguageId = 0)
    {
        return $this->model
            ->select([
                'attribute_categorys.id',
                'attribute_categorys.canonical',
                'attribute_categorys.publish',
            ])
            ->selectRaw('COALESCE(tb_cur.name, tb_def.name) as name') // nếu bản dịch không có lấy bản dịch theo ngôn ngữ mặc dịch
            ->leftJoin('attribute_categorys_translations as tb_cur', function ($join) use ($language_id) {
                $join->on('tb_cur.attribute_category_id', '=', 'attribute_categorys.id')
                    ->where('tb_cur.language_id', '=', $language_id);
            })
            ->leftJoin('attribute_categorys_translations as tb_def', function ($join) use ($defaultLanguageId) {
                $join->on('tb_def.attribute_category_id', '=', 'attribute_categorys.id')
                    ->where('tb_def.language_id', '=', $defaultLanguageId);
            })
            ->where('attribute_categorys.publish', 1)
            ->orderBy('attribute_categorys.id', 'ASC')
            ->get();

            // ->selectRaw('
            //     COALESCE(tb_cur.name, tb_def.name) as name,
            //     COALESCE(tb_cur.description, tb_def.description) as description
            // ')
    }

    public function getAttributeCategoryByWhereIn($whereIn, int $language_id = 0, int $defaultLanguageId = 0)
    {
        $orderMap = array_flip($whereIn);

        $data = $this->model
            ->select([
                'attribute_categorys.id',
                'attribute_categorys.canonical',
            ])

            ->selectRaw('COALESCE(tb_cur.name, tb_def.name) as name') // nếu bản dịch không có lấy bản dịch theo ngôn ngữ mặc dịch
            ->leftJoin('attribute_categorys_translations as tb_cur', function ($join) use ($language_id) {
                $join->on('tb_cur.attribute_category_id', '=', 'attribute_categorys.id')
                    ->where('tb_cur.language_id', '=', $language_id);
            })
            ->leftJoin('attribute_categorys_translations as tb_def', function ($join) use ($defaultLanguageId) {
                $join->on('tb_def.attribute_category_id', '=', 'attribute_categorys.id')
                    ->where('tb_def.language_id', '=', $defaultLanguageId);
            })

            ->where('attribute_categorys.publish', '=', 1)
            ->whereIn('attribute_categorys.id', $whereIn)
            ->get()

            // lọc theo thứ tự dữ liệu đầu vào
            ->sortBy(function($item) use ($orderMap) {
                return $orderMap[$item->id];
            });

        return $data->values();
    }

}
