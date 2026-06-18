<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\HomeController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\OrderController as ApiOrderController;


Route::get('/home', [HomeController::class, 'home']);
Route::get(
    '/package-details/{id}',
    [HomeController::class, 'packageDetails']
);
Route::post(
    '/check-delivery-zone',
    [HomeController::class, 'checkDeliveryZone']
);

Route::post(
    '/add-cart',
    [CartController::class, 'addCart']
);

Route::get(
    '/cart',
    [CartController::class, 'cartList']
);

Route::post(
    '/cart/update-qty',
    [CartController::class, 'updateQty']
);

Route::post(
    '/cart/delete',
    [CartController::class, 'deleteCart']
);


Route::post(
    '/register',
    [AuthController::class, 'register']
);

Route::post(
    '/login',
    [AuthController::class, 'login']
);

Route::post(
    '/place-order',
    [ApiOrderController::class, 'placeOrder']
);

Route::post(
    '/check-delivery-zone',
    [OrderController::class, 'checkDeliveryZone']
);
Route::post(
    '/profile',
    [AuthController::class, 'profile']
);

Route::post(
    '/update-profile',
    [AuthController::class, 'updateProfile']
);

Route::post(
    '/my-orders',
    [OrderController::class, 'myOrders']);

Route::post('/place-order',
    [OrderController::class,'placeOrder']);


Route::get('/test', function () {
    return response()->json([
        'status' => true,
        'message' => 'API Working'
    ]);
});
