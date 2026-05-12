@extends('layouts.app')

@section('title','Tambah Bahan')

@section('content')
<h4>Tambah Bahan</h4>

<form action="{{ route('admin.bahan.store') }}" method="POST">
@csrf

<div class="mb-3">
    <label class="form-label">Nama Bahan</label>
    <input type="text"
           name="nama_bahan"
           class="form-control"
           value="{{ old('nama_bahan') }}"
           required>

    @error('nama_bahan')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="deskripsi"
              class="form-control"
              rows="3">{{ old('deskripsi') }}</textarea>
</div>


<button class="btn btn-primary">Simpan</button>
<a href="{{ route('admin.bahan.index') }}"
   class="btn btn-secondary">
   Kembali
</a>

</form>
@endsection
