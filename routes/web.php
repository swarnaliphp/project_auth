<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\AuthCheck;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/welcome',[AuthController::class,'welcome'])->name('welcome');

Route::middleware('ValidUser')->group(function(){
Route::get('/home',[ProductController::class,'index'])->name('home');
Route::get('/products/create',[ProductController::class,'addView'])->name('products.create');
Route::post('/create',[ProductController::class,'addProduct'])->name('products.store');
Route::get('/products/show/{id}',[ProductController::class,'showProduct'])->name('products.show');
Route::get('/products/edit/{id}',[ProductController::class,'editProduct'])->name('products.edit');
Route::put('/products/update/{id}',[ProductController::class,'updateProduct'])->name('products.update');
Route::get('/products/delete/{id}',[ProductController::class,'deleteProduct'])->name('products.delete');
});



Route::get('/login',[AuthController::class,'login'])->name('login');
Route::post('/login',[AuthController::class,'loginpost'])->name('login.post');
Route::get('/register',[AuthController::class,'register'])->name('register');
Route::post('/register',[AuthController::class,'registersave'])->name('registersave');
Route::get('/logout',[AuthController::class,'logout'])->name('logout');