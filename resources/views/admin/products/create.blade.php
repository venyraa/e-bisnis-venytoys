@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
<h4 class="mb-3">Tambah Produk</h4>

<form action="{{ route('admin.products.store') }}"
      method="POST"
      enctype="multipart/form-data">
    @csrf

    {{-- NAMA --}}
    <div class="mb-3">
        <label class="form-label">Nama Produk</label>
        <input type="text"
               name="nama_produk"
               class="form-control"
               value="{{ old('nama_produk') }}"
               required>
        @error('nama_produk')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    {{-- DESKRIPSI --}}
    <div class="mb-3">
        <label class="form-label">Deskripsi</label>
        <textarea name="deskripsi"
                  class="form-control"
                  rows="3"
                  required>{{ old('deskripsi') }}</textarea>
        @error('deskripsi')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    {{-- HARGA --}}
    <div class="mb-3">
        <label class="form-label">Harga</label>
        <input type="number"
               name="harga"
               class="form-control"
               value="{{ old('harga') }}"
               required>
        @error('harga')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    {{-- UKURAN --}}
    <div class="mb-3">
        <label class="form-label">Ukuran</label>
        <input type="text"
               name="ukuran"
               class="form-control"
               value="{{ old('ukuran') }}">
        @error('ukuran')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    {{-- KATEGORI BONEKA --}}
    <div class="mb-3">
        <label class="form-label">Kategori Boneka</label>
        <select name="kategori_id"
                class="form-select"
                required>
            <option value="">-- Pilih Kategori Boneka --</option>
            @foreach($kategoriBoneka as $kategori)
                <option value="{{ $kategori->id }}"
                    {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                    {{ $kategori->nama_kategori }}
                </option>
            @endforeach
        </select>
        @error('kategori_id')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

{{-- BAHAN --}}
<div class="mb-3">
    <label class="form-label">Bahan</label>
    <div class="row">
        @foreach($bahans as $bahan)
            <div class="col-md-4">
                <div class="form-check">
                    <input
                        class="form-check-input"
                        type="checkbox"
                        name="bahan_ids[]"
                        value="{{ $bahan->id }}"
                        {{ in_array($bahan->id, old('bahan_ids', [])) ? 'checked' : '' }}
                    >
                    <label class="form-check-label">
                        {{ $bahan->nama_bahan }}
                    </label>
                </div>
            </div>
        @endforeach
    </div>
    @error('bahan_ids')
        <small class="text-danger">{{ $message }}</small>
    @enderror
</div>


    {{-- STATUS --}}
    <div class="form-check mb-2">
        <input type="checkbox"
               name="status"
               class="form-check-input"
               id="status"
               {{ old('status', true) ? 'checked' : '' }}>
        <label class="form-check-label" for="status">Aktif</label>
    </div>

    {{-- FEATURED --}}
    <div class="form-check mb-3">
        <input type="checkbox"
               name="is_featured"
               class="form-check-input"
               id="is_featured"
               {{ old('is_featured') ? 'checked' : '' }}>
        <label class="form-check-label" for="is_featured">Featured</label>
    </div>

    {{-- GAMBAR --}}
    <div class="mb-3">
        <label class="form-label">Gambar</label>
        <input type="file"
               name="gambar"
               class="form-control"
               accept="image/*"
               onchange="previewImage(event)"
               required>
        <img id="preview"
             style="max-width:150px; margin-top:10px; display:none;">
        @error('gambar')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

    {{-- ACTION --}}
    <button class="btn btn-primary">Simpan</button>
    <a href="{{ route('admin.products.index') }}"
       class="btn btn-secondary">
        Kembali
    </a>
</form>

<script>
function previewImage(event) {
    const preview = document.getElementById('preview');
    preview.src = URL.createObjectURL(event.target.files[0]);
    preview.style.display = 'block';
}
</script>
@endsection