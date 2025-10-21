<?php
namespace App\Traits;

trait QueryScopes
{
    public function scopeCustomKeyword($query ,$keyword, $fieldSearch = [], $whereHas = [] ){
        if(!empty($keyword)){
            if(count($fieldSearch)){
                foreach($fieldSearch as $key => $val){
                    $query->orWhere($val, 'LIKE', '%'.$keyword.'%');
                }
            }else{
                $query->where('name', 'LIKE', '%'.$keyword.'%');
            }
        }

        // tìm trong mối quan hệ
        if(isset($whereHas) && count($whereHas)){
            $field = $whereHas['field'];
            $query->orWhereHas($whereHas['relation'], function($query) use ($field, $keyword){
                $query->where($field, 'LIKE', '%'.$keyword.'%');
            });
        }

        return $query;
    }

    public function scopeCustomEmail($query ,$keyword){
        if(!empty($keyword)){
            $query->orWhere('email', 'LIKE', '%'.$keyword.'%');
        }
        return $query;
    }
    public function scopeCustomPhone($query ,$keyword){
        if(!empty($keyword)){
            $query->orWhere('phone', 'LIKE', '%'.$keyword.'%');
        }
        return $query;
    }

    public function scopeCustomPublish($query ,$publish){
        if($publish==1 && $publish!='-1'){
            $query->where('publish', '=', '1');
        }elseif($publish==2 && $publish!='-1'){
            $query->where('publish', '=', '0');
        }
        return $query;
    }

    public function scopeCustomWhere($query ,$where = []){
        if(!empty($where) && count($where)){
            foreach($where as $key => $val){
                $query->where($val[0], $val[1], $val[2]);
            }
        }
        return $query;
    }

    public function scopeCustomWhereRaw($query ,$where_Raw = []){
        if(!empty($where_Raw) && count($where_Raw)){
            foreach($where_Raw as $key => $val){
                $query->whereRaw($val[0],$val[1]);
            }
        }
        return $query;
    }

    //'M_products_category_product', // case 1
    //['M_products_category_product.translation'], // case 2
    //'M_products_category_product' => fn($q) => $q->withFallbackTranslation() // case 3

    public function scopeCustomRelations($query, $relations)
    {
        if (!empty($relations)) {
            foreach ($relations as $key => $relation) {
                // Case 1: ['relation' => fn($q) => ...]
                if (is_string($key) && is_callable($relation)) {
                    $query->with([$key => $relation]);
                }

                // Case 2: ['relation1', 'relation2']
                else if (is_string($relation)) {
                    $query->withCount($relation);
                    $query->with($relation);
                }

                // Case 3: [['relation1.sub', 'relation2.sub']]
                else if (is_array($relation)) {
                    $query->with($relation);
                }
            }
        }
        return $query;
    }



    public function scopeCustomJoin($query ,$join){
        if(is_array($join) && count($join)){
            foreach($join as $key => $val){
                $query->join($val[0], $val[1], $val[2], $val[3]);
            }
        }
        return $query;
    }

    public function scopeCustomGroupBy($query ,$groupBy){
        if(!empty($groupBy)){
            $query->groupBy($groupBy);
        }
        return $query;
    }
    
    public function scopeCustomOrderBy($query ,$orderBy){
        if(is_array($orderBy) && count($orderBy)){
            $query->orderby($orderBy[0],$orderBy[1]);
        }
        return $query;
    }
    
    public function scopeCustomerCreatedAt($query, $condition){
        if(!empty($condition)){
            $explode = explode('-', $condition);
            $explode = array_map('trim', $explode);
            $startDate = convertDateTime($explode[0], 'Y-m-d 00:00:00', 'm/d/Y');
            $endDate = convertDateTime($explode[1], 'Y-m-d 23:59:59', 'm/d/Y');

           $query->whereDate('created_at', '>=', $startDate);
           $query->whereDate('created_at', '<=', $endDate);
        }

        return $query;
    }
}
?>