@extends('layouts.app')

@section('content')
    <form action="/card/generate" method="POST">
    @csrf
    <label>Pilih Level:</label>
    <select name="level_id">
        @foreach ($levels as $level)
            <option value="{{ $level->id }}">{{ $level->name }}</option>
        @endforeach
    </select>

    <button type="submit">Generate QR</button>
</form>
@endsection
