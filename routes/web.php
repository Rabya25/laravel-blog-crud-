<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

Route::resource('posts', PostController::class);
Route::get('/about', fn()=> view('about'))->name('about');
Route::get('/hello/{name?}', fn($name = "Guest")=> "Hello, {$name}")->name('hello');

Route::prefix('admin')->name('admin.')->group(function(){
    Route::get('/dashboard', fn()=>"Admin dashboard")->name('dashboard');
});
