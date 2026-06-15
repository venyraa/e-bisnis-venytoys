@extends('layouts.public')

@section('title', $agenda->judul)

@section('content')
<div class="container py-4 py-md-5">

    <div class="agenda-detail-wrapper mx-auto" style="max-width: 850px;">

        <a href="{{ url()->previous() }}" class="back-link mb-3 d-inline-flex align-items-center text-decoration-none">
            <i class="bi bi-arrow-left me-2"></i> Kembali ke Daftar Agenda
        </a>

        <div class="card agenda-card border-0 overflow-hidden">

            @if($agenda->foto)
            <div class="agenda-img-wrapper">
                <img src="{{ asset('storage/'.$agenda->foto) }}"
                    class="agenda-img"
                    alt="{{ $agenda->judul }}">
                <span class="agenda-date-badge">
                    <i class="bi bi-calendar-event me-1"></i>
                    {{ \Carbon\Carbon::parse($agenda->tanggal)->translatedFormat('d F Y') }}
                </span>
                <span class="agenda-sticker">🧸 Kunjungan Edukasi</span>
            </div>
        @endif
            <div class="card-body p-4 p-md-5">

                <span class="badge agenda-badge mb-2">
                    Agenda Edukasi &amp; Kunjungan Industri
                </span>

                <h2 class="agenda-title mb-3">{{ $agenda->judul }}</h2>

                @unless($agenda->foto)
                    <p class="text-muted mb-4">
                        <i class="bi bi-calendar-event me-1"></i>
                        {{ \Carbon\Carbon::parse($agenda->tanggal)->translatedFormat('d F Y') }}
                    </p>
                @endunless

                <hr class="my-4">

            <div class="agenda-description mb-4">
                {!! nl2br(e($agenda->deskripsi)) !!}
            </div>

            <div class="agenda-info-grid">
                <div class="agenda-info-item">
                    <i class="bi bi-clock"></i>
                    <strong>± 2 Jam</strong>
                    <span>Durasi Kunjungan</span>
                </div>
                <div class="agenda-info-item">
                    <i class="bi bi-people"></i>
                    <strong>Pelajar & Umum</strong>
                    <span>Cocok Untuk</span>
                </div>
                <div class="agenda-info-item">
                    <i class="bi bi-geo-alt"></i>
                    <strong>Pabrik UD Veny Toys</strong>
                    <span>Lokasi Kunjungan</span>
                </div>
            </div>

                <div class="agenda-cta p-4 rounded-3 d-flex flex-column flex-md-row align-items-center justify-content-between text-center text-md-start gap-3">
                    <div>
                        <h5 class="mb-1">Tertarik mengikuti kunjungan ini?</h5>
                        <p class="mb-0">
                            Hubungi kami langsung via WhatsApp untuk informasi jadwal dan pendaftaran kunjungan industri.
                        </p>
                    </div>
                    <a href="https://wa.me/628XXXXXXXXXX?text={{ urlencode('Halo admin, saya tertarik dengan agenda '.$agenda->judul) }}"
                       target="_blank"
                       rel="noopener"
                       class="btn btn-success btn-lg whatsapp-btn">
                        <i class="bi bi-whatsapp me-2"></i> Tanya via WhatsApp
                    </a>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection