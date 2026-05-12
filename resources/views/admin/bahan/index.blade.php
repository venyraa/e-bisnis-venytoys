@extends('layouts.app')
@section('title', 'Data Bahan')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0" style="color:var(--pink-dark);">Data Bahan</h5>
        <small style="color:var(--text-muted);">Kelola bahan pembuatan boneka</small>
    </div>
    <a href="{{ route('admin.bahan.create') }}" class="btn-vt-primary">
        <i class="bi bi-plus-lg"></i> Tambah Bahan
    </a>
</div>

<div class="vt-card">
    <div class="vt-card-header">
        <i class="bi bi-layers me-1"></i> Daftar Bahan
    </div>
    <div style="overflow-x:auto;">
        <table class="vt-table">
            <thead>
                <tr>
                    <th style="width:60px;">ID</th>
                    <th>Nama Bahan</th>
                    <th>Deskripsi</th>
                    <th style="width:160px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bahans as $bahan)
                    <tr>
                        <td style="color:var(--text-muted);">{{ $bahan->id }}</td>
                        <td style="font-weight:600;">{{ $bahan->nama_bahan }}</td>
                        <td style="color:var(--text-muted);">{{ $bahan->deskripsi ?? '-' }}</td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.bahan.edit', $bahan) }}"
                                   class="btn-vt-edit">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form action="{{ route('admin.bahan.destroy', $bahan) }}"
                                      method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                        class="btn-vt-danger"
                                        style="width:auto; padding:5px 12px;"
                                        onclick="return confirm('Yakin hapus bahan ini?')">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align:center; color:var(--text-muted); padding:24px;">
                            Belum ada data bahan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection