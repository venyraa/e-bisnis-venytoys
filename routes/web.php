<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\BahanController;
use App\Http\Controllers\Admin\AgendaController;
use App\Models\Agenda;
use App\Models\Product;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('public.home'); // nanti bisa kamu buat
});

Route::get('/edukasi', function () {
    $agendas = Agenda::where('status','aktif')->latest()->get();
    return view('public.edukasi', compact('agendas'));
});

Route::get('/edukasi/{slug}', function ($slug) {
    $agenda = Agenda::where('slug', $slug)->firstOrFail();
    return view('public.detail-edukasi', compact('agenda'));
});


Route::get('/product', function () {
    $products = Product::where('status', 1)->latest()->get();
    return view('public.product', compact('products'));
});

Route::get('/product/{slug}', function ($slug) {
    $product = Product::where('slug', $slug)->firstOrFail();
    return view('public.detail-produk', compact('product'));
});

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('kategori', KategoriController::class);
    Route::resource('products', ProductController::class);

    Route::post('products/{product}/restore',
        [ProductController::class, 'restore'])
        ->withTrashed()
        ->name('products.restore');

    Route::delete('products/{product}/force-delete',
        [ProductController::class, 'forceDelete'])
        ->withTrashed()
        ->name('products.forceDelete');

    Route::resource('bahan', BahanController::class);
    Route::resource('agenda', AgendaController::class);
});
