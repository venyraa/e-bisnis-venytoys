@extends('layouts.public')

@section('title', 'Produk')

@section('content')
<div class="container py-5">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="section-title mb-2">Katalog Produk</h2>
            <p class="text-muted mb-0">Pilih boneka handmade favorit yang ceria dan penuh karakter.</p>
        </div>
        <a href="/" class="btn btn-outline-secondary">Kembali ke Beranda</a>
    </div>

    <div class="row g-4">
        @forelse($products as $product)
            <div class="col-md-4">
                <div class="product-card h-100 overflow-hidden">
                    <img src="{{ asset('storage/'.$product->gambar) }}" alt="{{ $product->nama_produk }}" class="w-100" style="height: 260px; object-fit: cover;">
                    <div class="card-body d-flex flex-column p-4">
                        <h5 class="card-title">{{ $product->nama_produk }}</h5>
                        <p class="mb-3 text-muted flex-grow-1">{{ \Illuminate\Support\Str::limit($product->deskripsi, 85) }}</p>
                        <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
                            <span class="fw-bold" style="color: var(--primary-dark);">Rp {{ number_format($product->harga) }}</span>
                            <div class="d-flex gap-2 flex-wrap">
                                <a href="{{ url('/product/'.$product->slug) }}" class="btn btn-outline-primary btn-sm">Detail</a>
                                <form action="{{ route('cart.add', ['product' => $product->id]) }}" method="POST" class="m-0">
                                    @csrf
                                    <input type="hidden" name="qty" value="1">
                                    <button type="submit" class="btn btn-primary btn-sm">🛒</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="product-card p-5 text-center">
                    <p class="mb-0">Belum ada produk tersedia di katalog.</p>
                </div>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-5">
        {{ $products->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection