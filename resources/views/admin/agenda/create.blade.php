@extends('layouts.app')

@section('title','Tambah Agenda')

@section('content')

<form method="POST" action="{{ route('admin.agenda.store') }}" enctype="multipart/form-data">
@csrf

<input name="judul" class="form-control mb-2" placeholder="Judul">

<textarea name="deskripsi" class="form-control mb-2" placeholder="Deskripsi"></textarea>

<input type="date" name="tanggal" class="form-control mb-2">

<input type="file" name="foto" class="form-control mb-2">

<select name="status" class="form-control mb-2">
    <option value="aktif">Aktif</option>
    <option value="nonaktif">Nonaktif</option>
</select>

<button class="btn btn-success">Simpan</button>

</form>

@endsection
