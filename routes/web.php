<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('posts.index'));


Route::resource('posts', PostController::class)->only(['index', 'show'])->whereNumber('post');


Route::middleware('auth')->group(function () {
    Route::resource('posts', PostController::class)->except(['index', 'show']);
});

Route::get('/about', fn() => view('about'))->name('about');
Route::get('/hello/{name?}', fn($name = 'Guest') => "Hello, {$name}")->name('hello');

Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/dashboard', fn() => "Admin dashboard")->name('dashboard');
});

Route::view('/dashboard', 'dashboard')->middleware('auth')->name('dashboard');

Route::middleware('admin')->get('/admin/ping', fn() => 'Welcome, admin.');

require __DIR__.'/auth.php';