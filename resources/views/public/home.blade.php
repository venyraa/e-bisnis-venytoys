@extends('layouts.public')

@section('title','Veny Toys')

@section('content')

{{-- HERO SECTION --}}
<section class="position-relative text-white">
    <img src="https://images.unsplash.com/photo-1607082349566-187342175e2f"
         class="w-100"
         style="height: 500px; object-fit: cover;">

    <div class="position-absolute top-50 start-50 translate-middle text-center">
        <h1 class="fw-bold display-5">Veny Toys 🧸</h1>
        <p>Boneka Handmade & Edukasi Kreatif</p>
        <a href="/product" class="btn btn-light mt-3 px-4">
            Jelajahi Produk
        </a>
    </div>
</section>

{{-- ABOUT SECTION --}}
<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h2 class="fw-bold mb-3">Yuk Kenalan Sama Veny Toys</h2>
                <p class="text-muted">
                    Veny Toys adalah usaha keluarga yang menghadirkan boneka handmade 
                    berkualitas dengan sentuhan edukatif. Didirikan dengan cinta dan 
                    dedikasi untuk anak-anak Indonesia.
                </p>
                <a href="/profile" class="btn btn-outline-primary">
                    Lihat Profil
                </a>
            </div>
            <div class="col-md-6">
                <img src="https://images.unsplash.com/photo-1580894908361-967195033215"
                     class="img-fluid rounded shadow">
            </div>
        </div>
    </div>
</section>

{{-- PRODUK SECTION --}}
<section class="bg-light py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Produk Kami</h2>
            <a href="/product" class="text-decoration-none">Lihat Semua →</a>
        </div>

        <div class="row">
            @forelse($products as $product)
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm">
                        <img src="{{ asset('storage/'.$product->gambar) }}"
                             class="card-img-top"
                             style="height:200px; object-fit:cover;">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $product->nama_produk }}</h5>
                            <p class="text-muted small flex-grow-1">
                                {{ \Illuminate\Support\Str::limit($product->deskripsi, 80) }}
                            </p>
                            <h6 class="text-primary fw-bold">Rp {{ number_format($product->harga) }}</h6>
                            <div class="d-flex gap-2 mt-2 flex-wrap">
                                <a href="{{ url('/product/'.$product->slug) }}" class="btn btn-outline-primary">
                                    Lihat Detail
                                </a>
                                <form action="{{ route('cart.add', ['product' => $product->id]) }}" method="POST" class="m-0">
                                    @csrf
                                    <input type="hidden" name="qty" value="1">
                                    <button type="submit" class="btn btn-primary">
                                        🛒 Keranjang
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-center">Belum ada produk tersedia.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

{{-- EDUKASI SECTION --}}
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">Edukasi & Kunjungan</h2>
            <a href="/edukasi" class="text-decoration-none">Lihat Semua →</a>
        </div>

        <div class="row">
            @forelse($agendas as $agenda)
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm">
                        @if($agenda->foto)
                            <img src="{{ asset('storage/'.$agenda->foto) }}"
                                 class="card-img-top"
                                 style="height:200px; object-fit:cover;">
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $agenda->judul }}</h5>
                            <p class="text-muted small">
                                {{ \Illuminate\Support\Str::limit($agenda->deskripsi, 80) }}
                            </p>
                            <a href="{{ url('/edukasi/'.$agenda->slug) }}" class="btn btn-outline-primary mt-2">Lihat Detail</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-center">Belum ada agenda tersedia.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

@endsection
