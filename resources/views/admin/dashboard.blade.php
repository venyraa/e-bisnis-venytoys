@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">

    <h4 class="mb-4 fw-bold">Dashboard Admin</h4>

    {{-- STAT CARD --}}
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Total Produk</h6>
                    <h3 class="fw-bold">{{ $totalProduk }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 bg-success text-white">
                <div class="card-body">
                    <h6>Produk Aktif</h6>
                    <h3 class="fw-bold">{{ $produkAktif }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 bg-secondary text-white">
                <div class="card-body">
                    <h6>Produk Nonaktif</h6>
                    <h3 class="fw-bold">{{ $produkNonaktif }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 bg-warning text-dark">
                <div class="card-body">
                    <h6>Produk Featured</h6>
                    <h3 class="fw-bold">{{ $produkFeatured }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- KATEGORI --}}
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <h6 class="text-muted">Total Kategori</h6>
                    <h3 class="fw-bold">{{ $totalKategori }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- PRODUK TERBARU --}}
    <div class="card shadow-sm border-0">
        <div class="card-body">
            <h5 class="mb-3">Produk Terbaru</h5>

            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th>Featured</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($produkTerbaru as $produk)
                        <tr>
                            <td>{{ $produk->nama_produk }}</td>
                            <td>{{ $produk->kategori?->nama_kategori ?? '-' }}</td>
                            <td>Rp {{ number_format($produk->harga,0,',','.') }}</td>
                            <td>
                                @if($produk->status)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                @if($produk->is_featured)
                                    <span class="badge bg-warning text-dark">Yes</span>
                                @else
                                    <span class="badge bg-light text-muted">No</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">
                                Belum ada produk
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        </div>
</div>
@endsection
