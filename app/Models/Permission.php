<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

//sử dụng thư viện xóa mền
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Traits\QueryScopes;

class Permission extends Model
{
    use HasFactory, SoftDeletes, QueryScopes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'permission',
        'delete_at',
    ];
    protected $table = 'permissions';
    
    // Quan hệ nhiều-nhiều giữa quyền và vai trò
    public function M_roles()
    {
        return $this->belongsToMany(Role::class, 'role_has_permissions', 'permission_id', 'role_id');
    }

    // Quan hệ nhiều-nhiều giữa quyền và người dùng
    public function M_users()
    {
        return $this->belongsToMany(User::class, 'user_has_permissions', 'permission_id', 'user_id');
    }
}