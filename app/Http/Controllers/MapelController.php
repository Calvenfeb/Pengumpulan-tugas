<?php

namespace App\Http\Controllers;

use App\Models\Mapel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MapelController extends Controller
{
    public function index()
    {
        // 🔐 Pastikan user login
        if (!Auth::check()) {
            abort(403);
        }

        $mapels = Mapel::where('guru_id', Auth::id())
            ->latest()
            ->get();

        $kelasList = \App\Models\Kelas::all();

        return view('mapel.index', compact('mapels', 'kelasList'));
    }

    public function show($id)
    {
        abort_if(!Auth::check(), 403);

        $mapel = Mapel::with(['kelas', 'logTugas.siswa'])
                       ->where('id', $id)
                       ->where('guru_id', Auth::id())
                       ->firstOrFail();

        $logTugas = $mapel->logTugas()->with('siswa')->latest()->get();

        return view('mapel.show', compact('mapel', 'logTugas'));
    }

    public function store(Request $request)
    {
        // 🔐 Hanya guru / admin boleh buat mapel
        abort_if(!Auth::check(), 403);

        $request->validate([
            'nama' => 'required|string|max:255',
            'nama_kelas' => 'required|string|max:255'
        ]);

        $kelas = \App\Models\Kelas::firstOrCreate(
            ['nama_kelas' => $request->nama_kelas],
            ['guru_id' => Auth::id()] // Wali kelas sementara
        );

        Mapel::create([
            'nama' => $request->nama,
            'kelas_id' => $kelas->id,
            'guru_id' => Auth::id(),
        ]);

        return back()->with('success', 'Mata pelajaran berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        abort_if(!Auth::check(), 403);

        $mapel = Mapel::where('id', $id)->where('guru_id', Auth::id())->firstOrFail();

        $request->validate([
            'nama'      => 'required|string|max:255',
            'nama_kelas' => 'required|string|max:255',
        ]);

        $kelas = \App\Models\Kelas::firstOrCreate(
            ['nama_kelas' => $request->nama_kelas],
            ['guru_id' => Auth::id()]
        );

        $mapel->update([
            'nama'     => $request->nama,
            'kelas_id' => $kelas->id,
        ]);

        return back()->with('success', 'Mata pelajaran berhasil diubah!');
    }

    public function destroy($id)
    {
        abort_if(!Auth::check(), 403);

        $mapel = Mapel::where('id', $id)->where('guru_id', Auth::id())->firstOrFail();
        $mapel->delete();

        return back()->with('success', 'Mata pelajaran berhasil dihapus!');
    }
}