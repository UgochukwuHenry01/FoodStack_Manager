<?php

use App\Http\Controllers\FoodController;
use App\Http\Controllers\PostpriceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\OrdersController;
use App\Http\Controllers\ProductsController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard.home');
})->middleware(['auth'])->name('dashboard');

Route::get('/foodprice', [FoodController::class, 'index'])->middleware(['auth'])->name('foodprice');

Route::prefix('admin')->middleware(['auth', \App\Http\Middleware\EnsureAdmin::class])->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard-home');
    })->name('admin.dashboard');

    Route::get('/postprice', [\App\Http\Controllers\PostpriceController::class, 'index'])->name('admin.postprice.index');
    Route::get('/postprice/create', [\App\Http\Controllers\PostpriceController::class, 'create'])->name('admin.postprice.create');
    Route::post('/postprice', [\App\Http\Controllers\PostpriceController::class, 'store'])->name('admin.postprice.store');
    Route::get('/foodprice', [\App\Http\Controllers\FoodController::class, 'index'])->name('admin.foodprice.index');
    Route::get('/orders', [\App\Http\Controllers\Admin\AdminOrdersController::class, 'index'])->name('admin.orders');
    Route::resource('/users', \App\Http\Controllers\Admin\AdminUsersController::class, ['as' => 'admin']);
    Route::get('/users/{user}/contact', [\App\Http\Controllers\Admin\AdminUsersController::class, 'contact'])->name('admin.users.contact');
    Route::post('/users/{user}/contact', [\App\Http\Controllers\Admin\AdminUsersController::class, 'sendContact'])->name('admin.users.sendContact');
    Route::get('/notifications', [\App\Http\Controllers\Admin\AdminNotificationsController::class, 'index'])->name('admin.notifications');
    Route::get('/products', [\App\Http\Controllers\Admin\AdminProductsController::class, 'index'])->name('admin.products');
    Route::get('/profile', [\App\Http\Controllers\Admin\AdminProfileController::class, 'index'])->name('admin.profile');
    Route::get('/settings', [\App\Http\Controllers\Admin\AdminSettingsController::class, 'index'])->name('admin.settings');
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

Route::get('/store', [ProductsController::class, 'showStore'])->name('store');
Route::get('/store/supermarket/{supermarket}', [ProductsController::class, 'showSupermarket'])->name('supermarket.products');
Route::get('/products/{product}', [ProductsController::class, 'show'])->name('products.show');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart', [CartController::class, 'add'])->name('cart.add');
Route::put('/cart/{cart}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{cart}', [CartController::class, 'remove'])->name('cart.remove');
Route::delete('/cart', [CartController::class, 'clear'])->name('cart.clear');
Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');
Route::get('/payment/callback', [CheckoutController::class, 'handle_Callback'])->name('payment.callback');

Route::prefix('/user')->middleware(['auth'])->name('user.')->group(function () {
    Route::middleware('verified.supermarket')->group(function () {
        Route::resource('/products', ProductsController::class, ['only' => ['index', 'create', 'store', 'edit', 'update', 'destroy']]);
    });

    Route::get('/index', [UserController::class, 'index'])->name('index');
    Route::get('/products-list', [UserController::class, 'products'])->name('products');
    Route::post('/products/pay', [CheckoutController::class, 'pay'])->name('products.pay');
    Route::get('/orders', [OrdersController::class, 'index'])->name('orders');
    Route::get('/orders/{order}', [OrdersController::class, 'show'])->name('orders.show');
    Route::get('/profile', [UserController::class, 'profile'])->name('profile.index');
});

Route::middleware('auth')->group(function () {
    Route::get('/supermarket/register', [\App\Http\Controllers\SupermarketController::class, 'create'])->name('supermarket.create');
    Route::post('/supermarket', [\App\Http\Controllers\SupermarketController::class, 'store'])->name('supermarket.store');
    Route::get('/supermarket/dashboard', [\App\Http\Controllers\SupermarketController::class, 'dashboard'])->name('supermarket.dashboard');
    Route::patch('/supermarket/orders/{order}/status', [\App\Http\Controllers\SupermarketController::class, 'updateOrderStatus'])->name('supermarket.orders.status');
});

Route::get('/supermarket/{supermarket}', [\App\Http\Controllers\SupermarketController::class, 'show'])->name('supermarket.show');

require __DIR__.'/auth.php';
        