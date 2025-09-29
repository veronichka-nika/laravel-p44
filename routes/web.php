<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/products',[ProductController::class,'index'])->name('products.index');

Route::delete('/products/{product}',[ProductController::class,'destroy'])->name('products.destroy');

