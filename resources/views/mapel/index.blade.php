@extends('layouts.master')

@section('title', 'Mata Pelajaran')

@section('content')

<div class="row">
    <div class="col-12">
        <div class="card my-4">
            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                <div class="bg-gradient-primary shadow-primary border-radius-lg pt-4 pb-3">
                    <h6 class="text-white text-capitalize ps-3">Daftar Mata Pelajaran</h6>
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

                @if($errors->any())
                    <div class="alert alert-danger text-white alert-dismissible fade show" role="alert">
                        <span class="alert-icon align-middle"><i class="material-symbols-rounded">error</i></span>
                        <span class="alert-text"><strong>Gagal!</strong> {{ $errors->first() }}</span>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                <div class="row mb-5 mt-2">
                    <div class="col-md-10 col-lg-8">
                        <form method="POST" action="{{ route('mapel.store') }}" class="d-flex align-items-center">
                            @csrf
                            <div class="input-group input-group-outline w-100 me-3 bg-white">
                                <input type="text" name="nama" class="form-control" placeholder="Nama Mata Pelajaran..." required autocomplete="off">
                            </div>
                            <!-- Kelas Datalist -->
                            <div class="input-group input-group-outline w-100 me-3 bg-white">
                                <input type="text" name="nama_kelas" class="form-control" list="kelasList" placeholder="Pilih/Ketik Kelas (Cth: XI IPA 1)" required autocomplete="off">
                                <datalist id="kelasList">
                                    @foreach($kelasList as $kelas)
                                        <option value="{{ $kelas->nama_kelas }}">{{ $kelas->nama_kelas }}</option>
                                    @endforeach
                                </datalist>
                            </div>
                            <button type="submit" class="btn bg-gradient-dark mb-0 d-flex align-items-center" style="white-space: nowrap;">
                                <i class="material-symbols-rounded me-2 text-sm">add</i> Tambah
                            </button>
                        </form>
                    </div>
                </div>

                <div class="row">
                    @forelse($mapels as $mapel)
                        <div class="col-xl-3 col-sm-6 mb-4">
                            <div class="card bg-gray-100 h-100">
                                <div class="card-body p-3">
                                    <div class="d-flex align-items-start justify-content-between">
                                        <div class="d-flex">
                                            <div class="icon icon-shape bg-gradient-info shadow-info text-center border-radius-md">
                                                <i class="material-symbols-rounded opacity-10">menu_book</i>
                                            </div>
                                            <div class="ms-3">
                                                <p class="text-sm mb-0 text-capitalize font-weight-bold">Mata Pelajaran</p>
                                                <h6 class="mb-0">{{ $mapel->nama }}</h6>
                                            </div>
                                        </div>
                                        <div class="d-flex gap-1">
                                            <button class="btn btn-link text-info p-1 mb-0" data-bs-toggle="modal" data-bs-target="#editMapel{{ $mapel->id }}" title="Edit Nama">
                                                <i class="material-symbols-rounded" style="font-size:18px;">edit</i>
                                            </button>
                                            <form action="{{ route('mapel.destroy', $mapel->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus mapel ini? Semua tugas yang terkait juga akan terhapus.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-link text-danger p-1 mb-0" title="Hapus Mapel">
                                                    <i class="material-symbols-rounded" style="font-size:18px;">delete</i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                    <hr class="dark horizontal my-3">
                                    @if($mapel->kode_mapel)
                                        <div class="alert alert-info text-white text-center mb-0 py-2" role="alert" style="cursor: pointer;" onclick="navigator.clipboard.writeText('{{ $mapel->kode_mapel }}'); alert('Kode disalin!');" title="Klik untuk menyalin">
                                            <span class="text-xs opacity-8 d-block">Kode Mapel</span>
                                            <span class="font-weight-bolder" style="letter-spacing: 2px;">{{ $mapel->kode_mapel }} <i class="material-symbols-rounded text-xs">content_copy</i></span>
                                        </div>
                                    @endif
                                    <div class="d-flex align-items-center justify-content-between mt-2">
                                        <p class="mb-0 text-sm opacity-8">Total Tugas</p>
                                        <span class="badge bg-gradient-dark">{{ $mapel->logTugas->count() }} tugas</span>
                                    </div>
                                    <a href="{{ route('mapel.show', $mapel->id) }}" class="btn btn-outline-info btn-sm w-100 mt-3 mb-0">
                                        <i class="material-symbols-rounded text-sm me-1">open_in_new</i> Kelola Tugas
                                    </a>
                                </div>
                            </div>
                        </div>

                        {{-- Modal Edit Mapel --}}
                        <div class="modal fade" id="editMapel{{ $mapel->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <form action="{{ route('mapel.update', $mapel->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Mata Pelajaran</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <label class="form-label text-xs text-uppercase font-weight-bold">Nama Mapel</label>
                                            <div class="input-group input-group-outline mb-3">
                                                <input type="text" name="nama" class="form-control" value="{{ $mapel->nama }}" required>
                                            </div>
                                            <label class="form-label text-xs text-uppercase font-weight-bold">Kelas</label>
                                            <div class="input-group input-group-outline">
                                                <input type="text" name="nama_kelas" class="form-control" list="kelasList{{ $mapel->id }}"
                                                    value="{{ $mapel->kelas->nama_kelas ?? '' }}" placeholder="Nama Kelas" required autocomplete="off">
                                                <datalist id="kelasList{{ $mapel->id }}">
                                                    @foreach($kelasList as $k)
                                                        <option value="{{ $k->nama_kelas }}">{{ $k->nama_kelas }}</option>
                                                    @endforeach
                                                </datalist>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                                            <button class="btn btn-primary btn-sm">Simpan</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 mt-3">
                            <div class="card text-center py-5 border-dashed bg-transparent border-2 shadow-none border-secondary">
                                <div class="card-body">
                                    <div class="icon icon-shape bg-gradient-secondary shadow-secondary text-center border-radius-md mb-3 mx-auto d-flex align-items-center justify-content-center" style="width: 56px; height: 56px;">
                                        <i class="material-symbols-rounded opacity-10" style="font-size: 28px; color: white;">folder_open</i>
                                    </div>
                                    <h5 class="mt-2 text-secondary">Belum ada mata pelajaran</h5>
                                    <p class="text-xs text-muted mb-0">Silakan tambahkan mata pelajaran baru melalui form di atas.</p>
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