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
        $users = User::where('role', 'peserta')->latest()->paginate(10);
        $targetRole = 'peserta';
        $pageTitle = 'Data Master Peserta';
        return view('lms.admin-users', compact('users', 'targetRole', 'pageTitle'));
    }

    public function pembimbing()
    {
        $this->ensureAdmin();
        $users = User::where('role', 'pembimbing')->latest()->paginate(10);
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

    public function updateUser(Request $request, User $user)
    {
        $this->ensureAdmin();
        if ($user->isAdmin()) {
            return back()->withErrors(['user' => 'Tidak dapat mengubah akun Admin di sini.']);
        }

        $data = $request->validate([
            'name' => 'required|string|max:150',
            'username' => 'required|string|max:80|unique:users,username,' . $user->id,
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:30',
            'institution' => 'nullable|string|max:150',
        ]);

        $user->update([
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'institution' => $data['institution'] ?? null,
        ]);

        return back()->with('success', 'Data ' . $user->name . ' berhasil diperbarui.');
    }

    public function resetPassword(Request $request, User $user)
    {
        $this->ensureAdmin();
        if ($user->isAdmin()) {
            return back()->withErrors(['user' => 'Tidak dapat mereset password akun Admin di sini.']);
        }

        $data = $request->validate([
            'password' => 'nullable|string|min:4|max:100',
        ]);

        $newPassword = !empty($data['password']) ? $data['password'] : 'password';
        $user->update(['password' => Hash::make($newPassword)]);

        return back()->with('success', 'Password ' . $user->name . ' berhasil diubah' . (empty($data['password']) ? ' ke default (password).' : '.'));
    }

    public function exportUsers(string $role, string $format)
    {
        $this->ensureAdmin();
        if (!in_array($role, ['peserta', 'pembimbing'], true) || !in_array($format, ['csv', 'xls'], true)) {
            abort(404);
        }

        $users = User::where('role', $role)->orderBy('name')->get();
        $filename = 'data_' . $role . '_mit_lms_' . date('Y-m-d');

        if ($format === 'csv') {
            $headers = [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="' . $filename . '.csv"',
            ];
            $callback = function () use ($users) {
                $out = fopen('php://output', 'w');
                fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));
                fputcsv($out, ['No', 'Nama Lengkap', 'Username', 'Email', 'No. HP', 'Instansi / Sekolah']);
                foreach ($users as $i => $u) {
                    fputcsv($out, [$i + 1, $u->name, $u->username, $u->email, $u->phone ?: '-', $u->institution ?: '-']);
                }
                fclose($out);
            };
            return response()->stream($callback, 200, $headers);
        }

        $html = '<html><head><meta charset="UTF-8"></head><body>';
        $html .= '<h3>Data Master ' . ucfirst($role) . ' - MIT-LMS</h3>';
        $html .= '<table border="1" cellpadding="6" cellspacing="0">';
        $html .= '<thead><tr style="background:#f1f5f9;font-weight:bold;"><th>No</th><th>Nama Lengkap</th><th>Username</th><th>Email</th><th>No. HP</th><th>Instansi / Sekolah</th></tr></thead><tbody>';
        foreach ($users as $i => $u) {
            $html .= '<tr><td>' . ($i + 1) . '</td><td>' . e($u->name) . '</td><td>' . e($u->username) . '</td><td>' . e($u->email) . '</td><td>' . e($u->phone ?: '-') . '</td><td>' . e($u->institution ?: '-') . '</td></tr>';
        }
        $html .= '</tbody></table></body></html>';

        return response($html, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '.xls"',
        ]);
    }

    public function banners()
    {
        $this->ensureAdmin();
        $path = storage_path('app/sidebar_banners.json');
        $banners = file_exists($path) ? (json_decode(file_get_contents($path), true) ?: []) : [];
        return view('lms.admin-banners', compact('banners'));
    }

    public function storeBanner(Request $request)
    {
        $this->ensureAdmin();
        $data = $request->validate([
            'role' => 'required|in:admin,pembimbing,peserta',
            'title' => 'nullable|string|max:80',
            'subtitle' => 'nullable|string|max:120',
            'cropped_image' => 'nullable|string',
        ]);

        $path = storage_path('app/sidebar_banners.json');
        $banners = file_exists($path) ? (json_decode(file_get_contents($path), true) ?: []) : [];
        $role = $data['role'];
        $existingImage = $banners[$role]['image'] ?? null;

        if (!empty($data['cropped_image']) && str_starts_with($data['cropped_image'], 'data:image/')) {
            $dir = public_path('uploads/sidebar-banners');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $parts = explode(',', $data['cropped_image'], 2);
            $decoded = base64_decode($parts[1] ?? '');
            if ($decoded !== false) {
                if ($existingImage && file_exists(public_path($existingImage))) {
                    @unlink(public_path($existingImage));
                }
                $filename = $role . '_' . time() . '.jpg';
                file_put_contents($dir . DIRECTORY_SEPARATOR . $filename, $decoded);
                $existingImage = 'uploads/sidebar-banners/' . $filename;
            }
        }

        $banners[$role] = [
            'image' => $existingImage,
            'title' => $data['title'] ?? '',
            'subtitle' => $data['subtitle'] ?? '',
        ];

        file_put_contents($path, json_encode($banners, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        return back()->with('success', 'Banner sidebar untuk role ' . ucfirst($role) . ' berhasil disimpan.');
    }

    public function destroyBanner(string $role)
    {
        $this->ensureAdmin();
        if (!in_array($role, ['admin', 'pembimbing', 'peserta'], true)) {
            abort(404);
        }

        $path = storage_path('app/sidebar_banners.json');
        $banners = file_exists($path) ? (json_decode(file_get_contents($path), true) ?: []) : [];

        if (!empty($banners[$role]['image']) && file_exists(public_path($banners[$role]['image']))) {
            @unlink(public_path($banners[$role]['image']));
        }
        unset($banners[$role]);
        file_put_contents($path, json_encode($banners, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        return back()->with('success', 'Banner sidebar untuk role ' . ucfirst($role) . ' berhasil dihapus (kembali ke default).');
    }
}
