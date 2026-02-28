@extends('layouts.master')

@section('title', 'Kelas Saya')

@section('content')

<div class="row">
    <div class="col-lg-12 col-md-12 mb-4">
        <div class="card bg-gradient-dark shadow-dark">
            <div class="card-body p-4">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <h4 class="text-white mb-2">Gabung Kelas via Kode Mapel</h4>
                        <p class="text-white opacity-8 mb-4">
                            Masukkan <strong>Kode Mata Pelajaran</strong> 6 karakter yang diberikan oleh Guru untuk bergabung dengan kelas dan mendapatkan tugas-tugas terbaru.
                        </p>
                        
                        <form action="{{ route('siswa.kelas.join') }}" method="POST" class="d-flex flex-column flex-md-row">
                            @csrf
                            <div class="input-group input-group-outline w-100 w-md-50 me-0 me-md-3 mb-3 mb-md-0 bg-white border-radius-md" style="height: 45px;">
                                <input type="text" name="kode_mapel" class="form-control px-3" placeholder="Kode Mapel (Cth: ABCXYZ)" required style="text-transform: uppercase;" maxlength="6">
                            </div>
                            <button type="submit" class="btn btn-primary bg-white text-dark mb-0 d-flex align-items-center shadow-md border-radius-md" style="height: 45px;">
                                <i class="material-symbols-rounded text-sm me-2">login</i> Gabung
                            </button>
                        </form>
                        
                        @error('kode_mapel')
                            <small class="text-danger mt-2 d-block bg-white p-2 border-radius-sm fw-bold">{{ $message }}</small>
                        @enderror
                    </div>
                    <div class="col-lg-4 text-center mt-4 mt-lg-0">
                        <div class="icon icon-xxl icon-shape rounded-circle bg-white shadow-sm d-flex align-items-center justify-content-center m-auto" style="width: 100px; height: 100px;">
                            <i class="material-symbols-rounded text-dark" style="font-size: 50px;">groups</i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-3">
    <div class="col-12">
        <h6 class="mb-4">Daftar Kelas yang Diikuti</h6>
    </div>

    @forelse($kelasSaya as $kelas)
        <div class="col-xl-4 col-sm-6 mb-4">
            <div class="card shadow-sm border border-light">
                <div class="card-header pb-0 p-3 bg-light">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 text-dark font-weight-bolder">{{ $kelas->nama_kelas }}</h5>
                        <div class="icon icon-sm icon-shape bg-gradient-info text-center border-radius-md">
                            <i class="material-symbols-rounded opacity-10" style="font-size: 16px;">meeting_room</i>
                        </div>
                    </div>
                </div>
                <div class="card-body p-3">
                    <div class="d-flex align-items-center mb-3">
                        <div class="icon icon-shape icon-sm rounded-circle bg-gradient-primary text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="material-symbols-rounded text-white" style="font-size: 14px;">person</i>
                        </div>
                        <p class="mb-0 text-sm font-weight-bold">Wali/Guru: {{ $kelas->guru->name }}</p>
                    </div>
                    
                    <a href="{{ route('siswa.kelas.show', $kelas->id) }}" class="btn btn-outline-primary btn-sm w-100 mb-0">Buka Kelas</a>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card text-center py-5 border-dashed bg-transparent border-2 shadow-none border-secondary">
                <div class="card-body">
                    <div class="icon icon-shape bg-gradient-secondary shadow-secondary text-center border-radius-md mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
                        <i class="material-symbols-rounded opacity-10" style="font-size: 28px; color: white;">hourglass_empty</i>
                    </div>
                    <h5 class="mt-2 text-secondary">Belum ada kelas</h5>
                    <p class="text-xs text-muted mb-0">Kamu belum bergabung di kelas manapun. Masukkan kode guru di atas.</p>
                </div>
            </div>
        </div>
    @endforelse
</div>

@endsection
