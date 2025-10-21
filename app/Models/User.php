<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

//sử dụng thư viện xóa mền
use Illuminate\Database\Eloquent\SoftDeletes;

use App\Traits\QueryScopes;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, SoftDeletes, QueryScopes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'province_id',
        'district_id',
        'ward_id',
        'address',
        'brithday',
        'image',
        'description',
        'user_agent',
        'ip',
        'delete_at',
        'publish'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected $table = 'users';
    // protected $primaryKey = 'id';
    // public $incrementing = false;

    public function M_roles()
    {
        return $this->belongsToMany(Role::class, 'role_user', 'user_id', 'role_id');
    }

    // Quan hệ nhiều-nhiều giữa người dùng và quyền
    public function M_permissions()
    {
        return $this->belongsToMany(Permission::class, 'user_has_permissions', 'user_id', 'permission_id');
    }

    // Lấy tất cả quyền của người dùng từ cả vai trò và quyền riêng

    // Accessor get{Tên thuộc tính}Attribute: 
    //     getPermissionsAttribute ->permissions
    //     getFullnameAttribute ->full_name
    public function getPermissionsAttribute()
    {
        // Lấy quyền từ roles
        $rolePermissions = $this->M_roles->flatMap(function ($role) {
            return $role->M_permissions;
        });

        // Lấy quyền trực tiếp của user
        $userPermissions = $this->M_permissions;

        // Gộp tất cả quyền và loại bỏ quyền trùng lặp
        return $rolePermissions->merge($userPermissions)->unique('id');
    }

    public function hasPermission($permissionName){

        // Kiểm tra người dùng có quyền xem hay không
        $permission = Permission::where('permission', $permissionName)->first();

        if (!$permission) {
            return false; // Nếu không tìm thấy quyền, trả về false
        }

        // Kiểm tra quyền từ vai trò của người dùng
        $hasRolePermission = $this->M_roles->flatMap(function ($role) use ($permission) {
            return $role->M_permissions->where('id', $permission->id);
        })->contains(true);

        // Kiểm tra quyền riêng của người dùng
        $hasUserPermission = $this->M_permissions->contains('id', $permission->id);

        // Nếu người dùng có quyền từ vai trò hoặc quyền riêng, trả về true
        return $hasRolePermission || $hasUserPermission;

        //contains => kiểm tra 1 phần từ có nằm trong condition
    }
}
