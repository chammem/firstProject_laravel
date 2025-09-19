<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\categoryController; 
use App\Http\Controllers\ProductController; 

Route::get('/welcome', function () {
    echo "welcome";
});

Route::get('/home', [CategoryController::class, 'home']);

Route::get('/AddProduct/{id}', [ProductController::class, 'add'])->name("ajoutProduit");

