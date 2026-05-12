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
        <a href="/produk" class="btn btn-light mt-3 px-4">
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
            <a href="/produk" class="text-decoration-none">Lihat Semua →</a>
        </div>

        <div class="row">
            @for($i = 0; $i < 3; $i++)
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm">
                        <img src="https://images.unsplash.com/photo-1596461404969-9ae70f2830c1"
                             class="card-img-top"
                             style="height:200px; object-fit:cover;">
                        <div class="card-body">
                            <h5 class="card-title">Produk Contoh</h5>
                            <p class="text-muted small">
                                Deskripsi singkat produk.
                            </p>
                        </div>
                    </div>
                </div>
            @endfor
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
            @for($i = 0; $i < 3; $i++)
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm">
                        <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f"
                             class="card-img-top"
                             style="height:200px; object-fit:cover;">
                        <div class="card-body">
                            <h5 class="card-title">Kunjungan Industri</h5>
                            <p class="text-muted small">
                                Dokumentasi kegiatan edukasi dan workshop.
                            </p>
                        </div>
                    </div>
                </div>
            @endfor
        </div>
    </div>
</section>

@endsection
