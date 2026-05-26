@extends('layouts.app')

@section('title','Tambah Agenda')

@section('content')

<form method="POST" action="{{ route('admin.agenda.store') }}" enctype="multipart/form-data">
@csrf

<input name="judul" class="form-control mb-2" placeholder="Judul">

<textarea name="deskripsi" class="form-control mb-2" placeholder="Deskripsi"></textarea>

<input type="date" name="tanggal" class="form-control mb-2">

<input type="file" name="foto" class="form-control mb-2" accept="image/*" onchange="previewAgenda(event)">
<img id="preview-agenda" src="" style="max-width:200px; display:none; margin-top:8px;" />

<script>
function previewAgenda(event) {
	const preview = document.getElementById('preview-agenda');
	preview.src = URL.createObjectURL(event.target.files[0]);
	preview.style.display = 'block';
}
</script>

<button class="btn btn-success">Simpan</button>

</form>

@endsection
