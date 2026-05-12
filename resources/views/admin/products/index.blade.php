@extends('layouts.app')
@section('title', 'Produk')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0" style="color:var(--pink-dark);">Data Produk</h5>
        <small style="color:var(--text-muted);">Kelola semua produk Veny Toys</small>
    </div>
    <a href="{{ route('admin.products.create') }}" class="btn-vt-primary">
        <i class="bi bi-plus-lg"></i> Tambah Produk
    </a>
</div>

{{-- PRODUK AKTIF --}}
<div class="vt-card">
    <div class="vt-card-header">
        <i class="bi bi-check-circle me-1"></i> Produk Aktif
    </div>
    <div class="vt-card-body">
        <div class="row g-3">
            @forelse($products as $product)
                <div class="col-6 col-md-3">
                    <div style="background:#fff; border:1px solid var(--border-c); border-radius:10px; overflow:hidden; height:100%; display:flex; flex-direction:column;">

                        <div style="height:160px; overflow:hidden; background:var(--pink-light);">
                            <img src="{{ asset('storage/'.$product->gambar) }}"
                                 alt="{{ $product->nama_produk }}"
                                 style="width:100%; height:100%; object-fit:cover;">
                        </div>

                        <div style="padding:12px; flex:1; display:flex; flex-direction:column;">
                            <div style="font-size:13px; font-weight:700; color:var(--pink-dark); margin-bottom:2px;">
                                {{ $product->nama_produk }}
                            </div>
                            <div style="font-size:11px; color:var(--pink-deeper); margin-bottom:4px;">
                                {{ $product->kategori?->nama_kategori ?? '-' }}
                            </div>
                            @if($product->bahans->count())
                                <div style="font-size:11px; color:var(--text-muted); margin-bottom:6px;">
                                    {{ $product->bahans->pluck('nama_bahan')->join(', ') }}
                                </div>
                            @endif
                            <div style="font-size:14px; font-weight:700; color:var(--pink-main); margin-bottom:10px;">
                                Rp {{ number_format($product->harga) }}
                            </div>

                            <div class="d-flex gap-1 mt-auto">
                                <a href="{{ route('admin.products.edit', $product->id) }}"
                                   class="btn-vt-edit" style="flex:1; text-align:center;">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form method="POST"
                                      action="{{ route('admin.products.destroy', $product->id) }}"
                                      style="flex:1;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-vt-off">
                                        Nonaktifkan
                                    </button>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p style="color:var(--text-muted); font-size:13px; margin:0;">
                        Belum ada produk aktif.
                    </p>
                </div>
            @endforelse
        </div>
    </div>
</div>

{{-- PRODUK NONAKTIF --}}
<div class="vt-card">
    <div class="vt-card-header danger">
        <i class="bi bi-archive me-1"></i> Produk Nonaktif
    </div>
    <div class="vt-card-body">
        <div class="row g-3">
            @forelse($trashedProducts as $product)
                <div class="col-6 col-md-3">
                    <div style="background:#fff; border:1px solid #F7C1C1; border-radius:10px; overflow:hidden; height:100%; display:flex; flex-direction:column;">

                        <div style="height:160px; overflow:hidden; background:var(--red-light); position:relative;">
                            <img src="{{ asset('storage/'.$product->gambar) }}"
                                 alt="{{ $product->nama_produk }}"
                                 style="width:100%; height:100%; object-fit:cover; opacity:.65;">
                            <span style="position:absolute; top:8px; right:8px; background:var(--red-light); color:var(--red-dark); font-size:10px; font-weight:700; padding:2px 8px; border-radius:10px; border:1px solid #F7C1C1;">
                                Nonaktif
                            </span>
                        </div>

                        <div style="padding:12px; flex:1; display:flex; flex-direction:column;">
                            <div style="font-size:13px; font-weight:700; color:var(--red-dark); margin-bottom:2px;">
                                {{ $product->nama_produk }}
                            </div>
                            <div style="font-size:11px; color:var(--text-muted); margin-bottom:10px;">
                                {{ $product->kategori?->nama_kategori ?? '-' }}
                            </div>

                            <div class="d-flex gap-1 mt-auto">
                                <form method="POST"
                                      action="{{ route('admin.products.restore', $product->id) }}"
                                      style="flex:1;">
                                    @csrf
                                    <button type="submit" class="btn-vt-restore">
                                        <i class="bi bi-arrow-counterclockwise"></i> Pulihkan
                                    </button>
                                </form>
                                <form method="POST"
                                      action="{{ route('admin.products.forceDelete', $product->id) }}"
                                      style="flex:1;">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-vt-danger"
                                        onclick="return confirm('Yakin hapus permanen?')">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p style="color:var(--text-muted); font-size:13px; margin:0;">
                        Tidak ada produk nonaktif.
                    </p>
                </div>
            @endforelse
        </div>
    </div>
</div>

@endsection