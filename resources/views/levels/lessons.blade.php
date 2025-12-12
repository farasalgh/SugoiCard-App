@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto py-12">
    <h1 class="text-2xl font-bold mb-8">Level: {{ $level->name }}</h1>
    <ul class="space-y-4">
        @foreach($lessons as $idx => $lesson)
            <li>
                <a
                    href="/training/{{ $level->id }}/{{ $idx }}"
                    class="block p-4 rounded bg-blue-50 hover:bg-blue-100 border border-blue-300 font-semibold"
                >
                    {{ $lesson->title }}
                </a>
            </li>
        @endforeach
    </ul>
</div>
@endsection