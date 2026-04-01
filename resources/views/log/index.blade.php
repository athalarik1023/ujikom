@extends('layouts.app')

@section('content')

<h3>Log Aktivitas</h3>

@foreach ($data as $d)
<p>{{ $d->aktivitas }} - {{ $d->create_at }}</p>
@endforeach
@endsection