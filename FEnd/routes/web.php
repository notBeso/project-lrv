<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogsController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('blogs', BlogsController::class);


// use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\ProductController;

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::resource('products', ProductController::class);
