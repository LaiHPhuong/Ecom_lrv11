<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{

    protected $serviceBindings = [
        //Thành phố / quận / phường
        'App\Repositories\Interfaces\ProvinceRepositoryInterface' => 'App\Repositories\ProvinceRepository',
        'App\Repositories\Interfaces\DistrictRepositoryInterface' => 'App\Repositories\DistrictRepository',
        'App\Repositories\Interfaces\WardRepositoryInterface' => 'App\Repositories\WardRepository',

        // User
        'App\Repositories\Interfaces\UserRepositoryInterface' => 'App\Repositories\UserRepository',

        // Role
        'App\Repositories\Interfaces\RoleRepositoryInterface' => 'App\Repositories\RoleRepository',

        // Permission
        'App\Repositories\Interfaces\PermissionRepositoryInterface' => 'App\Repositories\PermissionRepository',

        // System
        'App\Repositories\Interfaces\SystemRepositoryInterface' => 'App\Repositories\SystemRepository',

        // Language
        'App\Repositories\Interfaces\LanguageRepositoryInterface' => 'App\Repositories\LanguageRepository',

        // Slide
        'App\Repositories\Interfaces\SlideRepositoryInterface' => 'App\Repositories\SlideRepository',

        // Menu
        'App\Repositories\Interfaces\MenuRepositoryInterface' => 'App\Repositories\MenuRepository',
        // MenuGroup
        'App\Repositories\Interfaces\MenuGroupRepositoryInterface' => 'App\Repositories\MenuGroupRepository',

        // PostCategory
        'App\Repositories\Interfaces\PostCategoryRepositoryInterface' => 'App\Repositories\PostCategoryRepository',

        // Post
        'App\Repositories\Interfaces\PostRepositoryInterface' => 'App\Repositories\PostRepository',

        // ProductCategory
        'App\Repositories\Interfaces\ProductCategoryRepositoryInterface' => 'App\Repositories\ProductCategoryRepository',

        // Product
        'App\Repositories\Interfaces\ProductRepositoryInterface' => 'App\Repositories\ProductRepository',

        // ProductVariant
        'App\Repositories\Interfaces\ProductVariantRepositoryInterface' => 'App\Repositories\ProductVariantRepository',

        // ProductVariantAttribute
        'App\Repositories\Interfaces\ProductVariantAttributeRepositoryInterface' => 'App\Repositories\ProductVariantAttributeRepository',

        // AttributeCategory
        'App\Repositories\Interfaces\AttributeCategoryRepositoryInterface' => 'App\Repositories\AttributeCategoryRepository',

        // Attribute
        'App\Repositories\Interfaces\AttributeRepositoryInterface' => 'App\Repositories\AttributeRepository',

        // Coupon
        'App\Repositories\Interfaces\CouponRepositoryInterface' => 'App\Repositories\CouponRepository',

        // Order
        'App\Repositories\Interfaces\OrderRepositoryInterface' => 'App\Repositories\OrderRepository',

        // OrderPayment
        'App\Repositories\Interfaces\OrderPaymentRepositoryInterface' => 'App\Repositories\OrderPaymentRepository',

        // Customer
        'App\Repositories\Interfaces\CustomerRepositoryInterface' => 'App\Repositories\CustomerRepository',

        // Contact
        'App\Repositories\Interfaces\ContactRepositoryInterface' => 'App\Repositories\ContactRepository',

        // Review
        'App\Repositories\Interfaces\ReviewRepositoryInterface' => 'App\Repositories\ReviewRepository',
    ];

    /**
     * Register services.
     */
    public function register(): void
    {
        foreach ($this->serviceBindings as $key => $val) {
            $this->app->bind($key, $val);
        }
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
