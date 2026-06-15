@extends('layouts.public')

@section('title', 'Profil')

@section('content')
<div class="container py-5">
    <div class="profile-card">
    <!-- HERO -->
    <div class="row align-items-center g-5">
        <div class="col-lg-6">
            <div class="profile-banner">
                <img src="{{ asset('storage/products/WhatsApp Image 2026-06-12 at 13.36.37.jpeg') }}" alt="Veny Toys">
            </div>
        </div>

        <div class="col-lg-6">
            <span class="badge bg-warning text-dark mb-3 px-3 py-2">
                🧸 Rumah Produksi Boneka Sejak 2013
            </span>

            <h1 class="fw-bold section-title mb-3">
                Selamat Datang di Veny Toys
            </h1>

            <p class="lead text-muted">
                UD Veny Toys merupakan rumah produksi dan pengrajin boneka yang berlokasi di Pandaan, Kabupaten Pasuruan, Jawa Timur.
            </p>

            <div class="mt-4">
                <div class="mb-2">📍 Pandaan, Pasuruan, Jawa Timur</div>
                <div class="mb-2">🏭 Produksi Sendiri</div>
                <div class="mb-2">🚚 Pengiriman Seluruh Indonesia</div>
                <div class="mb-2">🤝 Melayani Ecer & Grosir</div>
            </div>

            <a href="{{ url('/product') }}" class="btn btn-primary mt-4">
                Lihat Produk Kami
            </a>
        </div>
    </div>

    <!-- STATISTIK -->
    <div class="row text-center mt-5 g-4">

        <div class="col-md-3">
            <div class="feature-card">
                <h2 class="fw-bold">13+</h2>
                <p class="mb-0">Tahun Pengalaman</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="feature-card">
                <h2 class="fw-bold">500+</h2>
                <p class="mb-0">Pelanggan</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="feature-card">
                <h2 class="fw-bold">34+</h2>
                <p class="mb-0">Kota Tujuan</p>
            </div>
        </div>

        <div class="col-md-3">
            <div class="feature-card">
                <h2 class="fw-bold">100%</h2>
                <p class="mb-0">Produksi Lokal</p>
            </div>
        </div>

    </div>

    <!-- KEUNGGULAN -->
    <div class="mt-5 text-center">
        <h2 class="section-title mb-4">
            Mengapa Memilih Veny Toys?
        </h2>
    </div>

    <div class="row g-4">

        <div class="col-md-4">
            <div class="feature-card text-center h-100">
                <div style="font-size:2.5rem;">🏭</div>
                <h5>Produksi Sendiri</h5>
                <p>Semua produk diproduksi langsung sehingga kualitas lebih terjaga.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="feature-card text-center h-100">
                <div style="font-size:2.5rem;">🧵</div>
                <h5>Berpengalaman</h5>
                <p>Lebih dari satu dekade melayani pelanggan dari berbagai daerah.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="feature-card text-center h-100">
                <div style="font-size:2.5rem;">🚚</div>
                <h5>Pengiriman Nasional</h5>
                <p>Melayani pengiriman ke berbagai kota di Indonesia.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="feature-card text-center h-100">
                <div style="font-size:2.5rem;">🤝</div>
                <h5>Ecer & Grosir</h5>
                <p>Cocok untuk pembelian pribadi maupun kebutuhan usaha.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="feature-card text-center h-100">
                <div style="font-size:2.5rem;">🎁</div>
                <h5>Cocok untuk Hadiah</h5>
                <p>Boneka lucu untuk ulang tahun, hampers, dan berbagai acara.</p>
            </div>
        </div>

        <div class="col-md-4">
            <div class="feature-card text-center h-100">
                <div style="font-size:2.5rem;">⭐</div>
                <h5>Dipercaya Pelanggan</h5>
                <p>Telah melayani ratusan pelanggan dengan kualitas yang konsisten.</p>
            </div>
        </div>

    </div>

    <!-- CTA -->
    <div class="feature-card text-center mt-5 p-5">
        <h2 class="section-title">
            Siap Menemukan Boneka Favorit Anda?
        </h2>

        <p class="text-muted">
            Dari pembelian satuan hingga grosir, Veny Toys siap melayani kebutuhan Anda.
        </p>

        <a href="#" class="btn btn-success px-4">
            Hubungi Kami Sekarang
        </a>
    </div>

</div>

</div>
@endsection
