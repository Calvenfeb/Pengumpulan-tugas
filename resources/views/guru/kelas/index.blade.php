@extends('layouts.master')

@section('title', 'Kelola Kelas')

@section('content')

<div class="row">
    <div class="col-12">
        <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3 d-flex justify-content-between align-items-center px-4">
                    <h6 class="text-white text-capitalize mb-0">Daftar Kelas Anda</h6>
                </div>
            </div>
            
            <div class="card-body px-4 pb-4 mt-3">
                @if(session('success'))
                    <div class="alert alert-success text-white alert-dismissible fade show" role="alert">
                        <span class="alert-icon align-middle"><i class="material-symbols-rounded">check_circle</i></span>
                        <span class="alert-text"><strong>Berhasil!</strong> {{ session('success') }}</span>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                <div class="row mt-4">
                    @forelse($kelasList as $kelas)
                        <div class="col-xl-4 col-md-6 mb-4">
                            <div class="card h-100 shadow-sm border border-light">
                                <div class="card-header pb-0 p-3 bg-light">
                                    <div class="d-flex justify-content-between">
                                        <h5 class="mb-0 text-dark font-weight-bolder">{{ $kelas->nama_kelas }}</h5>
                                        <form action="{{ route('guru.kelas.destroy', $kelas->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kelas ini secara permanen?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-link text-danger text-gradient px-1 mb-0" title="Hapus Kelas">
                                                <i class="material-symbols-rounded">delete</i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                <div class="card-body p-3">
                                    <div class="alert alert-info text-white text-center mb-4 py-2" role="alert" style="cursor: pointer;" onclick="navigator.clipboard.writeText('{{ $kelas->kode_kelas }}'); alert('Kode disalin!');" title="Klik untuk menyalin">
                                        <span class="text-xs text-uppercase font-weight-bold d-block mb-1">Kode Gabung:</span>
                                        <span class="text-lg font-weight-bolder" style="letter-spacing: 2px;">{{ $kelas->kode_kelas }} <i class="material-symbols-rounded text-sm ms-1">content_copy</i></span>
                                    </div>
                                    <h6 class="text-sm">Murid yang bergabung ({{ $kelas->siswas->count() }}):</h6>
                                    <ul class="list-group list-group-flush" style="max-height: 150px; overflow-y: auto;">
                                        @forelse($kelas->siswas as $siswa)
                                            <li class="list-group-item px-0 py-2 text-sm border-0 d-flex align-items-center">
                                                <div class="icon icon-shape icon-xs rounded-circle bg-gradient-dark text-center me-2 d-flex align-items-center justify-content-center">
                                                    <i class="material-symbols-rounded text-white opacity-10" style="font-size: 14px;">person</i>
                                                </div>
                                                {{ $siswa->name }}
                                            </li>
                                        @empty
                                            <li class="list-group-item px-0 py-2 text-sm text-muted border-0">
                                                Belum ada murid.
                                            </li>
                                        @endforelse
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 mt-3">
                            <div class="card text-center py-5 border-dashed bg-transparent border-2 shadow-none border-secondary">
                                <div class="card-body">
                                    <div class="icon icon-shape bg-gradient-secondary shadow-secondary text-center border-radius-md mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
                                        <i class="material-symbols-rounded opacity-10" style="font-size: 28px; color: white;">meeting_room</i>
                                    </div>
                                    <h5 class="mt-2 text-secondary">Belum ada kelas</h5>
                                    <p class="text-xs text-muted mb-0">Buat mata pelajaran baru untuk otomatis membuat kelas, lalu bagikan kode kelasnya.</p>
                                </div>
                            </div>
                        </div>
                    @endforelse
                </div>

            </div>
        </div>
    </div>
</div>

@endsection
