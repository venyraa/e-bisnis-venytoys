@extends('layouts.app')

@section('title','Agenda Edukasi')

@section('content')

<a href="{{ route('admin.agenda.create') }}" class="btn btn-primary mb-3">
    Tambah Agenda
</a>

<table class="table table-bordered">
<thead>
<tr>
    <th>Foto</th>
    <th>Judul</th>
    <th>Deskripsi</th>
    <th>Tanggal</th>
    <th>Aksi</th>
</tr>
</thead>
<tbody>
@foreach($agendas as $agenda)
<tr>
    <td style="width:120px;">
        @if($agenda->foto)
            <img src="{{ asset('storage/'.$agenda->foto) }}" alt="" style="width:100px;height:60px;object-fit:cover;">
        @endif
    </td>
    <td>{{ $agenda->judul }}</td>
    <td>{{ \Illuminate\Support\Str::limit($agenda->deskripsi, 80) }}</td>
    <td>{{ $agenda->tanggal }}</td>
    <td>
        <a href="{{ route('admin.agenda.edit',$agenda) }}" class="btn btn-warning btn-sm">
            Edit
        </a>

        <form action="{{ route('admin.agenda.destroy',$agenda) }}" method="POST" class="d-inline">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger btn-sm">Hapus</button>
        </form>
    </td>
</tr>
@endforeach
</tbody>
</table>

@endsection
