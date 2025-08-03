<?php

use App\Http\Controllers\backend\BBrandController;
use App\Http\Controllers\backend\BCateogryController;
use App\Http\Controllers\backend\BDashboardController;
use App\Http\Controllers\backend\BProductController;
use App\Http\Controllers\frontend\aboutController;
use App\Http\Controllers\frontend\cartController;
use App\Http\Controllers\frontend\checkoutController;
use App\Http\Controllers\frontend\contactController;
use App\Http\Controllers\frontend\homeController;
use App\Http\Controllers\frontend\invoiceController;
use App\Http\Controllers\frontend\loginController;
use App\Http\Controllers\frontend\myOrderController;
use App\Http\Controllers\frontend\myProfileController;
use App\Http\Controllers\frontend\registerController;
use App\Http\Controllers\frontend\shopController;
use App\Http\Controllers\frontend\trackOrderController;
use App\Http\Controllers\frontend\whishlistController;
use Illuminate\Support\Facades\Route;

//frontend routes


Route::controller(homeController::class)->group(function () {
    Route::get('/', 'index');
});
Route::controller(loginController::class)->group(function () {
    Route::get('/login', 'login');
});
Route::controller(registerController::class)->group(function () {
    Route::get('/register', 'register');
});
Route::controller(shopController::class)->group(function () {
    Route::get('/shop', 'shop');
});
Route::controller(contactController::class)->group(function () {
    Route::get('/contact', 'contact');
});
Route::controller(contactController::class)->group(function () {
    Route::get('/contact', 'contact');
});
Route::controller(aboutController::class)->group(function () {
    Route::get('/about', 'about');
});
Route::controller(CartController::class)->group(function () {
    Route::get('/cart', 'cart');
    Route::post('/cart', 'addToCart');
    Route::post('/cart/update', 'updateCart')->name('cart.update');
    Route::post('/cart/remove', 'removeCart')->name('cart.remove');
});
Route::controller(checkoutController::class)->group(function () {
    Route::get('/checkout', 'checkout');
});
Route::controller(whishlistController::class)->group(function () {
    Route::get('/whishlist', 'whishlist');
});
Route::controller(myOrderController::class)->group(function () {
    Route::get('/myorder', 'myorder');
});
Route::controller(myProfileController::class)->group(function () {
    Route::get('/myProfile', 'myProfile');
});

Route::controller(invoiceController::class)->group(function () {
    Route::get('/invoice', 'invoice');
});

Route::controller(trackOrderController::class)->group(function () {
    Route::get('/track-order', 'index');
});

