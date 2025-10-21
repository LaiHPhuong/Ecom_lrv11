<?php

namespace App\Repositories;

use App\Models\Menu;
use App\Repositories\Interfaces\MenuRepositoryInterface;
use App\Repositories\BaseRepository;

class MenuRepository extends BaseRepository implements MenuRepositoryInterface
{
    protected $model;

    public function __construct(
        Menu $model
    ) {
        $this->model = $model;
    }

    public function findMenuByGroupId(string $menu_group_id = '', int $language_id = 0, int $defaultLanguageId = 0) {
        return $this->model->select([
            'menus.*',
        ])
        ->with(
            [
                //'M_menu_groups',
            ]
        )
        ->where('menus.menu_group_id', $menu_group_id)
        ->where('menus.publish', '=' , 1)
        ->get();
    }

    public function deleteWhere(array $conditions)
    {
        return $this->model->where($conditions)->delete();
    }
}