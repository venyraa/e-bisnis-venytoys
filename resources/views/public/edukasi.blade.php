@extends('layouts.public')

@section('title','Agenda Edukasi')

@section('content')

<div class="container">

    <h2 class="mb-4 text-center">Agenda Edukasi</h2>

    <div class="row">
        @forelse($agendas as $agenda)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">

                    @if($agenda->foto)
                        <img src="{{ asset('storage/'.$agenda->foto) }}"
                             class="card-img-top"
                             style="height:200px;object-fit:cover;">
                    @endif

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">
                            <a href="{{ url('/edukasi/'.$agenda->slug) }}"
                               class="text-decoration-none text-dark">
                                {{ $agenda->judul }}
                            </a>
                        </h5>

                        <p class="card-text text-muted small">
                            {{ \Illuminate\Support\Str::limit($agenda->deskripsi, 80) }}
                        </p>

                        <div class="mt-auto">
                            <small class="text-muted">
                                📅 {{ $agenda->tanggal }}
                            </small>
                        </div>
                    </div>

                </div>
            </div>
        @empty
            <p class="text-center">Belum ada agenda.</p>
        @endforelse
    </div>

</div>

@endsection
