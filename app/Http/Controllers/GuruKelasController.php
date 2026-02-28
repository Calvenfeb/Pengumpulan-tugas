<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GuruKelasController extends Controller
{
    public function index()
    {
        abort_if(!Auth::check() || Auth::user()->role !== 'guru', 403);
        
        $kelasList = Kelas::where('guru_id', Auth::id())
                          ->with('siswas')
                          ->latest()
                          ->get();

        return view('guru.kelas.index', compact('kelasList'));
    }

    public function destroy($id)
    {
        abort_if(!Auth::check() || Auth::user()->role !== 'guru', 403);

        $kelas = Kelas::where('id', $id)->where('guru_id', Auth::id())->firstOrFail();
        $kelas->delete();

        return back()->with('success', 'Kelas berhasil dihapus!');
    }
}
