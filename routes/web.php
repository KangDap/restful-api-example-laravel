<?php

use App\Http\Controllers\Customer;
use Illuminate\Support\Facades\Route;

// Route::apiResource('customers', Customer::class);
ROute::get('/', function(){
    return view('welcome');
});
