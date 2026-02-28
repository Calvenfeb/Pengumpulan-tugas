@extends('layouts.master')

@section('title', 'Dashboard Siswa')

@section('content')

<div class="row">
    <!-- Tugas Terbuat (Total) -->
    <div class="col-xl-4 col-sm-6 mb-xl-0 mb-4">
        <div class="card">
            <div class="card-header p-3 pt-2">
                <div class="icon icon-lg icon-shape bg-gradient-info shadow-info text-center border-radius-xl mt-n4 position-absolute">
                    <i class="material-symbols-rounded opacity-10">assignment</i>
                </div>
                <div class="text-end pt-1">
                    <p class="text-sm mb-0 text-capitalize">Total Tugas Anda</p>
                    <h4 class="mb-0">{{ $totalTugas }}</h4>
                </div>
            </div>
            <hr class="dark horizontal my-0">
            <div class="card-footer p-3">
                <p class="mb-0"><span class="text-info text-sm font-weight-bolder">Tugas Aktif</span> di kelasmu</p>
            </div>
        </div>
    </div>

    <!-- Tugas Selesai -->
    <div class="col-xl-4 col-sm-6 mb-xl-0 mb-4">
        <div class="card">
            <div class="card-header p-3 pt-2">
                <div class="icon icon-lg icon-shape bg-gradient-success shadow-success text-center border-radius-xl mt-n4 position-absolute">
                    <i class="material-symbols-rounded opacity-10">check_circle</i>
                </div>
                <div class="text-end pt-1">
                    <p class="text-sm mb-0 text-capitalize">Selesai Dikerjakan</p>
                    <h4 class="mb-0 text-success">{{ $selesai }}</h4>
                </div>
            </div>
            <hr class="dark horizontal my-0">
            <div class="card-footer p-3">
                <p class="mb-0"><span class="text-success text-sm font-weight-bolder">Lulus</span> dan telah dinilai</p>
            </div>
        </div>
    </div>

    <!-- Tugas Belum Selesai -->
    <div class="col-xl-4 col-sm-6 mb-xl-0 mb-4">
        <div class="card">
            <div class="card-header p-3 pt-2">
                <div class="icon icon-lg icon-shape bg-gradient-danger shadow-danger text-center border-radius-xl mt-n4 position-absolute">
                    <i class="material-symbols-rounded opacity-10">pending_actions</i>
                </div>
                <div class="text-end pt-1">
                    <p class="text-sm mb-0 text-capitalize">Belum Selesai</p>
                    <h4 class="mb-0 text-danger">{{ $belum }}</h4>
                </div>
            </div>
            <hr class="dark horizontal my-0">
            <div class="card-footer p-3">
                <p class="mb-0"><span class="text-danger text-sm font-weight-bolder">Segera kerjakan</span> tugas yang tersisa</p>
            </div>
        </div>
    </div>
</div>

<div class="row mt-5">
    <div class="col-12">
        <div class="card shadow-lg bg-gradient-primary">
            <div class="card-body p-4 position-relative">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <h3 class="text-white mb-2">Semangat Belajar!</h3>
                        <p class="text-white opacity-8 mb-4">
                            Kamu dapat melihat semua daftar tugas yang diberikan oleh guru dari menu Log Tugas. Pastikan tidak ada tugas yang terlewat!
                        </p>
                        <a href="{{ route('log-tugas.index') }}" class="btn btn-white btn-lg mb-0 text-dark font-weight-bold shadow-md">
                            <i class="material-symbols-rounded me-2">menu_book</i> Lihat Daftar Tugas
                        </a>
                    </div>
                    <div class="col-lg-4 text-center mt-4 mt-lg-0">
                        <div class="icon icon-xxl icon-shape rounded-circle bg-white text-primary shadow-sm d-flex align-items-center justify-content-center m-auto" style="width: 120px; height: 120px;">
                            <i class="material-symbols-rounded" style="font-size: 64px;">emoji_objects</i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection