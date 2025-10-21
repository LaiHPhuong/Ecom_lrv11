<?php

use Illuminate\Support\Facades\Route;

// ✅ Controllers BACKEND ✅
use App\Http\Controllers\Backend\AuthController;
use App\Http\Controllers\Backend\DashboardController;

use App\Http\Controllers\Backend\UserController;
use App\Http\Controllers\Backend\RoleController;
use App\Http\Controllers\Backend\PermissionController;
use App\Http\Controllers\Backend\SystemController;
use App\Http\Controllers\Backend\LanguageController;
use App\Http\Controllers\Backend\SlideController;
use App\Http\Controllers\Backend\MenuController;

use App\Http\Controllers\Backend\WidgetController;

use App\Http\Controllers\Backend\PostCategoryController;
use App\Http\Controllers\Backend\PostController;

use App\Http\Controllers\Backend\ProductCategoryController;
use App\Http\Controllers\Backend\ProductController;

use App\Http\Controllers\Backend\AttributeCategoryController;
use App\Http\Controllers\Backend\AttributeController;

use App\Http\Controllers\Backend\CouponController;

use App\Http\Controllers\Backend\OrderController;

use App\Http\Controllers\Backend\CustomerController;

use App\Http\Controllers\Backend\ContactController;

use App\Http\Controllers\Backend\ReviewController;

// ✅ Controllers BACKEND AJAX ✅
use App\Http\Controllers\Ajax\BE\DashboardController as AjaxDashboardController;
use App\Http\Controllers\Ajax\BE\AttributeController as AjaxAttributeController;
use App\Http\Controllers\Ajax\BE\OrderController as AjaxOrderController;
use App\Http\Controllers\Ajax\BE\SlideController as AjaxSlideController;
use App\Http\Controllers\Ajax\BE\MenuController as AjaxMenuController;

// ===================================================================================//
// ===================================================================================//
// ===================================================================================//
use App\Http\Controllers\Ajax\LocationController;
// ===================================================================================//
// ===================================================================================//
// ===================================================================================//

// ✅ Controllers FRONTEND ✅
use App\Http\Controllers\Frontend\HomeController;

use App\Http\Controllers\Frontend\PostCategoryController as FePostCategoryController;
use App\Http\Controllers\Frontend\PostController as FePostController;

use App\Http\Controllers\Frontend\ProductCategoryController as FeProductCategoryController;
use App\Http\Controllers\Frontend\ProductController as FeProductController;

use App\Http\Controllers\Frontend\CartController as FeCartController;

use App\Http\Controllers\Frontend\ContactController as FeContactController;

use App\Http\Controllers\Frontend\AuthController as FeAuthController;
use App\Http\Controllers\Frontend\CustomerController as FeCustomerController;

// ✅ Controllers FRONTEND AJAX ✅
use App\Http\Controllers\Ajax\FE\CartController as AjaxCartController;
use App\Http\Controllers\Ajax\FE\CouponController as AjaxCouponController;
use App\Http\Controllers\Ajax\FE\SearchFEController as AjaxSearchFEController;
use App\Http\Controllers\Ajax\FE\OrderController as AjaxFeOrderController;

// Route::get('/', function () {
//     return view('welcome');
// });

