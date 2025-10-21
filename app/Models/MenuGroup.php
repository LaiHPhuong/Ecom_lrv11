<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

//sử dụng thư viện xóa mền
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Traits\QueryScopes;

class MenuGroup extends Model
{
    use HasFactory, SoftDeletes, QueryScopes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'keyword',
        'user_id',
        'publish',
        'delete_at',
    ];
    protected $table = 'menu_groups';
    protected $primaryKey = 'id';
    
    public function M_menus()
    {
        return $this->hasMany(Menu::class, 'menu_group_id', 'id');
    }
}