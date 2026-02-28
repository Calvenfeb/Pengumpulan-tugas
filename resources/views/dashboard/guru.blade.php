@extends('layouts.master')

@section('title', 'Dashboard Guru')

@section('content')

<div class="row mb-5">
    <div class="col-xl-4 col-sm-6 mb-xl-0 mb-4">
        <div class="card">
            <div class="card-header p-3 pt-2">
                <div class="icon icon-lg icon-shape bg-gradient-info shadow-info text-center border-radius-xl mt-n4 position-absolute">
                    <i class="material-symbols-rounded opacity-10">assignment</i>
                </div>
                <div class="text-end pt-1">
                    <p class="text-sm mb-0 text-capitalize">Total Tugas Log</p>
                    <h4 class="mb-0">{{ $totalTugas }}</h4>
                </div>
            </div>
            <hr class="dark horizontal my-0">
            <div class="card-footer p-3">
                <p class="mb-0"><span class="text-info text-sm font-weight-bolder">Menunggu aksi</span> atur tugas dengan cermat</p>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-sm-6 mb-xl-0 mb-4">
        <div class="card">
            <div class="card-header p-3 pt-2">
                <div class="icon icon-lg icon-shape bg-gradient-success shadow-success text-center border-radius-xl mt-n4 position-absolute">
                    <i class="material-symbols-rounded opacity-10">check_circle</i>
                </div>
                <div class="text-end pt-1">
                    <p class="text-sm mb-0 text-capitalize">Tugas Selesai</p>
                    <h4 class="mb-0 text-success">{{ $selesai }}</h4>
                </div>
            </div>
            <hr class="dark horizontal my-0">
            <div class="card-footer p-3">
                <p class="mb-0"><span class="text-success text-sm font-weight-bolder">Telah diaprove</span> dan diselesaikan dengan baik</p>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-sm-6 mb-xl-0 mb-4">
        <div class="card">
            <div class="card-header p-3 pt-2">
                <div class="icon icon-lg icon-shape bg-gradient-warning shadow-warning text-center border-radius-xl mt-n4 position-absolute">
                    <i class="material-symbols-rounded opacity-10">pending_actions</i>
                </div>
                <div class="text-end pt-1">
                    <p class="text-sm mb-0 text-capitalize">Tugas Belum Selesai</p>
                    <h4 class="mb-0 text-warning">{{ $belum }}</h4>
                </div>
            </div>
            <hr class="dark horizontal my-0">
            <div class="card-footer p-3">
                <p class="mb-0"><span class="text-warning text-sm font-weight-bolder">Perlu tindak lanjut</span> atau konfirmasi dari siswa</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 mt-3">
        <div class="card shadow-lg bg-gradient-dark">
            <div class="card-body p-4 position-relative">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <h3 class="text-white mb-2">Selamat Datang Cikgu!</h3>
                        <p class="text-white opacity-8 mb-4">
                            Pantau semua log pengumpulan tugas, filter berdasarkan status, 
                            dan kelola perkembangan belajar siswa secara efisien langsung dari dashboard ini.
                        </p>
                        <a href="{{ route('log-tugas.index') }}" class="btn btn-white btn-lg mb-0 text-dark font-weight-bold shadow-md">
                            <i class="material-symbols-rounded me-2">manage_search</i> Kelola Log Tugas
                        </a>
                    </div>
                    <div class="col-lg-4 text-center mt-4 mt-lg-0">
                        <!-- Illustration or large icon -->
                        <div class="icon icon-xxl icon-shape rounded-circle bg-white text-dark shadow-sm d-flex align-items-center justify-content-center m-auto" style="width: 120px; height: 120px;">
                            <i class="material-symbols-rounded" style="font-size: 64px;">school</i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection