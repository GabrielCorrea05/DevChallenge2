<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShoppingListController;
use App\Http\Controllers\TagController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [ShoppingListController::class, 'index'])->name('dashboard');

    Route::get('/lists', [ShoppingListController::class, 'index'])->name('lists.index');
    Route::post('/lists', [ShoppingListController::class, 'store'])->name('lists.store');
    Route::post('/lists/{list}/share', [ShoppingListController::class, 'share'])->name('lists.share');
    Route::delete('/lists/{list}', [ShoppingListController::class, 'destroy'])->name('lists.destroy');

    Route::post('/lists/{list}/tags', [TagController::class, 'store'])->name('tags.store');

    Route::post('/lists/{list}/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::patch('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    Route::post('/lists/{list}/products', [ProductController::class, 'store'])->name('products.store');
    Route::post('/lists/{list}/products/quick', [ProductController::class, 'quickAdd'])->name('products.quick');
    Route::patch('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::patch('/products/{product}/toggle', [ProductController::class, 'toggleComplete'])->name('products.toggle'); //mirar lo del toggle
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
