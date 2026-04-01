@extends('layouts.app')

@section('content')

<h3>Edit Kategori</h3>

<form action="/kategori/{{ $data->id }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="nama_kategori" value="{{ $data->nama_kategori }}">

    <button type="submit" style="color: green">Update</button>
</form>

<a href="/kategori">Kembali</a>

@endsection