<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    private function ensureAdmin(): void
    {
        if (!Auth::user()?->isAdmin()) {
            abort(403, 'Akses ditolak. Halaman ini khusus Admin.');
        }
    }

    public function peserta()
    {
        $this->ensureAdmin();
        $users = User::where('role', 'peserta')->latest()->get();
        $targetRole = 'peserta';
        $pageTitle = 'Data Master Peserta';
        return view('lms.admin-users', compact('users', 'targetRole', 'pageTitle'));
    }

    public function pembimbing()
    {
        $this->ensureAdmin();
        $users = User::where('role', 'pembimbing')->latest()->get();
        $targetRole = 'pembimbing';
        $pageTitle = 'Data Master Pembimbing';
        return view('lms.admin-users', compact('users', 'targetRole', 'pageTitle'));
    }

    public function storeUser(Request $request)
    {
        $this->ensureAdmin();
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'username' => 'required|string|max:50|alpha_dash|unique:users,username',
            'email' => 'required|email|max:150|unique:users,email',
            'role' => 'required|in:peserta,pembimbing',
            'phone' => 'nullable|string|max:30',
            'institution' => 'nullable|string|max:150',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'name' => $data['name'],
            'username' => strtolower($data['username']),
            'email' => strtolower($data['email']),
            'role' => $data['role'],
            'phone' => $data['phone'] ?? null,
            'institution' => $data['institution'] ?? null,
            'password' => Hash::make($data['password']),
        ]);

        return back()->with('success', ucfirst($data['role']) . ' baru berhasil ditambahkan.');
    }

    public function destroyUser(User $user)
    {
        $this->ensureAdmin();
        if ($user->id === Auth::id() || $user->isAdmin()) {
            return back()->withErrors(['user' => 'Tidak dapat menghapus akun Admin.']);
        }
        $user->delete();
        return back()->with('success', 'Data pengguna berhasil dihapus.');
    }
}
