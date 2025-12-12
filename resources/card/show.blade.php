@extends('layouts.app')

@section('content')
    <h2>QR untuk Level {{ $card->level_id }}</h2>

    <div>
        {!! $qr !!}
    </div>

    <p>URL: {{ $url }}</p>
    <p>UUID: {{ $card->uuid }}</p>

@endsection