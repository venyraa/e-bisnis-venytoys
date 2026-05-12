@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')
<h4>Tambah Kategori Boneka</h4>

<form action="{{ route('admin.kategori.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label class="form-label">Nama Kategori</label>
        <input
            type="text"
            name="nama_kategori"
            class="form-control"
            required
        >
    </div>

    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.kategori.index') }}" class="btn btn-secondary">
        Kembali
    </a>
</form>
@endsection
