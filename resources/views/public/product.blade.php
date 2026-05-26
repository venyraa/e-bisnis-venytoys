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

                        <div class="d-flex gap-2 mt-2 flex-wrap">
                            <a href="{{ url('/product/'.$product->slug) }}"
                               class="btn btn-outline-primary">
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
            <p>Belum ada produk tersedia.</p>
        @endforelse
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $products->links('pagination::bootstrap-5') }}
        </div>

    </div>
@endsection