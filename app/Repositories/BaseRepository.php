<?php

namespace App\Repositories;

use App\Repositories\Interfaces\BaseRepositoryInterface;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Support\Carbon;

class BaseRepository implements BaseRepositoryInterface
{
    protected $model;

    public function __construct(
        Model $model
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
    )
    {
        $query = $this->model->select($column);
        $query
        ->CustomKeyword($condition['keyword'] ?? NULL)
        ->CustomPublish($condition['publish_filter'] ?? NULL)
        ->CustomWhere($condition['where'] ?? NULL)
        ->CustomWhereRaw($rawquery['whereRaw'] ?? NULL)
        ->CustomRelations($relations ?? NULL)
        ->CustomJoin($join ?? NULL)
        ->CustomGroupBy($extend['groupBy'] ?? NULL)
        ->CustomOrderBy($orderby ?? NULL);

        // $sql = $query->toSql();
        // $bindings = $query->getBindings();
        // foreach ($bindings as $binding) {
        //     $value = is_numeric($binding) ? $binding : "'{$binding}'";
        //     $sql = preg_replace('/\?/', $value, $sql, 1);
        // }
        //echo $sql;
        // exit;
        // dd($sql);
        // dump($sql);

        return $query->paginate($perpage)
        ->withQueryString()
        ->withPath(env('APP_URL').$extend['path']);

        //Sử dụng Traits để query
    }
    
    public function create(array $payload = [])
    {
        $model = $this->model->create($payload);
        return $model->fresh();
    }

    public function createPivot($model, array $payload = [], string $relation = ''){
        return $model->{$relation}()->attach($model->id, $payload);
    }

    public function insert(array $payload = []){
        return $this->model->insert($payload);
    }

    public function update(int $id = 0, array $payload = [])
    {
        $model = $this->findById($id);
        $model->fill($payload);
        $model->save();
        return $model; // trả về dữ liệu
        //return $model->update($payload); // trả về true fasle
    }

    public function updateByWhereIn(
        string $WhereInField ='',
        array $WhereIn = [],
        array $payload = []
    ){
        //WhereIn(tên cột, [1,2,3])
        return $this->model->WhereIn($WhereInField,$WhereIn)->update($payload);
    }

    // Cập nhật vào Model với điều kiền nào đó
    public function updateByWhere(array $condition = [],array $payload = []){
        $query = $this->model->newQuery();
        foreach($condition as $key => $val){
            $query->where($val[0], $val[1] , $val[2]);
        }

        return $query->update($payload);
    }

    public function updateOrInsert(array $condition = [],array $payload = []){
        // $condition là 1 điều kiện
        return $this->model->updateOrInsert($condition, $payload);
    }
    

    public function delete(int $id = 0){
        return $model = $this->findById($id)->delete();
    }
    
    //Xóa cứng sử dụng forceDelete
    public function forceDelete(int $id = 0){
        return $model = $this->findById($id)->forceDelete();
    }

    //Xóa cứng có điều kiện
    public function forceDeleteByCondition(array $condition = []){
        $query = $this->model->newQuery();
        foreach($condition as $key => $val){
            $query->where($val[0], $val[1] , $val[2]);
        }

        return $query->forceDelete();
    }

    public function all(array $relation = [])
    {
        return $this->model->with($relation)->get();
    }

    public function allPublish(array $relation = [])
    {
        return $this->model->where('publish', '=' ,'1')->with($relation)->get();
    }

    public function findById(
        int $modelId,
        array $column = ['*'],
        array $relation = []
    )
    {
        return $this->model->select($column)->with($relation)->findOrFail($modelId);
    }

