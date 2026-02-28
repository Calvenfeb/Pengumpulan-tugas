<?php

namespace App\Http\Controllers;

use App\Models\PengumpulanTugas;
use App\Models\Tugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengumpulanTugasController extends Controller
{
    /**
     * Siswa mengumpulkan tugas
     */
    public function store(Request $request, Tugas $tugas)
    {
        // 🔐 Pastikan hanya siswa
        abort_if(Auth::user()->role !== 'siswa', 403);

        // ✅ Validasi
        $request->validate([
            'file' => 'nullable|file|mimes:pdf,doc,docx,png,jpg,jpeg|max:2048',
            'catatan' => 'nullable|string|max:1000',
        ]);

        // ❌ Cegah submit 2x
        $cek = PengumpulanTugas::where('tugas_id', $tugas->id)
            ->where('user_id', Auth::id())
            ->first();

        if ($cek) {
            return back()->with('error', 'Kamu sudah mengumpulkan tugas ini.');
        }

        // 📂 Upload file (opsional)
        $path = null;
        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('pengumpulan-tugas', 'public');
        }

        // 💾 Simpan ke DB
        PengumpulanTugas::create([
            'tugas_id' => $tugas->id,
            'user_id'  => Auth::id(),
            'file'     => $path,
            'catatan'  => $request->catatan,
            'status'   => 'Dikumpulkan',
        ]);

        return back()->with('success', 'Tugas berhasil dikumpulkan 🎉');
    }
}