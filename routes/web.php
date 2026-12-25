<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\RegisterController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\Admin\TopController;

Route::get('/', function () {
    return view('welcome');
});

// 管理者新規登録
Route::middleware('auth:admin')->group(function () {
    Route::get('/admin/register', [RegisterController::class, 'showRegisterForm'])
        ->name('admin.register');

    Route::post('/admin/register', [RegisterController::class, 'register'])
        ->name('admin.register.store');
});

// 管理者ログイン画面
Route::get('/admin/login', [LoginController::class, 'showLoginForm'])
    ->name('admin.login');

// 管理者ログイン処理
Route::post('/admin/login', [LoginController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('admin.login.store');

// 管理者ログアウト処理
Route::post('/admin/logout', [LoginController::class, 'logout'])
    ->middleware('auth:admin')
    ->name('admin.logout');
// 管理者トップ画面
Route::get('/admin/top', [TopController::class, 'index'])
    ->middleware('auth:admin')
    ->name('admin.top');