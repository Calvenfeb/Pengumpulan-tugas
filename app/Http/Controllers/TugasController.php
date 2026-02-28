<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Tugas;
use Illuminate\Routing\Controller as BaseController;

class TugasController extends BaseController
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kelas_id' => 'required|exists:kelas,id',
            'mapel_id' => 'required|exists:mapels,id',
            'judul'    => 'required|string|max:255',
        ]);

        Tugas::create([
            'kelas_id'  => $request->kelas_id,
            'mapel_id'  => $request->mapel_id,
            'guru_id'   => Auth::id(),
            'judul'     => $request->judul,
            'deskripsi' => $request->deskripsi,
            'deadline'  => $request->deadline,
        ]);

        return back()->with('success', 'Tugas berhasil dibuat');
    }
}