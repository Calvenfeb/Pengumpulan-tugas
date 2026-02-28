@extends('layouts.master')

@section('title', 'Selamat Datang di Klassroom')

@section('content')
    <div class="container py-5">
        <div class="row align-items-center">
            <div class="col-md-6 mb-4">
                <h1 class="fw-bold">
                    Selamat Datang di <span class="text-primary">Klassroom</span> 🎓
                </h1>
                <p class="text-muted mt-3">
                    Platform pembelajaran online untuk guru & siswa.
                    Guru bisa memberi tugas, siswa bisa mengumpulkan tugas per mapel per kelas.
                </p>

                <div class="d-flex gap-2 mt-4 flex-wrap">
                    <a href="{{ route('login.siswa') }}" class="btn btn-primary">
                        Login Siswa
                    </a>
                    <a href="{{ route('login.guru') }}" class="btn btn-success">
                        Login Guru
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-outline-secondary">
                        Daftar Akun
                    </a>
            </div>
        </div>

        <div class="col-md-6 text-center">
            <img src="https://illustrations.popsy.co/white/studying.svg" alt="Belajar Online" class="img-fluid"
                style="max-height: 300px">
        </div>
    </div>

    <hr class="my-5">

    <div class="row text-center">
        <div class="col-md-4 mb-3">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5>📚 Untuk Siswa</h5>
                    <p class="text-muted">
                        Lihat kelas & mapel, kumpulkan tugas, dan pantau progres kamu.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5>🧑‍🏫 Untuk Guru</h5>
                    <p class="text-muted">
                        Buat kelas, tambah mapel, dan beri tugas ke siswa.
                    </p>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-3">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5>⚡ Simpel & Cepat</h5>
                    <p class="text-muted">
                        Semua tugas terorganisir per kelas & mapel.
                    </p>
                </div>
            </div>
        </div>
    </div>
    </div>
@endsection
