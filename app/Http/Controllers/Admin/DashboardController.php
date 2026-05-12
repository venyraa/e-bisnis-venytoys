<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Kategori;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalProduk'     => Product::withTrashed()->count(),
            'produkAktif'     => Product::count(),
            'produkNonaktif'  => Product::onlyTrashed()->count(),
            'produkFeatured'  => Product::where('is_featured', true)->count(),
            'totalKategori'   => Kategori::count(),
            'produkTerbaru'   => Product::latest()->take(5)->get(),
        ]);
    }
}
