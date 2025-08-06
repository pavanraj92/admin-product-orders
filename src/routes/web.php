<?php

use Illuminate\Support\Facades\Route;
use admin\product_orders\Controllers\OrderManagerController;


Route::name('admin.')->middleware(['web','admin.auth'])->group(function () {  
        Route::resource('orders', OrderManagerController::class);
        Route::post('orders/updateStatus', [OrderManagerController::class, 'updateStatus'])->name('orders.updateStatus');
});