<?php

namespace App\Repositories\Interfaces;

interface BaseRepositoryInterface
{
    public function create(array $payload = []);
    public function createPivot($model, array $payload = [], string $relation = '');
    public function insert(array $payload = []);
    
    public function update(int $id = 0, array $payload = []);
    public function updateByWhere(array $condition = [],array $payload = []);
    public function delete(int $id = 0);
    public function forceDelete(int $id = 0);
    public function forceDeleteByCondition(array $condition = []);
        
    public function all(array $relation = []);
    public function findById(int $modelId, array $column = ['*'], array $relation = []);
    public function findByCondition(
        $condition = [], 
        $get = false, 
        $relation = [], 
        $orderby = ['id','DESC'], 
        array $param = [],
        array $withCount = [],
        $limit = null,
    );

    public function pagination(
        array $column = ['*'], 
        array $condition = [],
        int $perpage = 20,
        array $extend = [],
        array $orderby = ['id','DESC'],
        array $join = [],
        array $relations = [],
        array $rawquery = []
    );

    public function updateByWhereIn(
        string $WhereInField ='',
        array $WhereIn = [],
        array $payload = []
    );




    
    public function paginationTrash(
        array $column = ['*'], 
        array $condition = [],
        int $perpage = 20,
        array $extend = [],
        array $orderby = ['id','DESC'],
        array $join = [],
        array $relations = [],
        array $rawquery = []
    );
    public function restore(int $id = 0);
    public function restoreAll(array $ids = []);
}