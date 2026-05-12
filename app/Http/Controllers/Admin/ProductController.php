<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Kategori;
use App\Models\Bahan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;


class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['kategori', 'bahans'])
            ->latest()
            ->get();

        $trashedProducts = Product::onlyTrashed()
            ->with(['kategori', 'bahans'])
            ->latest()
            ->get();

        return view('admin.products.index', compact(
            'products',
            'trashedProducts'
        ));
    }

    public function create()
    {
        return view('admin.products.create', [
            'kategoris' => Kategori::all(),
            'bahans' => Bahan::orderBy('nama_bahan')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:150',
            'deskripsi'   => 'required|string',
            'harga'       => 'required|numeric',
            'ukuran'      => 'nullable|string|max:50',
            'gambar'      => 'required|image|mimes:jpg,jpeg,png|max:2048',

            'kategori_id' => 'required|exists:kategori,id',

            'bahan_ids'   => 'required|array',
            'bahan_ids.*' => 'exists:bahans,id',
        ]);

        $validated['gambar'] = $request->file('gambar')
            ->store('products', 'public');

        $validated['status'] = $request->boolean('status');
        $validated['is_featured'] = $request->boolean('is_featured');

        $product = Product::create($validated);

        // 🔑 SIMPAN KE PIVOT
        $product->bahans()->sync($validated['bahan_ids']);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil ditambahkan');
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', [
            'product' => $product->load('bahans'),
            'kategoris' => Kategori::all(),
            'bahans' => Bahan::orderBy('nama_bahan')->get(),
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:150',
            'deskripsi'   => 'required|string',
            'harga'       => 'required|numeric',
            'ukuran'      => 'nullable|string|max:50',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',

            'kategori_id' => 'required|exists:kategori,id',

            'bahan_ids'   => 'required|array',
            'bahan_ids.*' => 'exists:bahans,id',
        ]);

        if ($request->hasFile('gambar')) {
            if ($product->gambar) {
                Storage::disk('public')->delete($product->gambar);
            }

            $validated['gambar'] = $request->file('gambar')
                ->store('products', 'public');
        }

        $validated['status'] = $request->boolean('status');
        $validated['is_featured'] = $request->boolean('is_featured');

        $product->update($validated);

        // 🔁 UPDATE PIVOT
        $product->bahans()->sync($validated['bahan_ids']);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk berhasil diperbarui');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return back()->with('success', 'Produk berhasil dinonaktifkan');
    }

    public function restore($id)
    {
        Product::onlyTrashed()->findOrFail($id)->restore();

        return back()->with('success', 'Produk berhasil dipulihkan');
    }

    public function forceDelete($id)
    {
        $product = Product::onlyTrashed()->findOrFail($id);

        if ($product->gambar) {
            Storage::disk('public')->delete($product->gambar);
        }

        $product->forceDelete();

        return back()->with('success', 'Produk dihapus permanen');
    }
}

