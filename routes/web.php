<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PublicProductController;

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

Route::get('/', [PublicProductController::class, 'index'])->name('home');

Route::resource('products', ProductController::class);

Route::get('/', function () {
    return view('welcome');
});

Route::get('/main', [App\Http\Controllers\MainController::class, 'main'])->name('main');

Route::get('/katalog', [App\Http\Controllers\KatalogController::class, 'katalog'])->name('katalog');

Route::get('/onas', [App\Http\Controllers\OnasController::class, 'onas'])->name('onas');

Route::get('/geo', [App\Http\Controllers\GeoController::class, 'geo'])->name('geo');

Route::get('/new', [App\Http\Controllers\NewController::class, 'new'])->name('new');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::resource('products', ProductController::class);
});

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.') 
    ->group(function () {
        Route::resource('products', ProductController::class);
    });




Route::get('/', [ProductController::class, 'index']);


Route::get('/', function () {
    $products = \App\Models\Product::all(); 
    return view('home', compact('products')); 
});

