<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\FamilyController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\KioskController;
use App\Http\Controllers\LineController;
use App\Http\Controllers\ModuleController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/



Route::controller(HomeController::class)->group(function () {
    Route::get('/', 'index')->name('admin.dashboard');
});

Route::resource('products', ProductController::class)->except(['show']);
Route::resource('categories', CategoryController::class)->except(['show']);
Route::resource('families', FamilyController::class)->except(['show']);
Route::resource('lines', LineController::class)->except(['show']);
Route::resource('groups', GroupController::class)->except(['show']);
Route::resource('modules', ModuleController::class)->except(['show']);
Route::resource('kiosks', KioskController::class)->except(['show']);
