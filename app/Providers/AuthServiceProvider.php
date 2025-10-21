<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

use App\Models\User;
use App\Models\Permission;
use Illuminate\Support\Facades\Gate;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        //
    ];

    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //AuthorizesRequests

        $this->registerPolicies();
        Gate::define('modules', function(User $user, $permissionName){

            // Kiểm tra người dùng có quyền xem hay không
            $permission = Permission::where('permission', $permissionName)->first();

            if (!$permission) {
                return false; // Nếu không tìm thấy quyền, trả về false
                //abort(403);
            }

            // Kiểm tra quyền từ vai trò của người dùng
            $hasRolePermission = $user->M_roles->flatMap(function ($role) use ($permission) {
                return $role->M_permissions->where('id', $permission->id);
            })->contains(true);

            // Kiểm tra quyền riêng của người dùng
            $hasUserPermission = $user->M_permissions->contains('id', $permission->id);

            // Nếu người dùng có quyền từ vai trò hoặc quyền riêng, trả về true
            return $hasRolePermission || $hasUserPermission;
        });
    }
}
