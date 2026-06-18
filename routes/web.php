<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ItemOptionController;
use App\Http\Controllers\Admin\PackageController;
use App\Http\Controllers\Admin\PackageItemController;
use App\Http\Controllers\Admin\WeeklyMenuController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DeliveryZoneController;
use App\Http\Controllers\Admin\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


Route::prefix('admin')->group(function () {

    Route::get('/categories', [CategoryController::class,'index']);

    Route::get('/categories/create', [CategoryController::class,'create']);

    Route::post('/categories/store', [CategoryController::class,'store']);

    Route::get('/categories/edit/{id}', [CategoryController::class,'edit']);

    Route::post('/categories/update/{id}', [CategoryController::class,'update']);

    Route::get('/categories/delete/{id}', [CategoryController::class,'delete']);


    Route::get('/packages',
         [PackageController::class,'index']);

    Route::get('/packages/create',
        [PackageController::class,'create']);

    Route::post('/packages/store',
        [PackageController::class,'store']);

    Route::get('/packages/edit/{id}',
        [PackageController::class,'edit']);

    Route::post('/packages/update/{id}',
        [PackageController::class,'update']);

    Route::get('/packages/delete/{id}',
        [PackageController::class,'delete']);

    Route::get('/packages/edit/{id}',
        [PackageController::class,'edit']);

    Route::post('/packages/update/{id}',
        [PackageController::class,'update']);

    Route::get('/packages/delete/{id}',
        [PackageController::class,'delete']);

        Route::get('/package-items',
    [PackageItemController::class,'index']);

Route::get('/package-items/create',
    [PackageItemController::class,'create']);

Route::post('/package-items/store',
    [PackageItemController::class,'store']);

Route::get('/package-items/edit/{id}',
    [PackageItemController::class,'edit']);

Route::post('/package-items/update/{id}',
    [PackageItemController::class,'update']);

Route::get('/package-items/delete/{id}',
    [PackageItemController::class,'delete']);

    Route::get('/item-options',
    [ItemOptionController::class,'index']);

Route::get('/item-options/create',
    [ItemOptionController::class,'create']);

Route::post('/item-options/store',
    [ItemOptionController::class,'store']);

Route::get('/item-options/edit/{id}',
    [ItemOptionController::class,'edit']);

Route::post('/item-options/update/{id}',
    [ItemOptionController::class,'update']);

Route::get('/item-options/delete/{id}',
    [ItemOptionController::class,'delete']);


    Route::get('/weekly-menus',
    [WeeklyMenuController::class,'index']);

Route::get('/weekly-menus/create',
    [WeeklyMenuController::class,'create']);

Route::post('/weekly-menus/store',
    [WeeklyMenuController::class,'store']);

Route::get('/weekly-menus/edit/{id}',
    [WeeklyMenuController::class,'edit']);

Route::post('/weekly-menus/update/{id}',
    [WeeklyMenuController::class,'update']);

Route::get('/weekly-menus/delete/{id}',
    [WeeklyMenuController::class,'delete']);

Route::get('/weekly-menus/calendar',
    [WeeklyMenuController::class,'calendar']);





Route::get('/customers',
    [CustomerController::class,'index']);

Route::get('/customers/view/{id}',
    [CustomerController::class,'view']);

Route::get('/customers/orders/{id}',
    [CustomerController::class,'orders']);


Route::get('/delivery-zones',
    [DeliveryZoneController::class,'index']);

Route::get('/delivery-zones/create',
    [DeliveryZoneController::class,'create']);

Route::post('/delivery-zones/store',
    [DeliveryZoneController::class,'store']);

Route::get('/delivery-zones/edit/{id}',
    [DeliveryZoneController::class,'edit']);

Route::post('/delivery-zones/update/{id}',
    [DeliveryZoneController::class,'update']);

Route::get('/delivery-zones/delete/{id}',
    [DeliveryZoneController::class,'delete']);



});
Route::prefix('admin/orders')
    ->middleware('auth')
    ->group(function () {

    Route::get('/new',
        [OrderController::class,'newOrders'])
        ->name('orders.new');

    Route::get('/processing',
        [OrderController::class,'processingOrders'])
        ->name('orders.processing');

    Route::get('/out-for-delivery',
        [OrderController::class,'outForDelivery'])
        ->name('orders.out_for_delivery');

    Route::get('/delivered',
        [OrderController::class,'deliveredOrders'])
        ->name('orders.delivered');

    Route::get('/cancelled',
        [OrderController::class,'cancelledOrders'])
        ->name('orders.cancelled');

    Route::get('/report',
        [OrderController::class,'reports'])
        ->name('orders.report');

    Route::get('/tracking',
        [OrderController::class,'tracking'])
        ->name('orders.tracking');

    Route::get(
        '/refund-requests',
        [OrderController::class,'refundRequests']
    );

    Route::post(
        '/refund-approve',
        [OrderController::class,'approveRefund']
    );

    Route::post(
        '/refund-reject',
        [OrderController::class,'rejectRefund']
    );


    Route::get('/view/{id}',
        [OrderController::class,'viewOrder'])
        ->name('orders.view');

    Route::post('/change-status',
        [OrderController::class,'changeStatus'])
        ->name('orders.change_status');

});



});






require __DIR__.'/auth.php';
