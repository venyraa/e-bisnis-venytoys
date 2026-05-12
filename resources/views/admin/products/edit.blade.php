@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
<div class="container">
    <h4 class="mb-4">Edit Produk</h4>

    <form action="{{ route('admin.products.update', $product->id) }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Nama Produk --}}
        <div class="mb-3">
            <label class="form-label">Nama Produk</label>
            <input type="text"
                   name="nama_produk"
                   class="form-control"
                   value="{{ old('nama_produk', $product->nama_produk) }}">
            @error('nama_produk')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Deskripsi --}}
        <div class="mb-3">
            <label class="form-label">Deskripsi</label>
            <textarea name="deskripsi"
                      class="form-control"
                      rows="4">{{ old('deskripsi', $product->deskripsi) }}</textarea>
            @error('deskripsi')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Harga --}}
        <div class="mb-3">
            <label class="form-label">Harga</label>
            <input type="number"
                   name="harga"
                   class="form-control"
                   value="{{ old('harga', $product->harga) }}">
            @error('harga')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Ukuran --}}
        <div class="mb-3">
            <label class="form-label">Ukuran</label>
            <input type="text"
                   name="ukuran"
                   class="form-control"
                   value="{{ old('ukuran', $product->ukuran) }}">
            @error('ukuran')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Kategori --}}
        <div class="mb-3">
            <label class="form-label">Kategori Boneka</label>
            <select name="kategori_id" class="form-select">
                <option value="">-- Pilih Kategori --</option>
                @foreach($kategoris as $kategori)
                    <option value="{{ $kategori->id }}"
                        {{ old('kategori_id', $product->kategori_id) == $kategori->id ? 'selected' : '' }}>
                        {{ $kategori->nama_kategori }}
                    </option>
                @endforeach
            </select>
            @error('kategori_id')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- ✅ BAHAN --}}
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
                            {{ in_array(
                                $bahan->id,
                                old(
                                    'bahan_ids',
                                    $product->bahans->pluck('id')->toArray()
                                )
                            ) ? 'checked' : '' }}
                        >
                        <label class="form-check-label">
                            {{ $bahan->nama_bahan }}
                        </label>
                    </div>
                </div>
            @endforeach
        </div>
    </div>


        {{-- Status --}}
        <div class="mb-3 form-check">
            <input type="hidden" name="status" value="0">
            <input type="checkbox"
                   class="form-check-input"
                   name="status"
                   value="1"
                   {{ old('status', $product->status) ? 'checked' : '' }}>
            <label class="form-check-label">Aktif</label>
        </div>

        {{-- Featured --}}
        <div class="mb-3 form-check">
            <input type="hidden" name="is_featured" value="0">
            <input type="checkbox"
                   class="form-check-input"
                   name="is_featured"
                   value="1"
                   {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}>
            <label class="form-check-label">Featured</label>
        </div>

        {{-- Gambar --}}
        <div class="mb-3">
            <label class="form-label">Gambar Produk</label>
            <input type="file"
                   name="gambar"
                   class="form-control"
                   onchange="previewImage(event)">

            <img id="preview"
                 src="{{ $product->gambar ? asset('storage/'.$product->gambar) : '' }}"
                 style="max-width:150px;margin-top:10px;{{ $product->gambar ? '' : 'display:none;' }}">
            @error('gambar')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Button --}}
        <button class="btn btn-primary">Simpan Perubahan</button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </form>
</div>

<script>
function previewImage(event) {
    const img = document.getElementById('preview');
    img.src = URL.createObjectURL(event.target.files[0]);
    img.style.display = 'block';
}
</script>
@endsection
