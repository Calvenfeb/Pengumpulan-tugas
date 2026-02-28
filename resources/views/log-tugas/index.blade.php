@extends('layouts.master')

@section('title', 'Log Tugas')

@section('content')

<div class="card">
    <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
        <div class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3 d-flex justify-content-between align-items-center px-4">
            <h6 class="text-white text-capitalize mb-0">Manajemen Log Tugas</h6>
            @if(in_array(auth()->user()->role, ['admin','guru']))
                <button class="btn btn-primary bg-white text-dark mb-0 mt-2 mt-md-0 d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#createModal">
                    <i class="material-symbols-rounded text-sm me-1">add_task</i> Tambah Tugas
                </button>
            @endif
        </div>
    </div>

    <div class="card-body px-4 pb-4">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show text-white" role="alert">
                <span class="alert-icon align-middle"><i class="material-symbols-rounded">check_circle</i></span>
                <span class="alert-text"><strong>Berhasil!</strong> {{ session('success') }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show text-white" role="alert">
                <span class="alert-icon align-middle"><i class="material-symbols-rounded">error</i></span>
                <span class="alert-text"><strong>Gagal!</strong> {{ $errors->first() }}</span>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        {{-- FILTER --}}
        <form method="GET" action="{{ route('log-tugas.index') }}" class="row g-2 mb-3">
            <div class="col-md-4">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                    placeholder="Cari judul tugas...">
            </div>

            <div class="col-md-3">
                <select name="mapel_id" class="form-control">
                    <option value="">-- Semua Mapel --</option>
                    @foreach($mapels as $mapel)
                        <option value="{{ $mapel->id }}" {{ request('mapel_id') == $mapel->id ? 'selected' : '' }}>
                            {{ $mapel->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <select name="status" class="form-control">
                    <option value="">-- Semua Status --</option>
                    <option value="Selesai" {{ request('status') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="Belum" {{ request('status') == 'Belum' ? 'selected' : '' }}>Belum</option>
                </select>
            </div>

            <div class="col-md-2 d-flex gap-2">
                <button class="btn btn-primary w-100">Filter</button>
                <a href="{{ route('log-tugas.index') }}" class="btn btn-secondary w-100">Reset</a>
            </div>
        </form>

        {{-- TABLE --}}
        <div class="table-responsive">
            <table class="table align-items-center mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Mapel</th>
                        <th>Judul Tugas</th>
                        <th>Link/Docs</th>
                        <th>Siswa</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($logTugas as $item)
                        <tr>
                            <td>{{ $loop->iteration + $logTugas->firstItem() - 1 }}</td>
                            <td>{{ $item->mapel->nama ?? '-' }}</td>
                            <td>{{ $item->judul_tugas }}</td>
                            <td>
                                @if($item->link_tugas)
                                    <a href="{{ $item->link_tugas }}" target="_blank" class="btn btn-sm btn-outline-info mb-0 py-1 px-2 d-inline-flex align-items-center">
                                        <i class="material-symbols-rounded text-sm me-1">link</i> Buka
                                    </a>
                                @else
                                    <span class="text-xs text-muted">-</span>
                                @endif
                            </td>
                            <td>{{ $item->siswa->name ?? '-' }}</td>
                            <td>
                                <span class="badge {{ $item->status == 'Selesai' ? 'bg-success' : 'bg-warning' }}">
                                    {{ $item->status }}
                                </span>
                            </td>
                            <td class="text-center">

                                @if(in_array(auth()->user()->role, ['admin','guru']))
                                    <button class="btn btn-sm btn-info" data-bs-toggle="modal"
                                        data-bs-target="#editModal{{ $item->id }}">
                                        Edit
                                    </button>
                                @endif

                                @if(auth()->user()->role === 'admin')
                                    <form action="{{ route('log-tugas.destroy', $item->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">
                                            Hapus
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>

                        {{-- MODAL EDIT --}}
                        <div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <form action="{{ route('log-tugas.update', $item->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Tugas</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body">
                                            <select name="mapel_id" class="form-control mb-2" required>
                                                @foreach($mapels as $mapel)
                                                    <option value="{{ $mapel->id }}" {{ $item->mapel_id == $mapel->id ? 'selected' : '' }}>
                                                        {{ $mapel->nama }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <input type="text" name="judul_tugas" class="form-control mb-2"
                                                value="{{ $item->judul_tugas }}" required>

                                            <input type="url" name="link_tugas" class="form-control mb-2" placeholder="Link dokumen/tugas (opsional)" value="{{ $item->link_tugas }}">

                                            <select name="status" class="form-control" required>
                                                <option value="Selesai" {{ $item->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                                <option value="Belum" {{ $item->status == 'Belum' ? 'selected' : '' }}>Belum</option>
                                            </select>
                                        </div>

                                        <div class="modal-footer">
                                            <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button class="btn btn-primary">Update</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>

                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Data tidak ditemukan</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $logTugas->links() }}
        </div>

    </div>
</div>

{{-- MODAL CREATE --}}
@if(in_array(auth()->user()->role, ['admin','guru']))
<div class="modal fade" id="createModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('log-tugas.store') }}" method="POST">
            @csrf

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Tugas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <select name="mapel_id" class="form-control mb-2" required>
                        <option value="">-- Pilih Mapel --</option>
                        @foreach($mapels as $mapel)
                            <option value="{{ $mapel->id }}">{{ $mapel->nama }}</option>
                        @endforeach
                    </select>

                    <input type="text" name="judul_tugas" class="form-control mb-2" placeholder="Judul tugas" required>

                    <input type="url" name="link_tugas" class="form-control mb-2" placeholder="Link dokumen/tugas (opsional)">

                    <select name="status" class="form-control" required>
                        <option value="Belum">Belum</option>
                        <option value="Selesai">Selesai</option>
                    </select>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-success">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endif

@endsection