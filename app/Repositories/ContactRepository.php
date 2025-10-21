<?php

namespace App\Repositories;

use App\Models\Contact;
use App\Repositories\Interfaces\ContactRepositoryInterface;
use App\Repositories\BaseRepository;

class ContactRepository extends BaseRepository implements ContactRepositoryInterface
{
    protected $model;

    public function __construct(
        Contact $model
    ) {
        $this->model = $model;
    }

    public function pagination(
        array $column = ['*'], 
        array $condition = [],
        int $perpage = 20,
        array $extend = [],
        array $orderby = ['id','DESC'],
        array $join = [],
        array $relations = [],
        array $rawquery = []
    ){
        $query = $this->model->select($column);
        $query
        ->CustomKeyword(
            $condition['keyword'] ?? NULL, 
            ['fullname', 'phone', 'email', 'address'], 
            []
        )
        ->customerCreatedAt($condition['created_at'] ?? null)
        ->CustomPublish($condition['publish_filter'] ?? NULL)
        ->CustomWhere($condition['where'] ?? NULL)
        ->CustomWhereRaw($rawquery['whereRaw'] ?? NULL)
        ->CustomRelations($relations ?? NULL)
        ->CustomJoin($join ?? NULL)
        ->CustomGroupBy($extend['groupBy'] ?? NULL)
        ->CustomOrderBy($orderby ?? NULL);
        //echo $query->toSql();die;
        return $query->paginate($perpage)
        ->withQueryString()
        ->withPath(env('APP_URL').$extend['path']);

        //Sử dụng Traits để query
    }
}