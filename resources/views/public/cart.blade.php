@extends('layouts.public')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="container py-5">
    <div class="mb-4">
        <h2 class="section-title mb-2">Keranjang Belanja</h2>
        <p class="text-muted">Periksa pesananmu sebelum melanjutkan ke WhatsApp checkout.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success rounded-4 border-0 shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    @if(empty($cart))
        <div class="product-card p-5 text-center">
            <p class="mb-3">Keranjang kamu masih kosong.</p>
            <a href="/product" class="btn btn-primary">Ayo Belanja</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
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
                        @php $subtotal = $item['qty'] * $item['harga']; $total += $subtotal; @endphp
                        <tr>
                            <td>
                                <a href="/product/{{ $item['slug'] }}" class="text-decoration-none" style="color: var(--text);">
                                    {{ $item['nama'] }}
                                </a>
                            </td>
                            <td class="text-center">{{ $item['qty'] }}</td>
                            <td class="text-end">Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                            <td class="text-center">
                                <div class="d-flex gap-2 justify-content-center flex-wrap">
                                    <form action="{{ route('cart.remove', ['product' => $item['product_id']]) }}" method="POST" class="m-0">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                    </form>
                                    <a href="https://wa.me/{{ config('app.whatsapp_number') }}?text={{ rawurlencode('Halo admin Veny Toys, saya mau menanyakan produk: ' . $item['nama'] . ' (qty ' . $item['qty'] . ').') }}" target="_blank" class="btn btn-outline-primary btn-sm">Tanya Produk</a>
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

        <div class="cart-card mt-4 p-4">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3">
                <a href="/product" class="btn btn-outline-secondary">Lanjut Belanja</a>
                <div class="d-flex flex-wrap gap-2">
                    <form action="{{ route('cart.clear') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger">Kosongkan Keranjang</button>
                    </form>
                    <a href="{{ $whatsappUrl }}" target="_blank" class="btn btn-success">🛒 Checkout via WhatsApp</a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
