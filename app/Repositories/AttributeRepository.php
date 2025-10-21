<?php

namespace App\Repositories;

use App\Models\Attribute;
use App\Repositories\Interfaces\AttributeRepositoryInterface;
use App\Repositories\BaseRepository;

class AttributeRepository extends BaseRepository implements AttributeRepositoryInterface
{
    protected $model;

    public function __construct(
        Attribute $model
    ) {
        $this->model = $model;
    }
    
    // tìm "thuộc tính" theo từ khóa và ngôn ngữ mặc định
    public function searchAttribute(
        string $keyword = '', 
        array $option = [], 
        int $language_id = 0
    ) 
    {
        return $this->model->select([
            'attributes.id',
            'attributes.attribute_category_id',
            'attributes.canonical',
            'attributes.image',
            'attributes.publish',

            'tb2.name',
        ])
        ->join('attributes_translations as tb2', 'tb2.attribute_id', '=', 'attributes.id')
        ->whereHas('M_attribute_categorys', function($query) use ($option){
            $query->where('attribute_category_id', $option['attributeCategoryID']);
        })
        ->where('tb2.language_id', '=' ,$language_id)
        ->where('tb2.name', 'like', '%'.$keyword.'%')
        ->get();
    }

    // tìm "thuộc tính" theo mảng id attributeArray và ngôn ngữ mặc định
    public function findAttributeByIdArray(
        int $attributeCategoryID = null, 
        array $attributeArray = [],
        int $language_id = 0
    ) 
    {
        // Lấy các bản ghi theo ID mà không sắp xếp
        $attributes = $this->model->select([
            'attributes.id',
            'tb2.name',
        ])
        ->join('attributes_translations as tb2', 'tb2.attribute_id', '=', 'attributes.id')
        ->whereHas('M_attribute_categorys', function($query) use ($attributeCategoryID) {
            $query->where('attribute_category_id', $attributeCategoryID);
        })
        ->where('tb2.language_id', '=' ,$language_id)
        ->whereIn('attributes.id', $attributeArray)
        ->get();

        // Sắp xếp kết quả theo thứ tự của attributeArray
        $sortedAttributes = $attributes->sortBy(function($attribute) use ($attributeArray) {
            return array_search($attribute->id, $attributeArray);
        });

        return $sortedAttributes;

    }

    public function getAttributeByWhereIn(
        array $attributeArray = [], int $language_id = 0, int $defaultLanguageId = 0
    ) {
        if (empty($attributeArray)) {
            // trả về collection rỗng
            return collect();
        }

        return $this->model
            ->select([
                'attributes.id',
                'attributes.attribute_category_id',
                'attributes.canonical',
                'attributes.image',
            ])
            ->selectRaw('COALESCE(tb_cur.name, tb_def.name) as name')
            ->leftJoin('attributes_translations as tb_cur', function ($join) use ($language_id) {
                $join->on('tb_cur.attribute_id', '=', 'attributes.id')
                    ->where('tb_cur.language_id', '=', $language_id);
            })
            ->leftJoin('attributes_translations as tb_def', function ($join) use ($defaultLanguageId) {
                $join->on('tb_def.attribute_id', '=', 'attributes.id')
                    ->where('tb_def.language_id', '=', $defaultLanguageId);
            })
            ->where('attributes.publish', '=', 1)
            ->whereIn('attributes.id', $attributeArray)
            ->orderByRaw("FIELD(attributes.id, " . implode(',', $attributeArray) . ")")
            ->get();
    }

    


}