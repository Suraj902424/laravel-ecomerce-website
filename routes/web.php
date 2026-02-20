<?php

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Controllers Import
use App\Http\Controllers\admin\{
    AdminController, AdminReviewController, BrandController, CategoryController,
    OrderController, ProductController, ShippingController, SubCategoryController, 
    BlogController, SettingController
};
use App\Http\Controllers\front\{
    AuthController, CartController, CheckoutController, HomeController,
    ProfileController, ReviewController, ShopController, WhishlistController
};
use App\Http\Controllers\{
    ContactController, AIRecommendationController
};

/*
|--------------------------------------------------------------------------
| Public Utilities
|--------------------------------------------------------------------------
*/
Route::get('/getSlug', function (Request $request) {
    return response()->json([
        'status' => 200,
        'slug' => $request->title ? Str::slug($request->title) : ''
    ], 200);
})->name('getSlug');

/*
|--------------------------------------------------------------------------
| Frontend Routes
|--------------------------------------------------------------------------
*/
Route::name('front.')->group(function () {
    Route::get('/', [HomeController::class, 'home'])->name('home');
    Route::get('/about', [HomeController::class, 'about'])->name('about');
    Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
    Route::get('/blog/{slug}', [HomeController::class, 'blogDetail'])->name('blogDetail');
    Route::get('/shop', [ShopController::class, 'shop'])->name('shop');
    Route::get('/shop/{slug}', [ShopController::class, 'product'])->name('product');
    
    Route::get('/cart', [CartController::class, 'cart'])->name('cart');
    Route::post('/add-to-cart', [CartController::class, 'addToCart'])->name('addToCart');
    Route::post('/update-cart', [CartController::class, 'updateCart'])->name('updateCart');
    Route::post('/delete-cart', [CartController::class, 'deleteItem'])->name('deleteCartItem');
    
    Route::post('/review/store', [ReviewController::class, 'store'])->name('reviewStore');
    Route::get('/review/edit', [ReviewController::class, 'edit'])->name('reviewEdit');
    Route::put('/review/update', [ReviewController::class, 'update'])->name('reviewUpdate');
    Route::post('/contact-submit', [ContactController::class, 'store'])->name('contact.submit');
    
    Route::middleware('guest')->group(function () {
        Route::get('register', [AuthController::class, 'userRegister'])->name('userRegister');
        Route::post('send-otp', [AuthController::class, 'sendOtp'])->name('sendOtp');
        Route::post('verify-otp', [AuthController::class, 'verifyOtp'])->name('verifyOtp');
        Route::get('login', [AuthController::class, 'userLogin'])->name('userLogin');
        Route::post('authentication', [AuthController::class, 'userAuthentication'])->name('userAuthentication');
        Route::post('/restore/{id}', [AuthController::class, 'restoreAccount'])->name('restore');
    });

    Route::middleware('auth')->group(function () {
        Route::get('profile', [ProfileController::class, 'userProfile'])->name('userProfile');
        Route::put('update-profile/{id}', [ProfileController::class, 'updateProfile'])->name('updateProfile');
        Route::get('orders-list', [ProfileController::class, 'orderList'])->name('orderList');
        Route::get('pending-orders', [ProfileController::class, 'orderPendingList'])->name('orderPendingList');
        Route::get('delivered-orders', [ProfileController::class, 'orderDeliveredList'])->name('orderDeliveredList');
        Route::get('/order-detail/{id}', [ProfileController::class, 'orderDetail'])->name('orderDetail');

        
        
        Route::get('logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/change-password', [AuthController::class, 'changePassword'])->name('changePassword');
        Route::post('/change-password', [AuthController::class, 'changePasswordProcess'])->name('changePasswordProcess');
        Route::get('/delete-account', [AuthController::class, 'deleteAcc'])->name('deleteAcc');
        Route::delete('/delete-account-process', [AuthController::class, 'deleteAccProcess'])->name('deleteAccProcess');
       Route::get('wishlist', [WhishlistController::class, 'viewWishlist'])->name('viewWishlist');
Route::post('add-to-wishlist', [WhishlistController::class, 'addToWishlist'])->name('addToWishlist');
// Route::post('remove-wishlist', [WhishlistController::class, 'removeWishlist'])->name('removeWishlist');
Route::post('remove-wishlist', [WhishlistController::class, 'removeWishlist'])
     ->name('reomveWhishlistPro'); 

        
        Route::get('checkout', [CheckoutController::class, 'viewCheckout'])->name('viewCheckout');
        Route::post('checkout', [CheckoutController::class, 'checkoutProcess'])->name('checkoutProcess');
        Route::post('order-summary', [CheckoutController::class, 'getOrderSummery'])->name('getOrderSummery');
        
    });
});

