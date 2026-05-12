<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bahan;
use Illuminate\Http\Request;

class BahanController extends Controller
{
    public function index()
    {
        $bahans = Bahan::latest()->get();

        return view('admin.bahan.index', compact('bahans'));
    }

    public function create()
    {
        return view('admin.bahan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_bahan' => 'required|string|max:100|unique:bahans,nama_bahan',
            'deskripsi'  => 'nullable|string'
        ]);

        Bahan::create($request->only(
            'nama_bahan',
            'deskripsi'
        ));

        return redirect()
            ->route('admin.bahan.index')
            ->with('success', 'Bahan berhasil ditambahkan');
    }

    public function edit(Bahan $bahan)
    {
        return view('admin.bahan.edit', compact('bahan'));
    }

    public function update(Request $request, Bahan $bahan)
    {
        $request->validate([
            'nama_bahan' => 'required|string|max:100|unique:bahans,nama_bahan,' . $bahan->id,
            'deskripsi'  => 'nullable|string'
        ]);

        $bahan->update($request->only(
            'nama_bahan',
            'deskripsi'
        ));

        return redirect()
            ->route('admin.bahan.index')
            ->with('success', 'Bahan berhasil diperbarui');
    }

    public function destroy(Bahan $bahan)
    {
        $bahan->delete();

        return redirect()
            ->route('admin.bahan.index')
            ->with('success', 'Bahan berhasil dihapus');
    }
}