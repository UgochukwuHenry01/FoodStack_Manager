<?php

use App\Http\Controllers\FoodController;
use App\Http\Controllers\PostpriceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BiteController;
use App\Http\Controllers\OrdersController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CheckoutController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    // Show the complex dashboard with carousel, features, quick actions
    return view('dashboard.home');
})->middleware(['auth'])->name('dashboard');

Route::get('/foodprice', [FoodController::class, 'index'])->middleware(['auth'])->name('foodprice');
Route::get('/deliciousbites', [FoodController::class, 'delicious'])->middleware(['auth'])->name('deliciousbites');
// Chef registration & dashboard
Route::get('/chef/register', [\App\Http\Controllers\ChefController::class, 'create'])->middleware(['auth', \App\Http\Middleware\EnsureNotChef::class])->name('chef.create');
Route::post('/chef/register', [\App\Http\Controllers\ChefController::class, 'store'])->middleware(['auth', \App\Http\Middleware\EnsureNotChef::class])->name('chef.store');
// Profile updates, file uploads
Route::get('/chef/profile', [\App\Http\Controllers\ChefProfileController::class, 'create'])->middleware(['auth'])->name('chef.profile.create');
Route::post('/chef/profile', [\App\Http\Controllers\ChefProfileController::class, 'store'])->middleware(['auth'])->name('chef.profile.store');
Route::post('/chef/certification', [\App\Http\Controllers\ChefProfileController::class, 'uploadCertification'])->middleware(['auth'])->name('chef.certification.upload');
Route::post('/chef/portfolio', [\App\Http\Controllers\ChefProfileController::class, 'uploadPortfolio'])->middleware(['auth'])->name('chef.portfolio.upload');
Route::get('/chef/dashboard', [\App\Http\Controllers\ChefController::class, 'dashboard'])->middleware(['auth', \App\Http\Middleware\ChefOrAdmin::class])->name('chef.dashboard');
Route::get('/chef/food/create', [\App\Http\Controllers\ChefController::class, 'createFood'])->middleware(['auth', \App\Http\Middleware\ChefOrAdmin::class])->name('chef.food.create');
Route::post('/chef/food', [\App\Http\Controllers\ChefController::class, 'storeFood'])->middleware(['auth', \App\Http\Middleware\ChefOrAdmin::class])->name('chef.food.store');
// Public chef profile
Route::get('/chefs/{chef}', [\App\Http\Controllers\ChefController::class, 'show'])->name('chefs.show');

// Admin chef approvals
Route::prefix('admin')->middleware(['auth', \App\Http\Middleware\EnsureAdmin::class])->group(function () {
    Route::get('/dashboard', function () {
        // Show the complex admin dashboard with stats, charts, and management features
        return view('admin.dashboard-home');
    })->name('admin.dashboard');

    Route::get('/chefs', [\App\Http\Controllers\Admin\ChefAdminController::class, 'index'])->name('admin.chefs.index');
    Route::get('/chefs/{chef}', [\App\Http\Controllers\Admin\ChefAdminController::class, 'show'])->name('admin.chefs.show');
    Route::post('/chefs/{chef}/approve', [\App\Http\Controllers\Admin\ChefAdminController::class, 'approve'])->name('admin.chefs.approve');
    Route::post('/chefs/{chef}/reject', [\App\Http\Controllers\Admin\ChefAdminController::class, 'reject'])->name('admin.chefs.reject');

    // Admin copies of common pages
    Route::get('/postprice', [\App\Http\Controllers\PostpriceController::class, 'index'])->name('admin.postprice.index');
    Route::get('/postprice/create', [\App\Http\Controllers\PostpriceController::class, 'create'])->name('admin.postprice.create');
    Route::post('/postprice', [\App\Http\Controllers\PostpriceController::class, 'store'])->name('admin.postprice.store');

    Route::get('/foodprice', [\App\Http\Controllers\FoodController::class, 'index'])->name('admin.foodprice.index');
    Route::get('/deliciousbites', [\App\Http\Controllers\FoodController::class, 'delicious'])->name('admin.deliciousbites');

    Route::get('/bites', [\App\Http\Controllers\BiteController::class, 'index'])->name('admin.bites.index');
    
    // Admin orders view
    Route::get('/orders', [\App\Http\Controllers\Admin\AdminOrdersController::class, 'index'])->name('admin.orders');

    // Admin users management
    Route::resource('/users', \App\Http\Controllers\Admin\AdminUsersController::class, ['as' => 'admin']);
    Route::get('/users/{user}/contact', [\App\Http\Controllers\Admin\AdminUsersController::class, 'contact'])->name('admin.users.contact');
    Route::post('/users/{user}/contact', [\App\Http\Controllers\Admin\AdminUsersController::class, 'sendContact'])->name('admin.users.sendContact');

    // Admin notifications
    Route::get('/notifications', [\App\Http\Controllers\Admin\AdminNotificationsController::class, 'index'])->name('admin.notifications');

    // Admin products
    Route::get('/products', [\App\Http\Controllers\Admin\AdminProductsController::class, 'index'])->name('admin.products');

    // Admin profile
    Route::get('/profile', [\App\Http\Controllers\Admin\AdminProfileController::class, 'index'])->name('admin.profile');

    // Admin settings
    Route::get('/settings', [\App\Http\Controllers\Admin\AdminSettingsController::class, 'index'])->name('admin.settings');

    // Admin supermarket management
    Route::get('/supermarkets', [\App\Http\Controllers\Admin\SupermarketAdminController::class, 'index'])->name('admin.supermarkets.index');
    Route::get('/supermarkets/{supermarket}', [\App\Http\Controllers\Admin\SupermarketAdminController::class, 'show'])->name('admin.supermarkets.show');
    Route::post('/supermarkets/{supermarket}/approve', [\App\Http\Controllers\Admin\SupermarketAdminController::class, 'approve'])->name('admin.supermarkets.approve');
    Route::post('/supermarkets/{supermarket}/reject', [\App\Http\Controllers\Admin\SupermarketAdminController::class, 'reject'])->name('admin.supermarkets.reject');
});