    public function findByCondition(
        $condition = [], 
        $get = false, 
        $relations = [], 
        $orderby = [],
        array $param = [],
        array $withCount = [],
        $limit = null,
    )
    {
        $query = $this->model->newQuery();
        foreach($condition as $key => $val){
            $query->where($val[0], $val[1] , $val[2]);
        }
        if(isset($param['whereIn'])){
            $query->whereIn($param['whereInField'], $param['whereIn']);
        }

        if (!empty($relations)) {
            foreach ($relations as $key => $relation) {
                if ($relation === 'withFallbackTranslation') {
                    $query->withFallbackTranslation();
                }

                // Case 1: ['relation' => fn($q) => ...]
                else if (is_string($key) && is_callable($relation)) {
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

        // if($relation){
		// 	$query->with($relation);
		// }
        // if($relation){
		// 	$query->withCount($withCount);
		// }
        
		if ($orderby) {
            $query->orderBy($orderby[0], $orderby[1]);
        } else {
            $query->orderBy('id', 'DESC');
        }

        if ($limit) {
            $query->limit($limit);
        }
        //echo $query->toSql();die;
        return ($get == false) ? $query->first() : $query->get();
    }

    public function breadcrumb($model,$params)
    {
        if($model!=''){
            // Trích xuất các tham số từ $params
            $table = $params['table'];                 // Tên bảng chính
            $foreignKey = $params['foreignkey'];       // Khóa ngoại trong bảng dịch
            $languageId = $params['currentLanguageId']; // ID ngôn ngữ hiện tại
            $defaultLanguageId = $params['defaultLanguageId']; // ID ngôn ngữ mặc định

            return $this->model
                ->select([
                    "{$table}.id",
                    "{$table}.canonical",
                    "{$table}.publish",
                ])
                ->selectRaw('COALESCE(tb_cur.name, tb_def.name) as name') // Nếu bản dịch không có, lấy bản dịch theo ngôn ngữ mặc định
                ->leftJoin("{$table}_translations as tb_cur", function ($join) use ($languageId, $table, $foreignKey) {
                    $join->on("tb_cur.{$foreignKey}", '=', "{$table}.id")
                        ->where('tb_cur.language_id', '=', $languageId);
                })
                ->leftJoin("{$table}_translations as tb_def", function ($join) use ($defaultLanguageId, $table, $foreignKey) {
                    $join->on("tb_def.{$foreignKey}", '=', "{$table}.id")
                        ->where('tb_def.language_id', '=', $defaultLanguageId);
                })
                ->where("{$table}.lft", '<=', $model->lft)
                ->where("{$table}.rgt", '>=', $model->rgt)
                ->where("{$table}.publish", '=', 1)
                ->orderBy("{$table}.id", 'ASC')
                ->get();

            // ->selectRaw('
            //     COALESCE(tb_cur.name, tb_def.name) as name,
            //     COALESCE(tb_cur.description, tb_def.description) as description
            // ')

        }else{
            return false;
        }
        
    }





    // ========================
    // Thùng rác
    public function paginationTrash(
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
        ->CustomKeyword($condition['keyword'] ?? NULL)
        ->CustomPublish($condition['publish_filter'] ?? NULL)
        ->CustomWhere($condition['where'] ?? NULL)
        ->CustomWhereRaw($rawquery['whereRaw'] ?? NULL)
        ->CustomRelations($relations ?? NULL)
        ->CustomJoin($join ?? NULL)
        ->CustomGroupBy($extend['groupBy'] ?? NULL)
        ->CustomOrderBy($orderby ?? NULL)
        
        ->onlyTrashed();
        // $sql = $query->toSql();
        // $bindings = $query->getBindings();
        // foreach ($bindings as $binding) {
        //     $value = is_numeric($binding) ? $binding : "'{$binding}'";
        //     $sql = preg_replace('/\?/', $value, $sql, 1);
        // }
        //echo $sql;
        // exit;
        // dd($sql);
        // dump($sql);

        return $query->paginate($perpage)
        ->withQueryString()
        ->withPath(env('APP_URL').$extend['path']);

        //Sử dụng Traits để query
    }
    public function restore(int $id = 0)
    {
        return $model = $this->model->withTrashed()->find($id)->restore();
    }
    public function restoreAll(array $ids = [])
    {
        return $model = $this->model->withTrashed()->whereIn('id', $ids)->restore();
    }
    public function trashForceDelete(int $id = 0)
    {
        return $model = $this->model->withTrashed()->find($id)->forceDelete();
    }
    public function trashForceDeleteAll(array $ids = [])
    {
        return $model = $this->model->withTrashed()->whereIn('id', $ids)->forceDelete();
    }


    // ghi log
    public function logInsert(int $idUser = 0, string $action = '')
    {
        
        $date = Carbon::now()->toDateString();
        $payload = [
            'user_id' => $idUser,
            'date' => $date,
            'action' => $action,
        ];
        $log = $this->findByCondition(
            [
                ['user_id', '=', $idUser],
                ['date', '=', $date],
            ]
        );

        if($log == ''){
            $model = $this->model->create($payload);
            return $model->fresh();
        }else{
            $act_now = strip_tags($log->action);
            $act_now .= "###" . $action;

            $payload = [
                'action' => $act_now,
            ];

            $model = $this->findByCondition(
                [
                    ['user_id', '=', $idUser]
                ]
            );
            $model->fill($payload);
            $model->save();
            return $model;
        }
    }
}