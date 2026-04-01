@extends('layouts.app')

@section('content')

<h3>Kategori</h3>

<a href="/kategori/create" style="color: blue">+ Tambah Kategori</a>

<table border="1" cellpadding="10">
    <tr>
        <th>Nama Kategori</th>
        <th>Aksi</th>
    </tr>

    @foreach ($data as $d)
    <tr>
        <td>{{ $d->nama_kategori }}</td>
        <td>
            <a href="/kategori/{{ $d->id }}/edit" style="color: green">Edit</a>

            <form action="/kategori/{{ $d->id }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button style="color:red">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

@endsection