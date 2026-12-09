<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\ApexChartController;
use App\Http\Controllers\AdminMovieController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DatatableController;
use App\Http\Controllers\ProductsGridController;
use App\Http\Controllers\AdminFoodController;

Route::get('/', [HomeController::class, 'index'])->name('Home');
Route::get('/movie', [MovieController::class, 'index'])->name('movie.index');
Route::get('/admin', [DashboardController::class, 'index'])->name('admin.dashboard');
Route::get('/admin/datatable', [DatatableController::class, 'index'])->name('admin.datatable');
Route::get('/admin/products-grid', [ProductsGridController::class, 'index'])->name('admin.products-grid');
Route::get('/admin/apex-chart', [ApexChartController::class, 'index'])->name('admin.apex-chart');

Route::resource('/admin-movie', AdminMovieController::class);
Route::resource('/admin-food', AdminFoodController::class)->except('show');
Route::get('/admin-food/{admin_food}', [AdminFoodController::class, 'show'])->name('admin-food.show');
