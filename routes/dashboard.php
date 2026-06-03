<?php

use App\Http\Controllers\Dashboard\CategoriesController;
use App\Http\Controllers\Dashboard\ProductController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard',[DashboardController::class, 'index'] 
)->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/dashboard/categories/trash', [CategoriesController::class, 'trash'])->name('dashboard.categories.trash');
Route::put('/dashboard/categories/{category_id}/restore', [CategoriesController::class, 'restore'])->name('dashboard.categories.restore');
Route::delete('/dashboard/categories/{category_id}/force-delete', [CategoriesController::class, 'forceDelete'])->name('dashboard.categories.force-delete');

Route::middleware(['auth', 'verified'])->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::resource('categories', CategoriesController::class);
});

Route::middleware(['auth', 'verified'])->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::resource('products', ProductController::class);
});