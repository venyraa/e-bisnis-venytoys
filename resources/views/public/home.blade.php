@extends('layouts.public')

@section('title','Veny Toys')

@section('content')

<section class="hero-section">
    <div class="container">
        <div class="row align-items-center gy-4">
            <div class="col-lg-6">
                <div class="hero-card">
                    <p class="text-uppercase small mb-3" style="letter-spacing: 0.18em; color: var(--accent-strong);">Selamat datang</p>
                    <h1 class="hero-heading">Boneka dan Mainan Ceria untuk Dunia Anak</h1>
                    <p class="hero-subtitle mt-4">Veny Toys hadir dengan koleksi handmade yang aman, edukatif, dan penuh karakter untuk menemani permainan sehari-hari si kecil.</p>
                    <div class="mt-4 d-flex flex-wrap gap-3">
                        <a href="/product" class="btn btn-primary hero-cta">Jelajahi Koleksi</a>
                        <a href="/profile" class="btn btn-outline-primary hero-cta">Tentang Kami</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <div class="hero-image-card hero-carousel">
                    <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="4500" data-bs-pause="hover">
                        <div class="carousel-indicators">
                            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
                        </div>
                        <div class="carousel-inner rounded-4 overflow-hidden">
                            <div class="carousel-item active">
                                <img src="{{ Storage::url('products/WhatsApp Image 2026-06-12 at 13.36.37.jpeg') }}" class="d-block w-100" alt="Workshop Veny Toys 1">
                            </div>
                            <div class="carousel-item">
                                <img src="{{ Storage::url('products/h35tVeJsVHQVesWxjIoWIaB2lvYOCSgVMsuCvyEH.png') }}" class="d-block w-100" alt="Workshop Veny Toys 2">
                            </div>
                            <div class="carousel-item">
                                <img src="{{ Storage::url('products/foto depan.jpeg') }}" class="d-block w-100" alt="Workshop Veny Toys 3">
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Sebelumnya</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Selanjutnya</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="usp-section py-5">
    <div class="container">
        <div class="row gy-4">
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="mb-3" style="font-size: 2rem;">💝</div>
                    <h5 class="section-title">Handmade with Love</h5>
                    <p>Setiap boneka dirajut dengan teliti oleh tim kami untuk memastikan kenyamanan dan kualitas terbaik.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="mb-3" style="font-size: 2rem;">🛡️</div>
                    <h5 class="section-title">Aman untuk Anak</h5>
                    <p>Bahan lembut, jahitan rapi, dan desain yang aman untuk bermain bersama balita hingga anak sekolah.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <div class="mb-3" style="font-size: 2rem;">🎨</div>
                    <h5 class="section-title">Edukasi Kreatif</h5>
                    <p>Produk kami mendukung imajinasi anak dengan cerita dan sentuhan edukatif di setiap koleksi.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="product-section py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-column flex-md-row gap-3">
            <div>
                <h2 class="section-title mb-2">Produk Pilihan</h2>
                <p class="text-muted">Koleksi terbaru yang cocok untuk hadiah dan aktivitas bermain si kecil.</p>
            </div>
            <a href="/product" class="btn btn-outline-primary">Lihat Semua Produk</a>
        </div>
        <div class="row g-4">
            @forelse($products as $product)
                <div class="col-md-4">
                    <div class="product-card overflow-hidden h-100">
                        <img src="{{ asset('storage/'.$product->gambar) }}" alt="{{ $product->nama_produk }}" class="w-100" style="height: 250px; object-fit: cover;">
                        <div class="card-body d-flex flex-column p-4">
                            <h5 class="card-title">{{ $product->nama_produk }}</h5>
                            <p class="mb-3 text-muted flex-grow-1">{{ \Illuminate\Support\Str::limit($product->deskripsi, 85) }}</p>
                            <div class="d-flex align-items-center justify-content-between gap-3">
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
                        <p class="mb-0">Belum ada produk tersedia saat ini.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

<section class="edukasi-section pb-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-column flex-md-row gap-3">
            <div>
                <h2 class="section-title mb-2">Edukasi & Kegiatan</h2>
                <p class="text-muted">Temukan kegiatan seru dan cerita edukatif untuk keluarga dan sekolah.</p>
            </div>
            <a href="/edukasi" class="btn btn-outline-primary">Selengkapnya</a>
        </div>
        <div class="row g-4">
            @forelse($agendas as $agenda)
                <div class="col-md-4">
                    <div class="edukasi-card overflow-hidden h-100">
                        @if($agenda->foto)
                            <img src="{{ asset('storage/'.$agenda->foto) }}" alt="{{ $agenda->judul }}" style="height: 220px; object-fit: cover; width: 100%;">
                        @endif
                        <div class="card-body p-4">
                            <h5 class="card-title">{{ $agenda->judul }}</h5>
                            <p class="mb-3 text-muted">{{ \Illuminate\Support\Str::limit($agenda->deskripsi, 90) }}</p>
                            <a href="{{ url('/edukasi/'.$agenda->slug) }}" class="btn btn-outline-primary btn-sm">Lihat Detail</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="edukasi-card p-5 text-center">
                        <p class="mb-0">Belum ada agenda tersedia.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

@endsection
