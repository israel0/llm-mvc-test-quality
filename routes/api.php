<?php

use App\Http\Controllers\ApplyCouponController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->post(
    '/orders/{order}/apply-coupon',
     ApplyCouponController::class
);