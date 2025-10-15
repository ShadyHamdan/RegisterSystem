<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\ProductController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/


Route::get('/stores/{stores}/products', [StoreController::class, 'filterproducts']);
Route::get('products', [ProductController::class, 'index']);
Route::get('/', function () {
    return view('welcome');  // عرض صفحة البداية (يمكنك تخصيص هذه الصفحة)
});
