<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;

// الصفحة الرئيسية للمتجر
Route::get('/', [ProductController::class, 'home'])->name('home');

// إدارة المنتجات
Route::resource('products', ProductController::class);

// إدارة التصنيفات
Route::resource('categories', CategoryController::class);