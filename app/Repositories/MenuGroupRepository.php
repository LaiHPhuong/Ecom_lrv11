<?php

namespace App\Repositories;

use App\Models\MenuGroup;
use App\Repositories\Interfaces\MenuGroupRepositoryInterface;
use App\Repositories\BaseRepository;

class MenuGroupRepository extends BaseRepository implements MenuGroupRepositoryInterface
{
    protected $model;

    public function __construct(
        MenuGroup $model
    ) {
        $this->model = $model;
    }

    
}