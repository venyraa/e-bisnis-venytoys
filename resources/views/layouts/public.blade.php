<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Veny Toys')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container">

        <a class="navbar-brand fw-bold" href="/">
            🧸 Veny Toys
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav">

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active fw-bold' : '' }}"
                       href="/">Landing Page</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('product*') ? 'active fw-bold' : '' }}"
                       href="/product">Produk</a>
                </li>

                <li class="nav-item">
                    @php $cartCount = array_sum(array_column(session('cart', []), 'qty')); @endphp
                    <a class="nav-link {{ request()->is('keranjang*') ? 'active fw-bold' : '' }}"
                       href="/keranjang"
                       aria-label="Keranjang">
                        <span class="fs-5">🛒</span>
                        @if($cartCount > 0)
                            <span class="badge bg-primary ms-1">{{ $cartCount }}</span>
                        @endif
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('profile') ? 'active fw-bold' : '' }}"
                       href="/profile">Profile</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('edukasi*') ? 'active fw-bold' : '' }}"
                       href="/edukasi">Edukasi</a>
                </li>

            </ul>
        </div>
    </div>
</nav>

<!-- CONTENT -->
<main>
    @yield('content')
</main>

<!-- FOOTER -->
<footer class="bg-dark text-white pt-5 pb-4 mt-5">
    <div class="container">
        <div class="row">

            <div class="col-md-4 mb-4">
                <h5 class="fw-bold">Veny Toys</h5>
                <p class="text-light small">
                    Boneka handmade berkualitas dan edukatif untuk anak Indonesia.
                </p>
            </div>

            <div class="col-md-4 mb-4">
                <h6 class="fw-bold">Follow Kami</h6>
                <ul class="list-unstyled">
                    <li><a href="#" class="text-white text-decoration-none">Instagram</a></li>
                    <li><a href="#" class="text-white text-decoration-none">Facebook</a></li>
                    <li><a href="#" class="text-white text-decoration-none">TikTok</a></li>
                </ul>
            </div>

            <div class="col-md-4 mb-4">
                <h6 class="fw-bold">Lokasi Toko</h6>
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!... "
                    width="100%" 
                    height="150" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy">
                </iframe>
            </div>

        </div>

        <hr class="border-secondary">

        <div class="text-center small">
            &copy; {{ date('Y') }} Veny Toys. All Rights Reserved.
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
