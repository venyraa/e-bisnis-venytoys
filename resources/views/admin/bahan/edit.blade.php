@extends('layouts.app')

@section('title','Edit Bahan')

@section('content')
<h4>Edit Bahan</h4>

<form action="{{ route('admin.bahan.update',$bahan) }}"
      method="POST">
@csrf
@method('PUT')

<div class="mb-3">
    <label class="form-label">Nama Bahan</label>
    <input type="text"
           name="nama_bahan"
           class="form-control"
           value="{{ old('nama_bahan',$bahan->nama_bahan) }}"
           required>

    @error('nama_bahan')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="deskripsi"
              class="form-control"
              rows="3">{{ old('deskripsi',$bahan->deskripsi) }}</textarea>
</div>

<button class="btn btn-primary">Update</button>
<a href="{{ route('admin.bahan.index') }}"
   class="btn btn-secondary">
   Kembali
</a>

</form>
@endsection