<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

// sử dụng Validator để custom điều kiện Request
use Illuminate\Support\Facades\Validator;
use DateTime;
use Carbon\Carbon;

// ViewComposers
use App\Http\ViewComposers\LanguageComposer;
use App\Http\ViewComposers\LanguageCurrentComposer;
use App\Http\ViewComposers\MenuComposer;
use App\Http\ViewComposers\CartComposer;

class AppServiceProvider extends ServiceProvider
{
    protected $serviceBindings = [
        // User
        'App\Services\Interfaces\UserServiceInterface' => 'App\Services\UserService',

        // Role
        'App\Services\Interfaces\RoleServiceInterface' => 'App\Services\RoleService',

        // Permission
        'App\Services\Interfaces\PermissionServiceInterface' => 'App\Services\PermissionService',

        // System
        'App\Services\Interfaces\SystemServiceInterface' => 'App\Services\SystemService',

        // Language
        'App\Services\Interfaces\LanguageServiceInterface' => 'App\Services\LanguageService',

        // Slide
        'App\Services\Interfaces\SlideServiceInterface' => 'App\Services\SlideService',

        // Menu
        'App\Services\Interfaces\MenuServiceInterface' => 'App\Services\MenuService',
        // MenuGroup
        'App\Services\Interfaces\MenuGroupServiceInterface' => 'App\Services\MenuGroupService',

        // PostCategory
        'App\Services\Interfaces\PostCategoryServiceInterface' => 'App\Services\PostCategoryService',

        // Post
        'App\Services\Interfaces\PostServiceInterface' => 'App\Services\PostService',

        // ProductCategory
        'App\Services\Interfaces\ProductCategoryServiceInterface' => 'App\Services\ProductCategoryService',

        // Product
        'App\Services\Interfaces\ProductServiceInterface' => 'App\Services\ProductService',

        // AttributeCategory
        'App\Services\Interfaces\AttributeCategoryServiceInterface' => 'App\Services\AttributeCategoryService',

        // Attribute
        'App\Services\Interfaces\AttributeServiceInterface' => 'App\Services\AttributeService',

        // Coupon
        'App\Services\Interfaces\CouponServiceInterface' => 'App\Services\CouponService',

        //Giỏi hàng
        'App\Services\Interfaces\CartServiceInterface' => 'App\Services\CartService',

        //Đơn hàng
        'App\Services\Interfaces\OrderServiceInterface' => 'App\Services\OrderService',

        //Khách hàng
        'App\Services\Interfaces\CustomerServiceInterface' => 'App\Services\CustomerService',

        //Liên hệ
        'App\Services\Interfaces\ContactServiceInterface' => 'App\Services\ContactService',

        //Đánh giá
        'App\Services\Interfaces\ReviewServiceInterface' => 'App\Services\ReviewService',
    ];


    /**
     * Register any application services.
     */
    public function register(): void
    {
        foreach ($this->serviceBindings as $key => $val) {
            $this->app->bind($key, $val);
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //Cài mặc định ngày giời Ho_Chi_Minh
        date_default_timezone_set('Asia/Ho_Chi_Minh');

        //custom_date_format: kiểm tra có đúng định dạng d/m/Y H:i không
        Validator::extend('custom_date_format', function($attribute, $value, $parameters, $validator){
            return Datetime::createFromFormat('d/m/Y H:i', $value) !== false;
        });

        //custom_after: Kiểm tra ngày kết thúc có lớn hơn không
        Validator::extend('custom_after', function($attribute, $value, $parameters, $validator){
            $startDate = Carbon::createFromFormat('d/m/Y H:i', $validator->getData()[$parameters[0]]);
            $endDate = Carbon::createFromFormat('d/m/Y H:i', $value);
            
            return $endDate->greaterThan($startDate) !== false;
        });

        // View composer
        view()->composer('*', function($view){
            $composerClasses = [
                LanguageComposer::class, //danh sách ngôn ngữ
                LanguageCurrentComposer::class, // ngôn ngữ mặc định

                MenuComposer::class,
                CartComposer::class,
            ];

            foreach($composerClasses as $key => $val){
                $composer = app()->make($val);
                $composer->compose($view);
            }
        });
    }
}
