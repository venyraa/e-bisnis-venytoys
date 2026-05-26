@extends('layouts.public')

@section('title', $product->nama_produk)

@section('content')
<div class="container py-5">

    <div class="row">

        <div class="col-md-6">
            <img src="{{ asset('storage/'.$product->gambar) }}"
                 class="img-fluid rounded shadow-sm">
        </div>

        <div class="col-md-6">

            <h3 class="fw-bold">{{ $product->nama_produk }}</h3>

            <h4 class="text-primary fw-bold mb-3">
                Rp {{ number_format($product->harga) }}
            </h4>

            @if($product->ukuran)
                <p><strong>Ukuran:</strong> {{ $product->ukuran }}</p>
            @endif

            <p>{{ $product->deskripsi }}</p>

            <hr>

            <form action="{{ route('cart.add', ['product' => $product->id]) }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Jumlah</label>
                    <input type="number"
                           name="qty"
                           value="1"
                           min="1"
                           class="form-control"
                           style="width:120px;">
                </div>

                <button type="submit" class="btn btn-primary">
                    🛒 Tambah ke Keranjang
                </button>
            </form>

        </div>
    </div>

</div>
@endsection