/*
|--------------------------------------------------------------------------
| Admin Routes - ALL ROUTES FIXED
|--------------------------------------------------------------------------
*/

// Admin Guest Routes
Route::prefix('admin')->middleware('admin.guest')->group(function () {
    Route::get('login', [AdminController::class, 'login'])->name('admin.login');
    Route::post('authentication', [AdminController::class, 'authentication'])->name('admin.authentication');
});

// Admin Auth Routes
Route::prefix('admin')->middleware('admin.auth')->group(function () {
    Route::get('dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('logout', [AdminController::class, 'logout'])->name('admin.logout');
    Route::get('register', [AdminController::class, 'register'])->name('admin.register');
    Route::post('registerProcess', [AdminController::class, 'processRegister'])->name('admin.processRegister');
    
    // Category Routes ✅
    Route::get('category', [CategoryController::class, 'index'])->name('category.index');
    Route::get('category/create', [CategoryController::class, 'create'])->name('category.create');
    Route::post('category', [CategoryController::class, 'store'])->name('category.store');
    Route::get('category/{category}/edit', [CategoryController::class, 'edit'])->name('category.edit');
    Route::put('category/{category}', [CategoryController::class, 'update'])->name('category.update');
    Route::delete('category/{category}', [CategoryController::class, 'destroy'])->name('category.destroy');
    Route::get('category/active', [CategoryController::class, 'active'])->name('category.active');
    Route::get('category/block', [CategoryController::class, 'block'])->name('category.block');
    
    // Review Routes ✅
    Route::get('review', [AdminReviewController::class, 'index'])->name('review.index');
    Route::get('review/create', [AdminReviewController::class, 'create'])->name('review.create');
    Route::post('review', [AdminReviewController::class, 'store'])->name('review.store');
    Route::get('review/{review}/edit', [AdminReviewController::class, 'edit'])->name('review.edit');
    Route::put('review/{review}', [AdminReviewController::class, 'update'])->name('review.update');
    Route::delete('review/{review}', [AdminReviewController::class, 'destroy'])->name('review.destroy');
    
    // Brands Routes ✅
    Route::get('brands', [BrandController::class, 'index'])->name('brands.index');
    Route::get('brands/create', [BrandController::class, 'create'])->name('brands.create');
    Route::post('brands', [BrandController::class, 'store'])->name('brands.store');
    Route::get('brands/{brand}/edit', [BrandController::class, 'edit'])->name('brands.edit');
    Route::put('brands/{brand}', [BrandController::class, 'update'])->name('brands.update');
    Route::delete('brands/{brand}', [BrandController::class, 'destroy'])->name('brands.destroy');
    Route::get('brands/active', [BrandController::class, 'active'])->name('brands.active');
    Route::get('brands/block', [BrandController::class, 'block'])->name('brands.block');
    
    // Product Routes ✅
    Route::get('product', [ProductController::class, 'index'])->name('product.index');
    Route::get('product/create', [ProductController::class, 'create'])->name('product.create');
    Route::post('product', [ProductController::class, 'store'])->name('product.store');
    Route::get('product/{product}/edit', [ProductController::class, 'edit'])->name('product.edit');
    Route::put('product/{product}', [ProductController::class, 'update'])->name('product.update');
    Route::delete('product/{product}', [ProductController::class, 'destroy'])->name('product.destroy');
    Route::get('product/publish', [ProductController::class, 'publish'])->name('product.publish');
    Route::get('product/draft', [ProductController::class, 'draft'])->name('product.draft');
    
    // Shipping Routes ✅
    Route::get('shipping', [ShippingController::class, 'index'])->name('shipping.index');
    Route::get('shipping/create', [ShippingController::class, 'create'])->name('shipping.create');
    Route::post('shipping', [ShippingController::class, 'store'])->name('shipping.store');
    Route::get('shipping/{shipping}/edit', [ShippingController::class, 'edit'])->name('shipping.edit');
    Route::put('shipping/{shipping}', [ShippingController::class, 'update'])->name('shipping.update');
    Route::delete('shipping/{shipping}', [ShippingController::class, 'destroy'])->name('shipping.destroy');
    
    // Sub-Category Routes ✅
    Route::get('sub-category', [SubCategoryController::class, 'index'])->name('sub-category.index');
    Route::get('sub-category/create', [SubCategoryController::class, 'create'])->name('sub-category.create');
    Route::post('sub-category', [SubCategoryController::class, 'store'])->name('sub-category.store');
    Route::get('sub-category/{sub_category}/edit', [SubCategoryController::class, 'edit'])->name('sub-category.edit');
    Route::put('sub-category/{sub_category}', [SubCategoryController::class, 'update'])->name('sub-category.update');
    Route::delete('sub-category/{sub_category}', [SubCategoryController::class, 'destroy'])->name('sub-category.destroy');
    
    // **ORDERS ROUTES - ALL FIXED** ✅
    Route::get('orders', [OrderController::class, 'index'])->name('order.index');
    Route::get('orders/{order}', [OrderController::class, 'show'])->name('order.show');
    Route::delete('orders/{id}', [OrderController::class, 'destroy'])->name('admin.orders.delete');
    Route::get('orders/download-pdf/{id?}', [OrderController::class, 'downloadPDF'])->name('admin.orders.downloadPDF');
    // **NEW ROUTE: Status Update**
Route::post('orders/{id}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
Route::delete('orders/{id}', [OrderController::class, 'destroy'])->name('admin.orders.delete');
Route::get('orders/download-pdf/{id?}', [OrderController::class, 'downloadPDF'])->name('admin.orders.downloadPDF');
    
    // Users Routes ✅
    Route::get('users', [AdminController::class, 'index'])->name('user.list');
    Route::get('users/edit/{user}', [AdminController::class, 'edit'])->name('user.edit');
    Route::put('users/{user}', [AdminController::class, 'update'])->name('user.update');
    
    // Blogs Routes ✅
    Route::get('blogs', [BlogController::class, 'index'])->name('blogs.index');
    Route::get('blogs/create', [BlogController::class, 'create'])->name('blogs.create');
    Route::post('blogs', [BlogController::class, 'store'])->name('blogs.store');
    Route::get('blogs/{blog}/edit', [BlogController::class, 'edit'])->name('blogs.edit');
    Route::put('blogs/{blog}', [BlogController::class, 'update'])->name('blogs.update');
    Route::delete('blogs/{blog}', [BlogController::class, 'destroy'])->name('blogs.destroy');
    
    // Messages Routes ✅
    Route::get('messages', [ContactController::class, 'index'])->name('admin.messages');
    Route::delete('messages/{id}', [ContactController::class, 'destroy'])->name('admin.messages.delete');
    
    // Settings Routes ✅
    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('settings/update', [SettingController::class, 'update'])->name('settings.update');
    
    // Admin Profile Routes
    Route::get('change-password', [AdminController::class, 'changePass'])->name('admin.changePass');
    Route::post('change-password-process', [AdminController::class, 'changePassProcess'])->name('admin.changePassProcess');
});
