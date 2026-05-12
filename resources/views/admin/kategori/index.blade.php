@extends('layouts.app')
@section('title', 'Kategori Boneka')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0" style="color:var(--pink-dark);">Kategori Boneka</h5>
        <small style="color:var(--text-muted);">Kelola kategori produk</small>
    </div>
    <a href="{{ route('admin.kategori.create') }}" class="btn-vt-primary">
        <i class="bi bi-plus-lg"></i> Tambah Kategori
    </a>
</div>

<div class="vt-card">
    <div class="vt-card-header">
        <i class="bi bi-tag me-1"></i> Daftar Kategori
    </div>
    <div style="overflow-x:auto;">
        <table class="vt-table">
            <thead>
                <tr>
                    <th style="width:60px;">ID</th>
                    <th>Nama Kategori</th>
                    <th style="width:160px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kategoris as $kategori)
                    <tr>
                        <td style="color:var(--text-muted);">{{ $kategori->id }}</td>
                        <td style="font-weight:600;">{{ $kategori->nama_kategori }}</td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.kategori.edit', $kategori->id) }}"
                                   class="btn-vt-edit">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <button class="btn-vt-danger"
                                    style="width:auto; padding:5px 12px;"
                                    onclick="showDeleteModal(
                                        '{{ route('admin.kategori.destroy', $kategori->id) }}',
                                        'Yakin hapus kategori <b>{{ $kategori->nama_kategori }}</b>?'
                                    )">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" style="text-align:center; color:var(--text-muted); padding:24px;">
                            Belum ada kategori boneka.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection