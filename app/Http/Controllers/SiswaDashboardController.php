<?php

namespace App\Http\Controllers;

use App\Models\Mapel;
use App\Models\LogTugas;
use Illuminate\Support\Facades\Auth;
use Illuminate\Routing\Controller;

class SiswaDashboardController extends Controller
{
    public function __construct()
    {
        // wajib login dulu
        $this->middleware('auth');
    }

    public function index()
    {
        $userId = Auth::id();

        // ambil mapel yang punya tugas untuk siswa login
        $mapels = Mapel::whereHas('logTugas', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            ->withCount(['logTugas as total_tugas' => function ($q) use ($userId) {
                $q->where('user_id', $userId);
            }])
            ->get();

        return view('siswa.dashboard', compact('mapels'));
    }

    public function show(Mapel $mapel)
    {
        $userId = Auth::id();

        // tugas khusus mapel ini + siswa login
        $tugas = LogTugas::where('mapel_id', $mapel->id)
            ->where('user_id', $userId)
            ->latest()
            ->paginate(10);

        return view('siswa.mapel', compact('mapel', 'tugas'));
    }
}