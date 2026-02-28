<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SiswaKelasController extends Controller
{
    public function index()
    {
        abort_if(!Auth::check() || Auth::user()->role !== 'siswa', 403);
        
        $user = Auth::user();
        $kelasSaya = $user->kelasJoined;

        return view('siswa.kelas.index', compact('kelasSaya'));
    }

    public function join(Request $request)
    {
        abort_if(!Auth::check() || Auth::user()->role !== 'siswa', 403);

        $request->validate([
            'kode_mapel' => 'required|string|max:10'
        ]);

        $mapel = \App\Models\Mapel::with('kelas')
                   ->where('kode_mapel', strtoupper($request->kode_mapel))
                   ->first();

        if (!$mapel) {
            return back()->withErrors(['kode_mapel' => 'Kode mata pelajaran tidak ditemukan. Cek kembali penulisannya.']);
        }

        $kelas = $mapel->kelas;

        if (!$kelas) {
            return back()->withErrors(['kode_mapel' => 'Mata pelajaran ini belum memiliki kelas.']);
        }

        $user = Auth::user();

        // Cek jika sudah bergabung
        if ($user->kelasJoined()->where('kelas.id', $kelas->id)->exists()) {
            return back()->with('info', 'Anda sudah tergabung dalam kelas ' . $kelas->nama_kelas . '.');
        }

        // Gabung ke Kelas
        $user->kelasJoined()->attach($kelas->id);

        return back()->with('success', 'Berhasil bergabung ke kelas ' . $kelas->nama_kelas . ' melalui mapel ' . $mapel->nama . '!');
    }

    public function show($id)
    {
        abort_if(!Auth::check() || Auth::user()->role !== 'siswa', 403);

        $user = Auth::user();
        
        // Ensure the student actually belongs to this class
        $kelas = $user->kelasJoined()->findOrFail($id);

        // Get mapel_id for this class
        $mapelIds = $kelas->mapels()->pluck('id');

        // Fetch LogTugas belonging to these Mapels AND specifically assigned to this user
        $logTugas = \App\Models\LogTugas::whereIn('mapel_id', $mapelIds)
                                        ->where('user_id', $user->id)
                                        ->with('mapel')
                                        ->latest()
                                        ->get();

        return view('siswa.kelas.show', compact('kelas', 'logTugas'));
    }

    public function submitTugas(Request $request, $id)
    {
        abort_if(!Auth::check() || Auth::user()->role !== 'siswa', 403);

        $request->validate([
            'link_jawaban' => 'nullable|url',
            'file_jawaban' => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,zip,jpg,jpeg,png|max:10240',
        ]);

        $log = \App\Models\LogTugas::where('id', $id)
                                   ->where('user_id', Auth::id())
                                   ->firstOrFail();

        $updateData = ['status' => 'Selesai'];

        if ($request->filled('link_jawaban')) {
            $updateData['link_jawaban'] = $request->link_jawaban;
        }

        if ($request->hasFile('file_jawaban')) {
            if ($log->file_jawaban) {
                \Storage::disk('public')->delete($log->file_jawaban);
            }
            $updateData['file_jawaban'] = $request->file('file_jawaban')->store('uploads/jawaban', 'public');
        }

        $log->update($updateData);

        return back()->with('success', 'Tugas berhasil dikumpulkan!');
    }
}