// FRONTEND
Route::group(['middleware' => ['Felocalce']], function () {
    Route::get('/', [HomeController::class, 'index'])->name('home.index');

    //THAY ĐỔI NGÔN NGỮ
    Route::get('changeLanguage/{code}', [HomeController::class, 'changeLanguage'])->name('changeLanguage');

    // TRANG LIÊN HỆ
    Route::get('lien-he.html', [FeContactController::class, 'index'])->name('fecontact.index');
    Route::post('lien-he.html/store', [FeContactController::class, 'store'])->name('fecontact.store');

    Route::get('searchAutoComplete', [AjaxSearchFEController::class, 'searchAutoComplete'])->name('ajax.searchfe.searchAutoComplete');

    //BÀI VIẾT
    Route::get('blogs', [HomeController::class, 'blogs'])->name('home.blogs');
    Route::get('chuyen-muc/{canonical}', [FePostCategoryController::class, 'index'])->name('fepostcategory.index')->where('canonical', '[a-zA-Z0-9-]+');
    Route::get('{canonical}.htm', [FePostController::class, 'index'])->name('fepost.index')->where('canonical', '[a-zA-Z0-9-]+');

    // Tìm kiếm BÀI VIẾT
    Route::get('tim-kiem-bai-viet', [FePostCategoryController::class, 'searchPost'])->name('fepost.tim-kiem-bai-viet');
    Route::post('ajaxSearchPost', [FePostCategoryController::class, 'ajaxSearchPost'])->name('fepost.ajaxSearchPost');


    //SẢN PHẨM
    Route::get('danh-muc-san-pham/{canonical}', [FeProductCategoryController::class, 'index'])->name('feproductcategory.index')->where('canonical', '[a-zA-Z0-9-]+');
    
    // load ajax lọc sản phẩm
    Route::post('product-filter-loadajax.html', [FeProductCategoryController::class, 'filterProduct'])->name('products.filter.loadajax');
    
    Route::get('{canonical}.html', [FeProductController::class, 'index'])->name('feproduct.index')->where('canonical', '[a-zA-Z0-9-]+');

    // load ajax đánh giá sản phẩm
    Route::post('ajax/review/load', [FeProductController::class, 'loadReview'])->name('ajax.review.load');
    
    // gửi đánh giá sản phẩm
    Route::post('ajax/review/create', [FeProductController::class, 'createReview'])->name('ajax.review.create');

    // GIỎ HÀNG - THANH TOÁN - THÀNH CÔNG
    Route::get('thanh-toan', [FeCartController::class, 'index'])->name('fecart.index');
    Route::post('cart/store', [FeCartController::class, 'store'])->name('cart.store');
    Route::get('cart/success/{code}', [FeCartController::class, 'success'])->name('cart.success')->where(['code' => '[0-9]+']);

    // KHÁCH HÀNG
    Route::get('customer/login', [FeAuthController::class, 'index'])->name('fe.auth.customer.login');
    Route::post('customer/check/login', [FeAuthController::class, 'login'])->name('fe.auth.customer.dologin');

    //đăng ký
    Route::get('customer/register', [FeAuthController::class, 'register'])->name('fe.auth.customer.register');
    Route::post('customer/registerAccount', [FeAuthController::class, 'registerAccount'])->name('fe.auth.customer.registerAccount');

    //lấy lại mật khẩu
    Route::get('customer/password/forgot', [FeAuthController::class, 'forgotCustomerPassword'])->name('fe.auth.customer.password.forgot');
    Route::get('customer/password/verifyemail', [FeAuthController::class, 'verifyCustomerEmail'])->name('fe.auth.customer.password.verifyemail');
    Route::get('customer/password/update', [FeAuthController::class, 'updatePassword'])->name('fe.auth.customer.update.password');
    Route::post('customer/password/change', [FeAuthController::class, 'changePassword'])->name('fe.auth.customer.change.password');

    Route::group(['middleware' => ['customer']], function () {
        Route::get('customer/profile', [FeCustomerController::class, 'profile'])->name('fe.customer.profile');

        //Cập nhật thông tin
        Route::post('customer/profile/update', [FeCustomerController::class, 'updateProfile'])->name('fe.customer.profile.update');

        //Khôi phục mật khẩu
        Route::post('customer/profile/password/recovery', [FeCustomerController::class, 'passwordRecovery'])->name('fe.customer.profile.password.recovery');

        Route::get('customer/logout', [FeCustomerController::class, 'logout'])->name('fe.customer.logout');

        Route::post('ajax/order/viewDetailOrder', [AjaxFeOrderController::class, 'viewDetailOrder'])->name('ajax.order.viewDetailOrder');
    });

    // === AJAX ===
    Route::post('ajax/cart/create', [AjaxCartController::class, 'create'])->name('ajax.cart.create');
    Route::post('ajax/cart/update', [AjaxCartController::class, 'update'])->name('ajax.cart.update');
    Route::post('ajax/cart/delete', [AjaxCartController::class, 'delete'])->name('ajax.cart.delete');
    Route::post('ajax/coupon/list', [AjaxCouponController::class, 'list'])->name('ajax.coupon.list');
    Route::post('ajax/coupon/applycoupon', [AjaxCouponController::class, 'applycoupon'])->name('ajax.coupon.applycoupon');
});

// BACKEND
Route::get('/admin', [AuthController::class, 'index'])->name('auth.admin')->middleware('loginMiddleware');
Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
Route::get('/logout', [AuthController::class, 'logout'])->name('auth.logout');

