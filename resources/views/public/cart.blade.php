@extends('layouts.public')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <h3 class="fw-bold mb-4">Keranjang Belanja</h3>

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(empty($cart))
                <div class="alert alert-info">
                    Keranjang kamu kosong. Silakan pilih produk terlebih dahulu.
                </div>

                <a href="/product" class="btn btn-primary">Lanjut Belanja</a>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Produk</th>
                                <th class="text-center">Jumlah</th>
                                <th class="text-end">Harga</th>
                                <th class="text-end">Subtotal</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $total = 0; @endphp
                            @foreach($cart as $item)
                                @php $subtotal = $item['qty'] * $item['harga']; @endphp
                                @php $total += $subtotal; @endphp
                                <tr>
                                    <td>
                                        <a href="/product/{{ $item['slug'] }}" class="text-decoration-none">
                                            {{ $item['nama'] }}
                                        </a>
                                    </td>
                                    <td class="text-center">{{ $item['qty'] }}</td>
                                    <td class="text-end">Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                                    <td class="text-end">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                                    <td class="text-center">
                                        <div class="d-flex flex-column gap-2 align-items-center">
                                            <form action="{{ route('cart.remove', ['product' => $item['product_id']]) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    Hapus
                                                </button>
                                            </form>
                                            <a href="https://wa.me/{{ config('app.whatsapp_number') }}?text={{ rawurlencode('Halo admin Veny Toys, saya mau menanyakan produk: ' . $item['nama'] . ' (qty ' . $item['qty'] . ').') }}"
                                               target="_blank"
                                               class="btn btn-sm btn-outline-success">
                                                Tanya Produk
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">Total</th>
                                <th class="text-end">Rp {{ number_format($total, 0, ',', '.') }}</th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="d-flex flex-column flex-sm-row justify-content-between gap-2 mt-4">
                    <a href="/product" class="btn btn-outline-secondary">Lanjut Belanja</a>

                    <div class="d-flex gap-2 flex-wrap">
                        <form action="{{ route('cart.clear') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger">
                                Kosongkan Keranjang
                            </button>
                        </form>

                        <a href="{{ $whatsappUrl }}" target="_blank" class="btn btn-success">
                            🛒 Checkout via WhatsApp
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
