@extends('layouts.app')

@section('content')

<h3>Tambah Kategori</h3>

<form action="/kategori" method="POST">
    @csrf
    
    <input type="text" name="nama_kategori" placeholder="Nama kategori">

    <button type="submit" style="color: blue">Tambah</button>
</form>

<a href="/kategori">Kembali</a>

@endsection