Route::middleware(['adminMiddleware', 'Belocalce'])->group(function () {
    //Thay đổi ngôn ngữ
    Route::get('changeLanguageBe/{code}', [DashboardController::class, 'changeLanguageBe'])->name('changeLanguageBe');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    Route::get('/file-manager', [DashboardController::class, 'fileManager'])->name('file-manager.index');

    // === USER ===
    Route::group(['prefix' => 'user'], function () {
        Route::get('index', [UserController::class, 'index'])->name('user.index');
        Route::get('create', [UserController::class, 'create'])->name('user.create');
        Route::post('store', [UserController::class, 'store'])->name('user.store');
        Route::get('edit/{id}', [UserController::class, 'edit'])->where(['id' => '[0-9]+'])->name('user.edit');
        Route::post('update/{id}', [UserController::class, 'update'])->where(['id' => '[0-9]+'])->name('user.update');
        Route::get('destroy/{id}', [UserController::class, 'destroy'])->where(['id' => '[0-9]+'])->name('user.destroy');
    });

    // === Role ===
    Route::group(['prefix' => 'role'], function () {
        Route::get('index', [RoleController::class, 'index'])->name('role.index');
        Route::get('create', [RoleController::class, 'create'])->name('role.create');
        Route::post('store', [RoleController::class, 'store'])->name('role.store');
        Route::get('edit/{id}', [RoleController::class, 'edit'])->where(['id' => '[0-9]+'])->name('role.edit');
        Route::post('update/{id}', [RoleController::class, 'update'])->where(['id' => '[0-9]+'])->name('role.update');
        Route::get('destroy/{id}', [RoleController::class, 'destroy'])->where(['id' => '[0-9]+'])->name('role.destroy');
    });

    // === PERMISSION ===
    Route::group(['prefix' => 'permission'], function () {
        Route::get('index', [PermissionController::class, 'index'])->name('permission.index');
        Route::get('create', [PermissionController::class, 'create'])->name('permission.create');
        Route::post('store', [PermissionController::class, 'store'])->name('permission.store');
        Route::get('edit/{id}', [PermissionController::class, 'edit'])->where(['id' => '[0-9]+'])->name('permission.edit');
        Route::post('update/{id}', [PermissionController::class, 'update'])->where(['id' => '[0-9]+'])->name('permission.update');
        Route::get('destroy/{id}', [PermissionController::class, 'destroy'])->where(['id' => '[0-9]+'])->name('permission.destroy');
    });

    // === SYSTEM ===
    Route::group(['prefix' => 'system'], function () {
        Route::get('index', [SystemController::class, 'index'])->name('system.index');
        Route::post('store', [SystemController::class, 'store'])->name('system.store');
    });

    // === Language ===
    Route::group(['prefix' => 'language'], function () {
        Route::get('index', [LanguageController::class, 'index'])->name('language.index');
        Route::get('create', [LanguageController::class, 'create'])->name('language.create');
        Route::post('store', [LanguageController::class, 'store'])->name('language.store');
        Route::get('edit/{id}', [LanguageController::class, 'edit'])->where(['id' => '[0-9]+'])->name('language.edit');
        Route::post('update/{id}', [LanguageController::class, 'update'])->where(['id' => '[0-9]+'])->name('language.update');
        Route::get('destroy/{id}', [LanguageController::class, 'destroy'])->where(['id' => '[0-9]+'])->name('language.destroy');
    });

    // === SLIDE ===
    Route::group(['prefix' => 'slide'], function () {
        Route::get('index', [SlideController::class, 'index'])->name('slide.index');
        Route::get('create', [SlideController::class, 'create'])->name('slide.create');
        Route::post('store', [SlideController::class, 'store'])->name('slide.store');
        Route::get('edit/{id}', [SlideController::class, 'edit'])->where(['id' => '[0-9]+'])->name('slide.edit');
        Route::post('update/{id}', [SlideController::class, 'update'])->where(['id' => '[0-9]+'])->name('slide.update');
        Route::get('destroy/{id}', [SlideController::class, 'destroy'])->where(['id' => '[0-9]+'])->name('slide.destroy');
    });

    // === MENU ===
    Route::group(['prefix' => 'menu'], function () {
        Route::get('index', [MenuController::class, 'index'])->name('menu.index');
    });

    // === WIDGET ===
    // Route::group(['prefix' => 'widget'], function () {
    //     Route::get('index', [WidgetController::class, 'index'])->name('widget.index');

    //     Route::post('ajax/form', [WidgetController::class, 'getForm'])->name('admin.ajax.form');

    //     Route::post('ajax/create', [WidgetController::class, 'create'])->name('admin.ajax.create');
    //     Route::post('ajax/update', [WidgetController::class, 'update'])->name('admin.ajax.update');
    //     Route::post('ajax/delete', [WidgetController::class, 'delete'])->name('admin.ajax.delete');

    //     Route::post('ajax/sort', [WidgetController::class, 'sort'])->name('admin.ajax.sort');

    //     Route::post('ajax/publish', [WidgetController::class, 'publish'])->name('admin.ajax.publish');
    // });

    // === POST CATEGORY===
    Route::group(['prefix' => 'postcategory'], function () {
        Route::get('index', [PostCategoryController::class, 'index'])->name('postcategory.index');
        Route::get('create', [PostCategoryController::class, 'create'])->name('postcategory.create');
        Route::post('store', [PostCategoryController::class, 'store'])->name('postcategory.store');
        Route::get('edit/{id}', [PostCategoryController::class, 'edit'])->where(['id' => '[0-9]+'])->name('postcategory.edit');
        Route::post('update/{id}', [PostCategoryController::class, 'update'])->where(['id' => '[0-9]+'])->name('postcategory.update');
        Route::get('destroy/{id}', [PostCategoryController::class, 'destroy'])->where(['id' => '[0-9]+'])->name('postcategory.destroy');
    });

    // === POST ===
    Route::group(['prefix' => 'post'], function () {
        Route::get('index', [PostController::class, 'index'])->name('post.index');
        Route::get('create', [PostController::class, 'create'])->name('post.create');
        Route::post('store', [PostController::class, 'store'])->name('post.store');
        Route::get('edit/{id}', [PostController::class, 'edit'])->where(['id' => '[0-9]+'])->name('post.edit');
        Route::post('update/{id}', [PostController::class, 'update'])->where(['id' => '[0-9]+'])->name('post.update');
        Route::get('destroy/{id}', [PostController::class, 'destroy'])->where(['id' => '[0-9]+'])->name('post.destroy');

        Route::post('export', [PostController::class, 'export'])->name('post.export');
        Route::post('import', [PostController::class, 'import'])->name('post.import');
    });

    // === PRODUCT CATEGORY===
    Route::group(['prefix' => 'productcategory'], function () {
        Route::get('index', [ProductCategoryController::class, 'index'])->name('productcategory.index');
        Route::get('create', [ProductCategoryController::class, 'create'])->name('productcategory.create');
        Route::post('store', [ProductCategoryController::class, 'store'])->name('productcategory.store');
        Route::get('edit/{id}', [ProductCategoryController::class, 'edit'])->where(['id' => '[0-9]+'])->name('productcategory.edit');
        Route::post('update/{id}', [ProductCategoryController::class, 'update'])->where(['id' => '[0-9]+'])->name('productcategory.update');
        Route::get('destroy/{id}', [ProductCategoryController::class, 'destroy'])->where(['id' => '[0-9]+'])->name('productcategory.destroy');
    });

    // === PRODUCT ===
    Route::group(['prefix' => 'product'], function () {
        Route::get('index', [ProductController::class, 'index'])->name('product.index');
        Route::get('create', [ProductController::class, 'create'])->name('product.create');
        Route::post('store', [ProductController::class, 'store'])->name('product.store');
        Route::get('edit/{id}', [ProductController::class, 'edit'])->where(['id' => '[0-9]+'])->name('product.edit');
        Route::post('update/{id}', [ProductController::class, 'update'])->where(['id' => '[0-9]+'])->name('product.update');
        Route::get('destroy/{id}', [ProductController::class, 'destroy'])->where(['id' => '[0-9]+'])->name('product.destroy');

        Route::get('trash', [ProductController::class, 'trash'])->name('product.trash');
        Route::get('restore/{id}', [ProductController::class, 'restore'])->where(['id' => '[0-9]+'])->name('product.restore');
        
        Route::delete('delete/{id}', [ProductController::class, 'delete'])->where(['id' => '[0-9]+'])->name('product.delete');
    });

    // === ATTRIBUTE CATEGORY ===
    Route::group(['prefix' => 'attributecategory'], function () {
        Route::get('index', [AttributeCategoryController::class, 'index'])->name('attributecategory.index');
        Route::get('create', [AttributeCategoryController::class, 'create'])->name('attributecategory.create');
        Route::post('store', [AttributeCategoryController::class, 'store'])->name('attributecategory.store');
        Route::get('edit/{id}', [AttributeCategoryController::class, 'edit'])->where(['id' => '[0-9]+'])->name('attributecategory.edit');
        Route::post('update/{id}', [AttributeCategoryController::class, 'update'])->where(['id' => '[0-9]+'])->name('attributecategory.update');
        Route::get('destroy/{id}', [AttributeCategoryController::class, 'destroy'])->where(['id' => '[0-9]+'])->name('attributecategory.destroy');
    });

    // === ATTRIBUTE ===
    Route::group(['prefix' => 'attribute'], function () {
        Route::get('index', [AttributeController::class, 'index'])->name('attribute.index');
        Route::get('create', [AttributeController::class, 'create'])->name('attribute.create');
        Route::post('store', [AttributeController::class, 'store'])->name('attribute.store');
        Route::get('edit/{id}', [AttributeController::class, 'edit'])->where(['id' => '[0-9]+'])->name('attribute.edit');
        Route::post('update/{id}', [AttributeController::class, 'update'])->where(['id' => '[0-9]+'])->name('attribute.update');
        Route::get('destroy/{id}', [AttributeController::class, 'destroy'])->where(['id' => '[0-9]+'])->name('attribute.destroy');
    });

    // === Coupon ===
    Route::group(['prefix' => 'coupon'], function () {
        Route::get('index', [CouponController::class, 'index'])->name('coupon.index');
        Route::get('create', [CouponController::class, 'create'])->name('coupon.create');
        Route::post('store', [CouponController::class, 'store'])->name('coupon.store');
        Route::get('edit/{id}', [CouponController::class, 'edit'])->where(['id' => '[0-9]+'])->name('coupon.edit');
        Route::post('update/{id}', [CouponController::class, 'update'])->where(['id' => '[0-9]+'])->name('coupon.update');
        Route::get('destroy/{id}', [CouponController::class, 'destroy'])->where(['id' => '[0-9]+'])->name('coupon.destroy');
    });

    // === ORDER ===
    Route::group(['prefix' => 'order'], function () {
        Route::get('index', [OrderController::class, 'index'])->name('order.index');
        Route::get('create', [OrderController::class, 'create'])->name('order.create');
        Route::post('store', [OrderController::class, 'store'])->name('order.store');
        Route::get('edit/{id}', [OrderController::class, 'edit'])->where(['id' => '[0-9]+'])->name('order.edit');
        Route::post('update/{id}', [OrderController::class, 'update'])->where(['id' => '[0-9]+'])->name('order.update');
        Route::get('destroy/{id}', [OrderController::class, 'destroy'])->where(['id' => '[0-9]+'])->name('order.destroy');

        Route::get('print/{id}', [OrderController::class, 'print'])->where(['id' => '[0-9]+'])->name('order.print');
    });

    // === CUSTOMER ===
    Route::group(['prefix' => 'customer'], function () {
        Route::get('index', [CustomerController::class, 'index'])->name('customer.index');
        Route::get('create', [CustomerController::class, 'create'])->name('customer.create');
        Route::post('store', [CustomerController::class, 'store'])->name('customer.store');
        Route::get('edit/{id}', [CustomerController::class, 'edit'])->where(['id' => '[0-9]+'])->name('customer.edit');
        Route::post('update/{id}', [CustomerController::class, 'update'])->where(['id' => '[0-9]+'])->name('customer.update');
        Route::get('destroy/{id}', [CustomerController::class, 'destroy'])->where(['id' => '[0-9]+'])->name('customer.destroy');
    });

    // === CONTACT ===
    Route::group(['prefix' => 'contact'], function () {
        Route::get('index', [ContactController::class, 'index'])->name('contact.index');
        Route::get('create', [ContactController::class, 'create'])->name('contact.create');
        Route::post('store', [ContactController::class, 'store'])->name('contact.store');
        Route::get('edit/{id}', [ContactController::class, 'edit'])->where(['id' => '[0-9]+'])->name('contact.edit');
        Route::post('update/{id}', [ContactController::class, 'update'])->where(['id' => '[0-9]+'])->name('contact.update');
        Route::get('destroy/{id}', [ContactController::class, 'destroy'])->where(['id' => '[0-9]+'])->name('contact.destroy');
    });

    // === REVIEW ===
    Route::group(['prefix' => 'review'], function () {
        Route::get('index', [ReviewController::class, 'index'])->name('review.index');
        Route::get('create', [ReviewController::class, 'create'])->name('review.create');
        Route::post('store', [ReviewController::class, 'store'])->name('review.store');
        Route::get('edit/{id}', [ReviewController::class, 'edit'])->where(['id' => '[0-9]+'])->name('review.edit');
        Route::post('update/{id}', [ReviewController::class, 'update'])->where(['id' => '[0-9]+'])->name('review.update');
        Route::get('destroy/{id}', [ReviewController::class, 'destroy'])->where(['id' => '[0-9]+'])->name('review.destroy');
    });
    Route::post('ajax/review/options', [ReviewController::class, 'options'])->name('ajax.review.options');

    // === AJAX ===
    Route::get('ajax/attribute/getAttribute', [AjaxAttributeController::class, 'getAttribute'])->name('ajax.attribute.getAttribute');
    Route::get('ajax/attribute/loadAttribute', [AjaxAttributeController::class, 'loadAttribute'])->name('ajax.attribute.loadAttribute');

    Route::post('ajax/dashboard/changStatus', [AjaxDashboardController::class, 'changStatus'])->name('ajax.dashboard.changStatus');
    Route::post('ajax/dashboard/changeStatusAll', [AjaxDashboardController::class, 'changeStatusAll'])->name('ajax.dashboard.changeStatusAll');

    Route::post('ajax/dashboard/deleteAll', [AjaxDashboardController::class, 'deleteAll'])->name('ajax.dashboard.deleteAll');
    Route::post('ajax/dashboard/restoreAll', [AjaxDashboardController::class, 'restoreAll'])->name('ajax.dashboard.restoreAll');
    Route::post('ajax/dashboard/trashForceDeleteAll', [AjaxDashboardController::class, 'trashForceDeleteAll'])->name('ajax.dashboard.trashForceDeleteAll');

    Route::post('ajax/slide/orderSlideIndex', [AjaxSlideController::class, 'orderSlideIndex'])->name('ajax.slide.orderSlideIndex');

    Route::post('ajax/menu/createMenuGroup', [AjaxMenuController::class, 'createMenuGroup'])->name('ajax.menu.createMenuGroup');
    Route::post('ajax/menu/editMenuGroup', [AjaxMenuController::class, 'editMenuGroup'])->name('ajax.menu.editMenuGroup');
    Route::post('ajax/menu/updateMenuGroup', [AjaxMenuController::class, 'updateMenuGroup'])->name('ajax.menu.updateMenuGroup');
    Route::post('ajax/menu/delMenuGroup', [AjaxMenuController::class, 'delMenuGroup'])->name('ajax.menu.delMenuGroup');
    Route::post('ajax/menu/activeMenuGroup', [AjaxMenuController::class, 'activeMenuGroup'])->name('ajax.menu.activeMenuGroup');

    Route::post('ajax/menu/openMenuModel', [AjaxMenuController::class, 'openMenuModel'])->name('ajax.menu.openMenuModel');
    Route::get('ajax/menu/getMenuModel', [AjaxMenuController::class, 'getMenuModel'])->name('ajax.menu.getMenuModel');

    Route::post('ajax/menu/editItemMenu', [AjaxMenuController::class, 'editItemMenu'])->name('ajax.menu.editItemMenu');

    Route::post('ajax/menu/saveMenu', [AjaxMenuController::class, 'saveMenu'])->name('ajax.menu.saveMenu');

    // cập nhật trạng thái đơn hàng backend
    Route::post('ajax/order/changeStatusOrder', [AjaxOrderController::class, 'changeStatusOrder'])->name('ajax.order.changeStatusOrder');
});


// === AJAX CHUNG ===
Route::get('ajax/location/getLocation', [LocationController::class, 'getLocation'])->name('ajax.location.getLocation');

