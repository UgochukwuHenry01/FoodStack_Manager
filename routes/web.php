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



Route::prefix('/user')->middleware(['auth'])->group(function () {

    Route::resource('/products', ProductsController::class);

    Route::get('/index', [UserController::class, 'index'])->name('user.index');

    Route::get('/products-list', [UserController::class, 'products'])->name('user.products');
    Route::post('/products/pay', [CheckoutController::class, 'pay'])->name('products.pay');
    Route::get('/payment/callback', [CheckoutController::class, 'handle_Callback'])->name('payment.callback');
    Route::get('/orders', [OrdersController::class, 'index'])->name('user.orders');
    
    Route::get('/profile', [UserController::class, 'profile'])->name('profile.index');
});



require __DIR__.'/auth.php';
