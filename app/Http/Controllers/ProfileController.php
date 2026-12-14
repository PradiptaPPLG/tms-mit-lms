<?php

namespace App\Http\Controllers;

use App\Models\MaterialProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $completedCount = MaterialProgress::where('user_id', $user->id)
            ->where('is_completed', true)
            ->count();

        return view('lms.profile', compact('user', 'completedCount'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name' => 'required|string|max:150',
            'phone' => 'nullable|string|max:30',
            'institution' => 'nullable|string|max:150',
            'interest' => 'nullable|string|max:200',
            'bio' => 'nullable|string|max:500',
            'password' => 'nullable|string|min:6|confirmed',
            'cropped_avatar' => 'nullable|string',
        ]);

        if (!empty($data['cropped_avatar']) && str_starts_with($data['cropped_avatar'], 'data:image/')) {
            $dir = public_path('uploads/avatars');
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $parts = explode(',', $data['cropped_avatar'], 2);
            $decoded = base64_decode($parts[1] ?? '');
            if ($decoded !== false) {
                file_put_contents($dir . DIRECTORY_SEPARATOR . 'user_' . $user->id . '.jpg', $decoded);
            }
        }

        $updateData = [
            'name' => $data['name'],
            'phone' => $data['phone'] ?? null,
            'institution' => $data['institution'] ?? null,
            'interest' => $data['interest'] ?? null,
            'bio' => $data['bio'] ?? null,
        ];

        if (!empty($data['password'])) {
            $updateData['password'] = Hash::make($data['password']);
        }

        $user->update($updateData);

        return back()->with('success', 'Biodata profil berhasil diperbarui.');
    }
}
