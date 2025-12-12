@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h2 class="mb-4">Daftar Level</h2>

    <a href="{{ route('admin.level.create') }}" class="btn btn-success mb-3">
        + Tambah Level Baru
    </a>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Level</th>
                <th>Urutan</th>
                <th>Jumlah Huruf</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($levels as $level)
                <tr>
                    <td>{{ $level->id }}</td>
                    <td>{{ $level->name }}</td>
                    <td>{{ $level->order }}</td>
                    <td>
                        <a href="{{ route('admin.level.edit', $level->id) }}" 
                           class="btn btn-primary btn-sm">
                            Edit Level
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection
