<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Veny Toys')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600;700&family=Nunito:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/public-style.css') }}" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand" href="/">
            <img src="{{ asset('storage/products/Pink Cute Simple Bear Baby Toys Logo.png') }}" alt="Logo Veny Toys" class="brand-logo">
            Veny Toys
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav gap-2">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="/">🏡 Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('product*') ? 'active' : '' }}" href="/product">🧸 Produk</a>
                </li>
                <li class="nav-item navbar-cart">
                    @php $cartCount = array_sum(array_column(session('cart', []), 'qty')); @endphp
                    <a class="nav-link {{ request()->is('keranjang*') ? 'active' : '' }}" href="/keranjang" aria-label="Keranjang">🛒 Keranjang
                        @if($cartCount > 0)
                            <span class="navbar-cart-badge">{{ $cartCount }}</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('profile') ? 'active' : '' }}" href="/profile">✨ Profil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('edukasi*') ? 'active' : '' }}" href="/edukasi">💡 Edukasi</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main>
    @yield('content')
</main>

<footer class="footer-section">
    <div class="container">
        <div class="footer-main-card">
            <div class="footer-main-grid">
                <div class="footer-brand-area">
                    <span class="footer-badge">Sejak 2013</span>

                    <h2 class="footer-brand-title">
                        <img src="{{ asset('storage/products/Pink Cute Simple Bear Baby Toys Logo.png') }}" alt="Logo Veny Toys" class="footer-brand-logo">
                        <span>Veny Toys</span>
                    </h2>

                    <p>
                        Rumah produksi dan pengrajin boneka di Pandaan, Pasuruan, Jawa Timur.
                        Melayani pembelian ecer maupun grosir dengan pengiriman ke seluruh Indonesia.
                    </p>

                    <div class="footer-social">
                        <a href="https://www.instagram.com/venytoys.id?igsh=MThoNW9jcXJjNHJxNQ==" target="_blank" rel="noopener" aria-label="Instagram Veny Toys">
                            <i class="bi bi-instagram"></i>
                        </a>
                        <a href="https://www.tiktok.com/@venytoys?_r=1&_t=ZS-97DzRMYSe73" target="_blank" rel="noopener" aria-label="TikTok Veny Toys">
                            <i class="bi bi-tiktok"></i>
                        </a>
                        <a href="https://wa.me/6281252437416" target="_blank" rel="noopener" aria-label="WhatsApp Veny Toys">
                            <i class="bi bi-whatsapp"></i>
                        </a>
                    </div>
                </div>

                <div class="footer-detail-area">
                    <div class="footer-detail">
                        <i class="bi bi-geo-alt-fill"></i>
                        <div>
                            <strong>Alamat</strong>
                            <span>Pandaan, Pasuruan, Jawa Timur</span>
                        </div>
                    </div>

                    <div class="footer-detail">
                        <i class="bi bi-clock-fill"></i>
                        <div>
                            <strong>Jam Operasional</strong>
                            <span>Senin-Kamis & Sabtu, 08.00-20.00 WIB</span>
                            <span>Jumat & Minggu, 08.00-16.00 WIB</span>
                        </div>
                    </div>

                    <div class="footer-detail">
                        <i class="bi bi-envelope-fill"></i>
                        <div>
                            <strong>Email</strong>
                            <a href="mailto:info@venytoys.id">info@venytoys.id</a>
                        </div>
                    </div>
                </div>

                <div class="footer-map-area">
                    <iframe
                        src="https://www.google.com/maps?q=Veny%20Toys%20Pandaan%20Pasuruan%20Jawa%20Timur&output=embed"
                        loading="lazy"
                        title="Lokasi Veny Toys">
                    </iframe>

                    <a href="https://share.google/PuKkcxrNbpVhb3FR1" target="_blank" rel="noopener" class="map-button">
                        <i class="bi bi-geo-alt-fill"></i>
                        Buka Google Maps
                    </a>
                </div>
            </div>

            <div class="footer-bottom">
                © {{ date('Y') }} Veny Toys. Hak Cipta Dilindungi.
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
