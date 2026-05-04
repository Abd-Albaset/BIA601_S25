<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SlideController;
use Illuminate\Support\Facades\Route;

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

Route::redirect('/en', '/en/home');


Route::group([
    'prefix' => '{locale}',
    'middleware' => ['web', 'set.locale']
], function () {

    // Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');

    // Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/userLogin', [AuthController::class, 'showUserLoginForm'])->name('userLogin');

    Route::post('/userLogin', [AuthController::class, 'userLogin'])->name('userLogin.post');


    Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

    Route::get('/products', [ProductController::class, 'index'])->name('products.index');

    Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
    Route::post('/products/{product}/purchase', [ProductController::class, 'purchase'])->name('products.purchase');

    Route::post('/products/{product}/purchase', [ProductController::class, 'purchase'])->name('products.purchase');


//    <<admin routes>>
    Route::prefix('admin')->middleware('auth')->group(function () {
        Route::get('/products', [ProductController::class, 'adminIndex'] )
            ->name('admin.products');

        Route::get('/slide', [SlideController::class, 'index'])
            ->name('admin.slide');

        Route::get('slide/create', [SlideController::class, 'create'])->name('admin.slides.create');

        Route::post('/slide/create', [SlideController::class, 'store'])
            ->name('admin.slides.store');

        Route::get('/slide/edit/{slide}', [SlideController::class, 'edit'])
            ->name('admin.slides.edit');

        Route::put('/slide/edit/{slide}', [SlideController::class, 'update'])
            ->name('admin.slides.update');

        Route::delete('/slide/{slide}', [SlideController::class, 'destroy'])
            ->name('admin.slides.destroy');

        Route::get('/categories', [CategoryController::class, 'adminIndex'] )
            ->name('admin.categories');

        Route::get('/products/create', [ProductController::class, 'create'])
            ->name('admin.products.create');

        Route::post('/products/create', [ProductController::class, 'store'])
            ->name('admin.products.store');

        Route::get('/products/edit/{product}', [ProductController::class, 'edit'])
            ->name('admin.products.edit');

        Route::put('/products/edit/{product}', [ProductController::class, 'update'])
            ->name('admin.products.update');

        Route::delete('/products/{product}', [ProductController::class, 'destroy'])
            ->name('admin.products.destroy');

        Route::get('/categories/create', [CategoryController::class, 'create'])
            ->name('admin.categories.create');

        Route::get('/categories/edit/{category}', [CategoryController::class, 'edit'])
            ->name('admin.categories.edit');

        Route::post('/categories/create', [CategoryController::class, 'store'])
            ->name('admin.categories.store');

        Route::put('/categories/edit/{category}', [CategoryController::class, 'update'])
            ->name('admin.categories.update');

        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])
            ->name('admin.categories.destroy');
    });
} );


Route::redirect('/', '/en/home');
