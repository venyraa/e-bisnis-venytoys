<?php

use Illuminate\Http\Request;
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
    $products = Product::where('status', 1)->latest()->take(3)->get();
    $agendas = Agenda::latest()->take(3)->get();
    return view('public.home', compact('products', 'agendas')); // tampilkan data dinamis dari admin
});

Route::get('/edukasi', function () {
    // status column removed — show all agendas ordered by latest
    $agendas = Agenda::latest()->get();
    return view('public.edukasi', compact('agendas'));
});

Route::get('/profile', function () {
    return view('public.profile');
});

Route::get('/edukasi/{slug}', function ($slug) {
    $agenda = Agenda::where('slug', $slug)->firstOrFail();
    return view('public.detail-edukasi', compact('agenda'));
});


Route::redirect('/produk', '/product');

Route::get('/product', function () {
    $products = Product::where('status', 1)->latest()->paginate(9);
    return view('public.product', compact('products'));
});

Route::post('/keranjang/tambah/{product}', function (Request $request, Product $product) {
    $validated = $request->validate([
        'qty' => 'required|integer|min:1',
    ]);

    $cart = session('cart', []);
    $key = (string) $product->id;

    if (isset($cart[$key])) {
        $cart[$key]['qty'] += $validated['qty'];
    } else {
        $cart[$key] = [
            'product_id' => $product->id,
            'nama' => $product->nama_produk,
            'harga' => $product->harga,
            'qty' => $validated['qty'],
            'slug' => $product->slug,
        ];
    }

    session(['cart' => $cart]);

    return redirect()->route('cart.index')
        ->with('success', 'Produk berhasil ditambahkan ke keranjang.');
})->name('cart.add');

Route::get('/keranjang', function () {
    $cart = session('cart', []);

    $total = collect($cart)->sum(function ($item) {
        return $item['qty'] * $item['harga'];
    });

    $lines = [];
    foreach ($cart as $item) {
        $lines[] = "{$item['nama']} x{$item['qty']} - Rp " . number_format($item['harga'], 0, ',', '.');
    }

    $message = "Halo Admin Veny Toys,\nSaya tertarik membeli produk berikut:\n";
    $message .= $lines ? implode("\n", $lines) . "\n" : '';
    $message .= "Total: Rp " . number_format($total, 0, ',', '.') . "\n";
    $message .= "Mohon info stok dan cara pemesanan.\nTerima kasih.";

    $whatsappNumber = config('app.whatsapp_number');
    $whatsappUrl = 'https://wa.me/' . $whatsappNumber . '?text=' . rawurlencode($message);

    return view('public.cart', compact('cart', 'whatsappUrl'));
})->name('cart.index');

Route::post('/keranjang/hapus/{product}', function (Product $product) {
    $cart = session('cart', []);
    $key = (string) $product->id;

    if (isset($cart[$key])) {
        unset($cart[$key]);
        session(['cart' => $cart]);
    }

    return back()->with('success', 'Item berhasil dihapus dari keranjang.');
})->name('cart.remove');

Route::post('/keranjang/kosongkan', function () {
    session()->forget('cart');
    return redirect()->route('cart.index')
        ->with('success', 'Keranjang berhasil dikosongkan.');
})->name('cart.clear');

Route::get('/product/{slug}', function ($slug) {
    $product = Product::where('slug', $slug)->firstOrFail();
    return view('public.detail-product', compact('product'));
});

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {

    // Authentication routes (simple custom implementation)
    Route::get('/login', [\App\Http\Controllers\Admin\AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [\App\Http\Controllers\Admin\AuthController::class, 'login'])->name('login.post');
    Route::post('/logout', [\App\Http\Controllers\Admin\AuthController::class, 'logout'])->name('logout');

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
