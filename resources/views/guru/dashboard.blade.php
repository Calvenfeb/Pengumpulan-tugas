@extends('layouts.master')

@section('title', 'Dashboard Guru')

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="card bg-gradient-dark shadow-dark border-radius-lg p-4">
            <h3 class="text-white mb-0">Mata Pelajaran</h3>
            <p class="text-white opacity-8 mb-0">Berikut adalah daftar mata pelajaran yang Anda ajarkan.</p>
        </div>
    </div>
</div>

<div class="row">
    @forelse($mapels as $mapel)
        <div class="col-xl-4 col-sm-6 mb-4">
            <div class="card h-100 mt-3">
                <div class="card-header p-3 pt-2">
                    <div class="icon icon-lg icon-shape bg-gradient-primary shadow-primary text-center border-radius-xl mt-n4 position-absolute">
                        <i class="material-symbols-rounded opacity-10">menu_book</i>
                    </div>
                    <div class="text-end pt-1">
                        <p class="text-sm mb-0 text-capitalize">Mata Pelajaran</p>
                        <h5 class="mb-0">{{ $mapel->nama }}</h5>
                    </div>
                </div>
                <div class="card-body p-3">
                    <hr class="dark horizontal my-2">
                    <div class="d-flex align-items-center justify-content-between mt-3">
                        <p class="mb-0 text-sm opacity-8">Kelola kelas secara efisien.</p>
                        <a href="#" class="btn btn-outline-primary btn-sm mb-0">Lihat Tugas</a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 mt-3">
            <div class="card text-center py-5">
                <div class="card-body">
                    <div class="icon icon-shape bg-gradient-secondary shadow-secondary text-center border-radius-md mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 64px; height: 64px;">
                        <i class="material-symbols-rounded opacity-10" style="font-size: 32px; color: white;">folder_off</i>
                    </div>
                    <h5 class="mt-3">Belum punya mata pelajaran</h5>
                    <p class="text-muted">Anda belum ditugaskan untuk mengajar mata pelajaran apapun saat ini.</p>
                </div>
            </div>
        </div>
    @endforelse
</div>
@endsection