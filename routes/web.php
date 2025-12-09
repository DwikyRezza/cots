<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CategoryProductController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Auth Routes
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
// All product routes require login (role: user or admin)
Route::group(['middleware' => ['role']], function () { // 'role' without param just checks if logged in

    // Admin only operations
    Route::group(['middleware' => ['role:admin']], function () {
        // Product CRUD (admin only)
        Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

        // Category CRUD (admin only)
        Route::resource('categories', CategoryController::class)->except(['index', 'show']);

        // Nested Resource: Category -> Products (admin only untuk CUD)
        Route::resource('categories.products', CategoryProductController::class)->except(['index', 'show']);
    });

    // Read operations (accessible to both user and admin)
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

    // Category Read (accessible to both)
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');

    // Nested Resource Read (accessible to both)
    Route::get('/categories/{category}/products', [CategoryProductController::class, 'index'])->name('categories.products.index');
    Route::get('/categories/{category}/products/{product}', [CategoryProductController::class, 'show'])->name('categories.products.show');
});
