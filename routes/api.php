<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\RegisterController;
use App\Http\Controllers\Api\LoginController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\Admin\MangeProducts;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/




Route::post('register', [RegisterController::class, 'register']);
Route::post('login', [LoginController::class, 'login']);

Route::post('send', [RegisterController::class, 'send']);
Route::post('/reset-password', [RegisterController::class, 'resetPassword']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [LoginController::class, 'logout']);

    Route::post('ProfielUpdate', [ProfileController::class, 'ProfielUpdate']);
    Route::delete('/profile/picture', [ProfileController::class, 'deleteProfilePicture']);
    Route::post('changepassword', [ProfileController::class, 'changepassword']);
    Route::get('user/info', [ProfileController::class, 'getUserInfo']);

    Route::post('/cart/add', [CartController::class, 'addToCart']);
    Route::get('/user/orders', [CartController::class, 'getUserOrders']);
    Route::put('/cart/update', [CartController::class, 'updateCart']);
    Route::delete('/cart/product/remove', [CartController::class, 'removeProduct']);

    Route::get('/stores/search', [StoreController::class, 'SerachStores']);
    Route::get('/products/search', [StoreController::class, 'searchProducts']);
    Route::get('/stores/{stores}/products', [StoreController::class, 'filterproducts']);
    Route::get('products', [ProductController::class, 'index']);
    Route::get('products/{id}', [ProductController::class, 'showProduct']);
    Route::get('/top-selling-products', [ProductController::class, 'getToporderProducts']);

    Route::get('myorder', [CartController::class, 'getMyOrders']);


   Route::get('/categories/{category}/stores', [CategoryController::class, 'getStores']);

   // Route::post('/favorites/{productId}', [FavoriteController::class, 'addToFavorite']);
    //Route::delete('/favorites/{productId}', [FavoriteController::class, 'removeFromFavorite']);
    Route::post('/product/toggle-favourite', [ProductController::class, 'toggleFavourite']);
    Route::get('/favorites', [FavoriteController::class, 'getFavorites']);


    Route::post('/checkout', [CheckoutController::class, 'checkout']);


});

Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/products', [MangeProducts::class,'index']);
    Route::post('/products', [MangeProducts::class,'store']);
    Route::put('/products/{id}', [MangeProducts::class, 'update']);
    Route::delete('/products/{id}', [MangeProducts::class, 'destroy']);

    Route::post('/Addstore', [MangeProducts::class, 'Addstore']);
    Route::put('/stores/{id}', [MangeProducts::class, 'updatestore']);
    Route::delete('/deletestore/{id}', [MangeProducts::class, 'destroystore']);

    Route::post('/recharge-balance', [MangeProducts::class, 'rechargeBalance']);





});








