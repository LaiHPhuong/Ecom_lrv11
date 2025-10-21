<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

//sử dụng thư viện xóa mền
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Traits\QueryScopes;

class Menu extends Model
{
    use HasFactory, QueryScopes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'menu_group_id',
        'parent_id',
        'order',

        'name',
        'canonical',
        'model',

        'image',
        'icon',

        'language_id',

        'user_id',
        'publish',
    ];
    protected $table = 'menus';
    protected $primaryKey = 'id';

    public function M_translations()
    {
        return $this->hasMany(MenuTranslation::class);
    }

    // Định nghĩa quan hệ nhiều-một
    public function M_menu_groups()
    {
        return $this->belongsTo(MenuGroup::class, 'menu_group_id', 'id');
    }

}