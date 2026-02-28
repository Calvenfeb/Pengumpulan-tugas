<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\LogTugas;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // ======================
        // 📊 DATA GLOBAL (ADMIN)
        // ======================
        if ($user->role === 'admin') {
            $data = [
                'totalTugas' => LogTugas::count(),
                'selesai'    => LogTugas::where('status', 'Selesai')->count(),
                'belum'      => LogTugas::where('status', 'Belum')->count(),

                'totalUser'  => User::count(),
                'totalAdmin' => User::where('role', 'admin')->count(),
                'totalGuru'  => User::where('role', 'guru')->count(),
                'totalSiswa' => User::where('role', 'siswa')->count(),
            ];

            return view('dashboard.admin', $data);
        }

        // ======================
        // 📘 DASHBOARD GURU
        // ======================
        if ($user->role === 'guru') {
            $data = [
                'totalTugas' => LogTugas::whereHas('mapel', function ($q) use ($user) {
                    $q->where('guru_id', $user->id);
                })->count(),

                'selesai' => LogTugas::where('status', 'Selesai')
                    ->whereHas('mapel', fn ($q) => $q->where('guru_id', $user->id))
                    ->count(),

                'belum' => LogTugas::where('status', 'Belum')
                    ->whereHas('mapel', fn ($q) => $q->where('guru_id', $user->id))
                    ->count(),
            ];

            return view('dashboard.guru', $data);
        }

        // ======================
        // 🎓 DASHBOARD SISWA
        // ======================
        $data = [
            'totalTugas' => LogTugas::where('user_id', $user->id)->count(),
            'selesai'    => LogTugas::where('user_id', $user->id)->where('status', 'Selesai')->count(),
            'belum'      => LogTugas::where('user_id', $user->id)->where('status', 'Belum')->count(),
        ];

        return view('dashboard.siswa', $data);
    }
}