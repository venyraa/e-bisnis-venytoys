@extends('layouts.app')

@section('title','Tambah Agenda')

@section('content')

<form method="POST" action="{{ route('admin.agenda.update', $agenda) }}" enctype="multipart/form-data">
@csrf
@method('PUT')

<input name="judul" value="{{ $agenda->judul }}"  class="form-control mb-2">

<textarea name="deskripsi" class="form-control mb-2">{{ $agenda->deskripsi }}</textarea>

<input type="date" name="tanggal" class="form-control mb-2">

@if($agenda->foto)
    <div class="mb-2">
        <img id="current-agenda" src="{{ asset('storage/'.$agenda->foto) }}" style="max-width:200px; display:block; margin-bottom:8px;" />
    </div>
@endif

<input type="file" name="foto" class="form-control mb-2" accept="image/*" onchange="previewAgendaEdit(event)">
<img id="preview-agenda-edit" src="" style="max-width:200px; display:none; margin-top:8px;" />

<button class="btn btn-success">Simpan</button>

<script>
function previewAgendaEdit(event) {
    const preview = document.getElementById('preview-agenda-edit');
    preview.src = URL.createObjectURL(event.target.files[0]);
    preview.style.display = 'block';
}
</script>

</form>

@endsection
