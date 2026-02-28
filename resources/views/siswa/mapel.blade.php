@extends('layouts.master')

@section('title', 'Mapel')

@section('content')
<h4>{{ $mapel->nama }}</h4>

<div class="card">
    <div class="card-body">
        <h6>Daftar Tugas</h6>

        <ul class="list-group">
            @forelse($mapel->tugas as $tugas)
                <li class="list-group-item d-flex justify-content-between">
                    <span>{{ $tugas->judul }}</span>
                    <a href="#" class="btn btn-sm btn-success">Kumpulkan</a>
                </li>
            @empty
                <li class="list-group-item text-muted">Belum ada tugas</li>
            @endforelse
        </ul>
    </div>
</div>
@endsection