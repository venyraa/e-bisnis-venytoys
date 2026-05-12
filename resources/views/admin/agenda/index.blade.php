@extends('layouts.app')

@section('title','Agenda Edukasi')

@section('content')

<a href="{{ route('admin.agenda.create') }}" class="btn btn-primary mb-3">
    Tambah Agenda
</a>

<table class="table table-bordered">
<thead>
<tr>
    <th>Judul</th>
    <th>Tanggal</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>
</thead>
<tbody>
@foreach($agendas as $agenda)
<tr>
    <td>{{ $agenda->judul }}</td>
    <td>{{ $agenda->tanggal }}</td>
    <td>{{ $agenda->status }}</td>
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
