@extends('layouts.master')

@section('title', 'Dashboard Siswa')

@section('content')
    <h4>Kelas Saya</h4>

    <div class="row">
        @forelse($mapels as $mapel)
            <div class="col-md-4">
                <div class="card mb-3">
                    <div class="card-body">
                        <h6>{{ $mapel->nama }}</h6>
                        <p class="text-muted mb-2">
                            Total tugas kamu: <strong>{{ $mapel->total_tugas }}</strong>
                        </p>

                        <a href="{{ route('siswa.mapel.show', $mapel->id) }}" class="btn btn-sm btn-primary">
                            Lihat Tugas
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">
                    Belum ada mapel yang punya tugas.
                </div>
            </div>
        @endforelse
    </div>
@endsection