<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        // Hanya ambil data user selain admin yang sedang login
        $users = User::where('id', '!=', auth()->id())->get();
        return view('admin.users.index', compact('users'));
    }

    public function updateRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:admin,guru,siswa'
        ]);

        $user->update([
            'role' => $request->role
        ]);

        return back()->with('success', 'Role pengguna berhasil diperbarui!');
    }

    public function destroy(User $user)
    {
        // Pastikan tidak bisa menghapus diri sendiri untuk berjaga-jaga
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $user->delete();

        return back()->with('success', 'Pengguna berhasil dihapus!');
    }
}
