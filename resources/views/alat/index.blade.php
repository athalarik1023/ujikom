@extends('layouts.app')

@section('content')

<h3>Alat</h3>

<form action="/alat" method="POST">
    @csrf

    <input type="text" name="nama_alat">

    <select name="id_kategori">
        @foreach($kategori as $k)
            <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
        @endforeach
    </select>

    <input type="text" name="deskripsi">

    <select name="kondisi">
        <option value="baik">baik</option>
        <option value="rusak">rusak</option>
    </select>

    <select name="status">
        <option value="tersedia">tersedia</option>
        <option value="dipinjam">dipinjam</option>
    </select>

    <button type="submit" style="color: blue">Tambah</button>
</form>

<hr>

@foreach ($data as $d)
    <p>{{ $d->nama_alat }} - {{ $d->status }}</p>

    <form action="/alat/{{ $d->id }}" method="POST">
        @csrf
        @method('DELETE')
        <button style="color: red">Hapus</button>
    </form>
@endforeach

@endsection