@extends('layouts.master')

@section('title', $mapel->nama)

@section('content')

<div class="row">
    <div class="col-12">
        <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="bg-gradient-info shadow-info border-radius-lg pt-4 pb-3 d-flex justify-content-between align-items-center px-4">
                    <div>
                        <h6 class="text-white text-capitalize mb-0">
                            <i class="material-symbols-rounded align-middle me-1" style="font-size: 18px;">menu_book</i>
                            {{ $mapel->nama }}
                        </h6>
                        <small class="text-white opacity-7">Kelas: {{ $mapel->kelas->nama_kelas ?? '-' }}</small>
                    </div>
                    <a href="{{ route('mapel.index') }}" class="btn btn-outline-light btn-sm mb-0 d-flex align-items-center">
                        <i class="material-symbols-rounded me-1" style="font-size: 16px;">arrow_back</i> Kembali
                    </a>
                </div>
            </div>

            <div class="card-body px-4 pb-4 mt-3">

                @if(session('success'))
                    <div class="alert alert-success text-white alert-dismissible fade show">
                        <span class="alert-icon"><i class="material-symbols-rounded">check_circle</i></span>
                        <span class="alert-text"><strong>Berhasil!</strong> {{ session('success') }}</span>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"><span>&times;</span></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger text-white alert-dismissible fade show">
                        <span class="alert-icon"><i class="material-symbols-rounded">error</i></span>
                        <span class="alert-text"><strong>Gagal!</strong> {{ $errors->first() }}</span>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"><span>&times;</span></button>
                    </div>
                @endif

                {{-- FORM TAMBAH TUGAS --}}
                <div class="card bg-gray-100 mb-4">
                    <div class="card-body p-3">
                        <h6 class="mb-3">Tambah Tugas Baru</h6>
                        <form action="{{ route('log-tugas.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="mapel_id" value="{{ $mapel->id }}">
                            <div class="row g-2 mb-2">
                                <div class="col-md-5">
                                    <div class="input-group input-group-outline">
                                        <input type="text" name="judul_tugas" class="form-control" placeholder="Judul tugas..." required autocomplete="off">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="input-group input-group-outline">
                                        <input type="url" name="link_tugas" class="form-control" placeholder="Link dokumen (opsional)">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <select name="status" class="form-control">
                                        <option value="Belum">Belum</option>
                                        <option value="Selesai">Selesai</option>
                                    </select>
                                </div>
                                <div class="col-md-1 d-flex align-items-center">
                                    <button type="submit" class="btn bg-gradient-dark mb-0 w-100">
                                        <i class="material-symbols-rounded">add</i>
                                    </button>
                                </div>
                            </div>
                            <div class="row g-2">
                                <div class="col-md-11">
                                    <label class="form-label text-xs text-uppercase font-weight-bold mb-1">Upload File (PDF, Word, Excel, Gambar - maks 10MB)</label>
                                    <input type="file" name="file_tugas" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.jpg,.jpeg,.png,.zip">
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                {{-- TABEL LOG TUGAS --}}
                <div class="table-responsive">
                    <table class="table align-items-center mb-0">
                        <thead>
                            <tr>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">No</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Siswa</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Judul Tugas</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Link / File</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Status</th>
                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($logTugas as $i => $item)
                                <tr>
                                    <td class="text-sm px-3">{{ $i + 1 }}</td>
                                    <td class="text-sm">{{ $item->siswa->name ?? '-' }}</td>
                                    <td class="text-sm font-weight-bold">{{ $item->judul_tugas }}</td>
                                    <td>
                                        @if($item->link_tugas)
                                            <a href="{{ $item->link_tugas }}" target="_blank" class="btn btn-sm btn-outline-info py-1 px-2 mb-1">
                                                <i class="material-symbols-rounded text-sm me-1">link</i> Link
                                            </a>
                                        @endif
                                        @if($item->file_tugas)
                                            <a href="{{ asset('storage/' . $item->file_tugas) }}" target="_blank" class="btn btn-sm btn-outline-success py-1 px-2 mb-1">
                                                <i class="material-symbols-rounded text-sm me-1">download</i> File
                                            </a>
                                        @endif
                                        @if(!$item->link_tugas && !$item->file_tugas)
                                            <span class="text-muted text-xs">-</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <span class="badge badge-sm {{ $item->status == 'Selesai' ? 'bg-gradient-success' : 'bg-gradient-warning' }}">
                                            {{ $item->status }}
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-info mb-0 py-1 px-2" data-bs-toggle="modal" data-bs-target="#editLog{{ $item->id }}">
                                            <i class="material-symbols-rounded text-sm">edit</i>
                                        </button>
                                        <form action="{{ route('log-tugas.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus tugas ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger mb-0 py-1 px-2">
                                                <i class="material-symbols-rounded text-sm">delete</i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>

                                {{-- Modal Edit --}}
                                <div class="modal fade" id="editLog{{ $item->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <form action="{{ route('log-tugas.update', $item->id) }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="mapel_id" value="{{ $mapel->id }}">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Tugas - {{ $item->siswa->name ?? '' }}</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <label class="form-label text-xs font-weight-bold text-uppercase">Judul Tugas</label>
                                                    <div class="input-group input-group-outline mb-3">
                                                        <input type="text" name="judul_tugas" class="form-control" value="{{ $item->judul_tugas }}" required>
                                                    </div>
                                                    <label class="form-label text-xs font-weight-bold text-uppercase">Link Dokumen</label>
                                                    <div class="input-group input-group-outline mb-3">
                                                        <input type="url" name="link_tugas" class="form-control" value="{{ $item->link_tugas }}" placeholder="https://...">
                                                    </div>
                                                    <label class="form-label text-xs font-weight-bold text-uppercase">Upload File Baru</label>
                                                    <div class="mb-3">
                                                        <input type="file" name="file_tugas" class="form-control" accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.jpg,.jpeg,.png,.zip">
                                                        @if($item->file_tugas)
                                                            <small class="text-muted">File saat ini: <a href="{{ asset('storage/' . $item->file_tugas) }}" target="_blank">Lihat File</a></small>
                                                        @endif
                                                    </div>
                                                    <label class="form-label text-xs font-weight-bold text-uppercase">Status</label>
                                                    <select name="status" class="form-control">
                                                        <option value="Selesai" {{ $item->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                                        <option value="Belum" {{ $item->status == 'Belum' ? 'selected' : '' }}>Belum</option>
                                                    </select>
                                                </div>
                                                <div class="modal-footer">
                                                    <button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                                                    <button class="btn btn-primary btn-sm">Update</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        <i class="material-symbols-rounded d-block mb-2" style="font-size: 40px; opacity: 0.3;">assignment</i>
                                        Belum ada tugas. Tambahkan tugas baru di atas.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>

@endsection
