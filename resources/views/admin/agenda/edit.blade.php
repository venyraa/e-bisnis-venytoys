@extends('layouts.app')

@section('title','Tambah Agenda')

@section('content')

<form method="POST" action="{{ route('admin.agenda.update', $agenda) }}" enctype="multipart/form-data">
@csrf
@method('PUT')

<input name="judul" value="{{ $agenda->judul }}"  class="form-control mb-2">

<textarea name="deskripsi" class="form-control mb-2">{{ $agenda->deskripsi }}</textarea>

<input type="date" name="tanggal" class="form-control mb-2">

<input type="file" name="foto" class="form-control mb-2">

<select name="status" class="form-control mb-2">
    <option value="aktif">Aktif</option>
    <option value="nonaktif">Nonaktif</option>
</select>

<button class="btn btn-success">Simpan</button>

</form>

@endsection