Route::get('/postprice', [PostpriceController::class, 'index'])->middleware(['auth'])->name('postprice.index');
Route::get('/postprice/create', [PostpriceController::class, 'create'])->middleware(['auth'])->name('postprice.create');
Route::post('/postprice', [PostpriceController::class, 'store'])->middleware(['auth'])->name('postprice.store');
Route::get('/postprice/{postprices}/edit', [PostpriceController::class, 'edit'])->middleware(['auth'])->name('postprice.edit');
Route::put('/postprice/{postprices}', [PostpriceController::class, 'update'])->middleware(['auth'])->name('postprice.update');
Route::delete('/postprice/{postprices}', [PostpriceController::class, 'destroy'])->middleware(['auth'])->name('postprice.destroy');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/bites', [BiteController::class, 'index'])->name('bites.index');
Route::get('/bites/chef/{chef}', [BiteController::class, 'chef'])->name('bites.chef');
Route::get('/bites/food/{food}', [BiteController::class, 'food'])->name('bites.food');

Route::get('/store', [ProductsController::class, 'showStore'])->name('store');
Route::get('/store/supermarket/{supermarket}', [ProductsController::class, 'showSupermarket'])->name('supermarket.products');
Route::get('/products/{product}', [ProductsController::class, 'show'])->name('products.show');

// Cart routes
Route::get('/cart', [App\Http\Controllers\CartController::class, 'index'])->name('cart.index');
Route::get('/cart', [App\Http\Controllers\CartController::class, 'index'])->name('cart.show');
Route::post('/cart', [App\Http\Controllers\CartController::class, 'add'])->name('cart.add');
Route::put('/cart/{cart}', [App\Http\Controllers\CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{cart}', [App\Http\Controllers\CartController::class, 'remove'])->name('cart.remove');
Route::delete('/cart', [App\Http\Controllers\CartController::class, 'clear'])->name('cart.clear');
Route::get('/cart/count', [App\Http\Controllers\CartController::class, 'count'])->name('cart.count');

Route::prefix('/user')->middleware(['auth'])->name('user.')->group(function () {

    // Supermarket owner can only manage products with an approved supermarket
    Route::middleware('verified.supermarket')->group(function () {
        Route::resource('/products', ProductsController::class, ['only' => ['index', 'create', 'store', 'edit', 'update', 'destroy']]);
    });

    Route::get('/index', [UserController::class, 'index'])->name('index');

    Route::get('/products-list', [UserController::class, 'products'])->name('products');
    Route::post('/products/pay', [CheckoutController::class, 'pay'])->name('products.pay');
    Route::get('/payment/callback', [CheckoutController::class, 'handle_Callback'])->name('payment.callback');
    Route::get('/orders', [OrdersController::class, 'index'])->name('orders');
    
    Route::get('/profile', [UserController::class, 'profile'])->name('profile.index');
});

// Supermarket routes
Route::middleware('auth')->group(function () {
    Route::get('/supermarket/register', [\App\Http\Controllers\SupermarketController::class, 'create'])->name('supermarket.create');
    Route::post('/supermarket', [\App\Http\Controllers\SupermarketController::class, 'store'])->name('supermarket.store');
    Route::get('/supermarket/dashboard', [\App\Http\Controllers\SupermarketController::class, 'dashboard'])->name('supermarket.dashboard');
});

// Public supermarket view (approved only, or owner can preview)
Route::get('/supermarket/{supermarket}', [\App\Http\Controllers\SupermarketController::class, 'show'])->name('supermarket.show');

require __DIR__.'/auth.php';
          