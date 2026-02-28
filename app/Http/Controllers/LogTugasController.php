<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LogTugas;
use App\Models\Mapel;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class LogTugasController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->q;
        $status = $request->status;
        $mapelId = $request->mapel_id;

        $logTugas = LogTugas::query();

        // 🔐 Pastikan user login dulu
        if (Auth::check()) {

            // 🔐 Siswa hanya lihat tugas miliknya
            if (Auth::user()->role === 'siswa') {
                $logTugas->where('user_id', Auth::id());
            }
        }

        if ($q) {
            $logTugas->where('judul_tugas', 'like', "%$q%");
        }

        if ($status) {
            $logTugas->where('status', $status);
        }

        if ($mapelId) {
            $logTugas->where('mapel_id', $mapelId);
        }

        $logTugas = $logTugas->with(['mapel', 'siswa'])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Dropdown mapel
        if (Auth::check() && Auth::user()->role === 'guru') {
            $mapels = Mapel::where('guru_id', Auth::id())->get();
        } else {
            $mapels = Mapel::all();
        }

        $siswas = User::where('role', 'siswa')->get();

        return view('log-tugas.index', compact('logTugas', 'q', 'status', 'mapels', 'siswas', 'mapelId'));
    }

    public function store(Request $request)
    {
        abort_if(!Auth::check() || !in_array(Auth::user()->role, ['admin', 'guru']), 403);

        $request->validate([
            'mapel_id'    => 'required|exists:mapels,id',
            'judul_tugas' => 'required',
            'link_tugas'  => 'nullable|url',
            'file_tugas'  => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,zip,jpg,jpeg,png|max:10240',
            'status'      => 'required|in:Selesai,Belum',
        ]);

        $filePath = null;
        if ($request->hasFile('file_tugas')) {
            $file = $request->file('file_tugas');
            $filePath = $file->store('uploads/tugas', 'public');
        }

        $mapel = Mapel::with('kelas.siswas')->findOrFail($request->mapel_id);
        $siswas = $mapel->kelas->siswas;

        if ($siswas->isEmpty()) {
            return back()->withErrors(['warning' => 'Gagal: Kelas pada mata pelajaran ini belum memiliki murid yang bergabung.']);
        }

        foreach ($siswas as $siswa) {
            LogTugas::create([
                'mapel_id'    => $request->mapel_id,
                'user_id'     => $siswa->id,
                'judul_tugas' => $request->judul_tugas,
                'link_tugas'  => $request->link_tugas,
                'file_tugas'  => $filePath,
                'status'      => $request->status,
                'nama_siswa'  => $siswa->name,
            ]);
        }

        return redirect()->route('mapel.show', $request->mapel_id)->with('success', 'Tugas berhasil ditambahkan ke seluruh siswa di kelas!');
    }

    public function update(Request $request, $id)
    {
        abort_if(!Auth::check() || !in_array(Auth::user()->role, ['admin', 'guru']), 403);

        $request->validate([
            'mapel_id'    => 'required|exists:mapels,id',
            'judul_tugas' => 'required',
            'link_tugas'  => 'nullable|url',
            'file_tugas'  => 'nullable|file|mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,zip,jpg,jpeg,png|max:10240',
            'status'      => 'required|in:Selesai,Belum',
        ]);

        $log = LogTugas::findOrFail($id);

        $updateData = [
            'mapel_id'    => $request->mapel_id,
            'judul_tugas' => $request->judul_tugas,
            'link_tugas'  => $request->link_tugas,
            'status'      => $request->status,
        ];

        if ($request->hasFile('file_tugas')) {
            // Delete old file if exists
            if ($log->file_tugas) {
                \Storage::disk('public')->delete($log->file_tugas);
            }
            $updateData['file_tugas'] = $request->file('file_tugas')->store('uploads/tugas', 'public');
        }

        $log->update($updateData);

        return back()->with('success', 'Tugas berhasil diupdate!');
    }

    public function destroy($id)
    {
        abort_if(!Auth::check() || Auth::user()->role !== 'admin', 403);

        LogTugas::findOrFail($id)->delete();

        return redirect()->route('log-tugas.index')->with('success', 'Data berhasil dihapus!');
    }
}