<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('StripeTest');
});

Route::post("create-checkout-session", [\App\Http\Controllers\StripeTestController::class, 'pay']);

