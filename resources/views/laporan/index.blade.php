@extends('layouts.app')

@section('content')

<h3>Laporan Peminjaman</h3>
<button type="submit" onclick="windows.print()">Print</button>

<table border="1">
    <tr>
        <th>Nama</th>
        <th>Alat</th>
        <th>tanggal</th>
        <th>status</th>
    </tr>
    @foreach ($data as $d)
    <tr>
        <td>{{$d->nama_peminjam }}</td>
        <td>{{ $d->nama_alat }}</td>
        <td>{{ $d->tgl_pinjam }}</td>
        <td>{{ $d->status }}</td>
    </tr>
    @endforeach
</table>
@endsection