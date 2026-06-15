@extends('layouts.public')

@section('title','Agenda Edukasi')

@section('content')

<div class="container py-4 py-md-5">

    <div class="edukasi-hero text-center mb-5">
        <span class="edukasi-hero-badge">🧸 Program Kunjungan</span>
        <h2 class="section-title mt-3 mb-2">Agenda Edukasi &amp; Kunjungan Industri</h2>
        <p class="edukasi-hero-subtitle mx-auto">
            Ajak siswa, mahasiswa, atau komunitas kamu untuk belajar langsung proses produksi mainan
            di UD Veny Toys. Cek jadwal kunjungan edukasi yang tersedia berikut ini.
        </p>
    </div>

    <div class="row g-4">
        @forelse($agendas as $agenda)
            <div class="col-md-4">
                <div class="card edukasi-card h-100 border-0">

                    @if($agenda->foto)
                        <div class="edukasi-card-img-wrapper">
                            <img src="{{ asset('storage/'.$agenda->foto) }}" alt="{{ $agenda->judul }}">
                            <span class="edukasi-date-badge">
                                <i class="bi bi-calendar-event me-1"></i>
                                {{ \Carbon\Carbon::parse($agenda->tanggal)->translatedFormat('d M Y') }}
                            </span>
                        </div>
                    @endif

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title mb-2">
                            <a href="{{ url('/edukasi/'.$agenda->slug) }}" class="text-decoration-none">
                                {{ $agenda->judul }}
                            </a>
                        </h5>

                        <p class="card-text small mb-3">
                            {{ $agenda->deskripsi ?? 'Deskripsi belum tersedia.' }}
                        </p>

                        <div class="mt-auto pt-2">
                            @unless($agenda->foto)
                                <small class="text-muted d-block mb-2">
                                    <i class="bi bi-calendar-event me-1"></i>
                                    {{ \Carbon\Carbon::parse($agenda->tanggal)->translatedFormat('d M Y') }}
                                </small>
                            @endunless

                            <a href="{{ url('/edukasi/'.$agenda->slug) }}" class="btn btn-outline-primary btn-sm edukasi-link">
                                Lihat Detail <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="edukasi-empty">
                    <i class="bi bi-calendar-x fs-2 d-block mb-2"></i>
                    Belum ada agenda edukasi saat ini. Pantau terus halaman ini ya!
                </div>
            </div>
        @endforelse
    </div>

</div>

@endsection