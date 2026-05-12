@extends('layouts.public')

@section('title', $agenda->judul)

@section('content')

<div class="container">

    <div class="card shadow-sm">
        @if($agenda->foto)
            <img src="{{ asset('storage/'.$agenda->foto) }}"
                 class="card-img-top"
                 style="max-height:400px;object-fit:cover;">
        @endif

        <div class="card-body">
            <h3 class="mb-3">{{ $agenda->judul }}</h3>

            <p class="text-muted">📅 {{ $agenda->tanggal }}</p>

            <hr>

            <p>{{ $agenda->deskripsi }}</p>

            <a href="https://wa.me/628XXXXXXXXXX?text=Halo admin, saya tertarik dengan agenda {{ urlencode($agenda->judul) }}"
               class="btn btn-success mt-3">
                Tanya via WhatsApp
            </a>

        </div>
    </div>

</div>

@endsection