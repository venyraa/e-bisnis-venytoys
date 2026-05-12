@extends('layouts.public')

@section('title', 'Produk')

@section('content')
<div class="container py-4">

    <h3 class="fw-bold mb-4">Produk Veny Toys</h3>

    <div class="row">
        @forelse($products as $product)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">

                    <img src="{{ asset('storage/'.$product->gambar) }}"
                         class="card-img-top"
                         style="height:220px;object-fit:cover;">

                    <div class="card-body d-flex flex-column">

                        <h5 class="fw-bold">
                            {{ $product->nama_produk }}
                        </h5>

                        <p class="text-muted small flex-grow-1">
                            {{ \Illuminate\Support\Str::limit($product->deskripsi, 80) }}
                        </p>

                        <h6 class="text-primary fw-bold">
                            Rp {{ number_format($product->harga) }}
                        </h6>

                        <a href="{{ url('/product/'.$product->slug) }}"
                           class="btn btn-outline-primary mt-2">
                            Lihat Detail
                        </a>

                    </div>
                </div>
            </div>
        @empty
            <p>Belum ada produk tersedia.</p>
        @endforelse
    </div>

</div>
@endsection