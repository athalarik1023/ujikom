@extends('layouts.app')

@section('content')

<h3>Peminjaman</h3>
<form action="/peminjaman" method="POST">
@csrf
<input type="text" name="nama_peminjam">
<select name="id_alat" id="">
    @foreach($alat as $a)
    <option value="{{ $a->id }}">{{ $a->nama_alat }}</option>
    @endforeach
</select>
<input name="tgl_pinjam" type="date">
<button style="color: blue">Pinjam</button>
@foreach($data as $d)
<p>
    {{ $d->nama_peminjam }} - {{ $d->alat->nama_alat }} - {{ $d->status }}
    @if ($d->status == 'belum kembali')
    <a href="/kembali/{{ $d->id }}">Kembalikan</a>
    @endif
</p>
@endforeach
</form>
@endsection