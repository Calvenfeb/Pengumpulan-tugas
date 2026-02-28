@extends('layouts.master')

@section('title', 'Tugas Kelas: ' . $kelas->nama_kelas)

@section('content')

<div class="row mb-3">
    <div class="col-12">
        <div class="card bg-gradient-dark shadow-dark">
            <div class="card-body p-4 d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="text-white mb-1">{{ $kelas->nama_kelas }}</h5>
                    <p class="text-white opacity-7 mb-0 text-sm">Guru: {{ $kelas->guru->name ?? '-' }}</p>
                </div>
                <a href="{{ route('siswa.kelas.index') }}" class="btn btn-outline-light btn-sm mb-0">
                    <i class="material-symbols-rounded text-sm me-1">arrow_back</i> Kembali
                </a>
            </div>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success text-white alert-dismissible fade show">
        <span class="alert-icon"><i class="material-symbols-rounded">check_circle</i></span>
        <strong>Berhasil!</strong> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger text-white alert-dismissible fade show">
        <strong>Gagal!</strong> {{ $errors->first() }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row">
    @forelse($logTugas as $item)
        <div class="col-lg-6 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-header pb-0 d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-xs text-muted mb-1">{{ $item->mapel->nama ?? '-' }}</p>
                        <h6 class="mb-0">{{ $item->judul_tugas }}</h6>
                    </div>
                    <span class="badge badge-sm {{ $item->status == 'Selesai' ? 'bg-gradient-success' : 'bg-gradient-warning' }} ms-2">
                        {{ $item->status }}
                    </span>
                </div>
                <div class="card-body pt-2">

                    {{-- Materi dari Guru --}}
                    @if($item->link_tugas || $item->file_tugas)
                        <div class="mb-3">
                            <p class="text-xs font-weight-bold text-uppercase text-muted mb-1">📎 Materi dari Guru</p>
                            <div class="d-flex gap-2 flex-wrap">
                                @if($item->link_tugas)
                                    <a href="{{ $item->link_tugas }}" target="_blank" class="btn btn-sm btn-outline-info py-1 px-2 mb-0">
                                        <i class="material-symbols-rounded text-sm me-1">link</i> Buka Link
                                    </a>
                                @endif
                                @if($item->file_tugas)
                                    <a href="{{ asset('storage/' . $item->file_tugas) }}" target="_blank" class="btn btn-sm btn-outline-success py-1 px-2 mb-0">
                                        <i class="material-symbols-rounded text-sm me-1">download</i> Unduh File
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif

                    <hr class="horizontal dark my-2">

                    {{-- Jika sudah dikumpulkan --}}
                    @if($item->status === 'Selesai' && ($item->file_jawaban || $item->link_jawaban))
                        <div class="alert alert-success text-white py-2 px-3 mb-2">
                            <i class="material-symbols-rounded text-sm me-1">task_alt</i>
                            <strong>Sudah dikumpulkan!</strong>
                            <div class="d-flex gap-2 mt-1 flex-wrap">
                                @if($item->link_jawaban)
                                    <a href="{{ $item->link_jawaban }}" target="_blank" class="btn btn-sm btn-light py-1 px-2 mb-0 text-dark">
                                        <i class="material-symbols-rounded text-sm">link</i> Jawaban Link
                                    </a>
                                @endif
                                @if($item->file_jawaban)
                                    <a href="{{ asset('storage/' . $item->file_jawaban) }}" target="_blank" class="btn btn-sm btn-light py-1 px-2 mb-0 text-dark">
                                        <i class="material-symbols-rounded text-sm">download</i> Unduh Jawaban
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endif

                    {{-- Form Kumpul Tugas --}}
                    <p class="text-xs font-weight-bold text-uppercase text-muted mb-2">
                        📤 {{ $item->status === 'Selesai' ? 'Kumpulkan Ulang' : 'Kumpulkan Tugas' }}
                    </p>
                    <form action="{{ route('siswa.tugas.submit', $item->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-2">
                            <input type="url" name="link_jawaban" class="form-control form-control-sm"
                                placeholder="Link jawaban (Google Docs, Drive, dll)"
                                value="{{ $item->link_jawaban }}">
                        </div>
                        <div class="mb-2">
                            <input type="file" name="file_jawaban" class="form-control form-control-sm"
                                accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.jpg,.jpeg,.png,.zip">
                            <small class="text-muted">Upload file jawaban (PDF, Word, Gambar, dll - maks 10MB)</small>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm w-100 mb-0">
                            <i class="material-symbols-rounded text-sm me-1">upload</i>
                            {{ $item->status === 'Selesai' ? 'Kumpulkan Ulang' : 'Kumpulkan Tugas' }}
                        </button>
                    </form>

                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card text-center py-5 shadow-none border-2 border-secondary bg-transparent">
                <div class="card-body">
                    <i class="material-symbols-rounded d-block mb-2 text-muted" style="font-size:46px; opacity:0.3;">assignment</i>
                    <h5 class="text-secondary">Belum ada tugas</h5>
                    <p class="text-muted text-xs mb-0">Guru belum menambahkan tugas di kelas ini.</p>
                </div>
            </div>
        </div>
    @endforelse
</div>

@endsection
