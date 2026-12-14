@extends('layouts.lms')

@section('title', 'Profil Saya')
@section('page_title', 'Profil & Biodata')
@section('page_subtitle', 'Kelola informasi biodata dasar akun MIT-LMS Anda')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css" />
@endpush

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Kartu Ringkasan Profil -->
        @php
            $avatarRel = 'uploads/avatars/user_' . $user->id . '.jpg';
            $hasAvatar = file_exists(public_path($avatarRel));
        @endphp
        <div class="lg:col-span-4 mas-card overflow-hidden relative">
            <div class="h-1.5 bg-gradient-to-r from-red-600 via-red-500 to-slate-900"></div>
            <div class="p-6 space-y-5">
                <div class="flex flex-col items-center text-center">
                    <div class="relative inline-block">
                        <div id="avatarPreviewBox" class="w-28 h-28 rounded-2xl overflow-hidden bg-red-600 text-white flex items-center justify-center font-black text-3xl shadow-md border-4 border-white">
                            @if($hasAvatar)
                                <img id="avatarPreviewImg" src="{{ asset($avatarRel) }}?v={{ filemtime(public_path($avatarRel)) }}" alt="Avatar" class="w-full h-full object-cover">
                            @else
                                <img id="avatarPreviewImg" src="" alt="Avatar" class="w-full h-full object-cover hidden">
                                <span id="avatarInitials">{{ strtoupper(substr($user->name, 0, 2)) }}</span>
                            @endif
                        </div>
                        <span class="absolute top-1.5 right-1.5 w-3.5 h-3.5 rounded-full bg-emerald-500 border-2 border-white"></span>
                        <label for="avatarFileInput" class="absolute -bottom-2 -right-2 w-9 h-9 rounded-full bg-red-600 hover:bg-red-700 text-white flex items-center justify-center shadow-lg border-2 border-white cursor-pointer transition" title="Ganti Foto Profil">
                            <i data-lucide="camera" class="w-4 h-4"></i>
                        </label>
                        <input type="file" id="avatarFileInput" accept="image/*" class="hidden" onchange="openAvatarCropper(event)">
                    </div>

                    <label for="avatarFileInput" class="mt-4 w-full py-2 px-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold flex items-center justify-center gap-2 cursor-pointer transition">
                        <i data-lucide="image" class="w-3.5 h-3.5 text-red-500"></i>
                        <span>Edit Foto Profil (1:1)</span>
                    </label>
                </div>

                <div class="space-y-2">
                    <h2 class="text-lg font-black text-slate-900 leading-tight">{{ $user->name }}</h2>
                    <div class="flex flex-wrap items-center gap-1.5 text-xs">
                        <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 font-mono font-semibold">ID: {{ $user->id }}</span>
                        <span class="text-slate-400">•</span>
                        <span class="text-slate-500 font-mono">{{ '@' . ($user->username ?? 'user') }}</span>
                        <span class="text-slate-400">•</span>
                        <span class="px-2 py-0.5 rounded-md bg-red-50 text-red-600 border border-red-200 text-[10px] font-bold uppercase">
                            {{ $user->isAdmin() ? 'Admin / Instruktur' : ($user->isPembimbing() ? 'Pembimbing' : 'Peserta') }}
                        </span>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 space-y-2.5 text-xs text-slate-600">
                    <div class="flex items-center gap-2.5">
                        <i data-lucide="building-2" class="w-4 h-4 text-slate-400 shrink-0"></i>
                        <span class="truncate">{{ $user->institution ?: 'PT. Teknologi Multi Sistem' }}</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <i data-lucide="phone" class="w-4 h-4 text-slate-400 shrink-0"></i>
                        <span>{{ $user->phone ?: '-' }}</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <i data-lucide="mail" class="w-4 h-4 text-slate-400 shrink-0"></i>
                        <span class="font-mono truncate">{{ $user->email }}</span>
                    </div>
                    <div class="flex items-center gap-2.5">
                        <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-500 shrink-0"></i>
                        <span class="font-bold text-emerald-600">{{ $completedCount }} Materi Diselesaikan</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Edit Biodata Dasar -->
        <div class="lg:col-span-8 mas-card p-6">
            <div class="flex items-center gap-2.5 pb-4 mb-5 border-b border-slate-100">
                <div class="w-8 h-8 rounded-xl bg-red-50 text-red-600 flex items-center justify-center">
                    <i data-lucide="user-cog" class="w-4 h-4"></i>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Edit Biodata Dasar</h3>
                    <p class="text-[11px] text-slate-500">Perbarui data diri dan informasi akun Anda</p>
                </div>
            </div>

            <form action="{{ route('lms.profile.update') }}" method="POST" class="space-y-4">
                @csrf
                <input type="hidden" name="cropped_avatar" id="croppedAvatarInput">

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold focus:outline-none focus:border-red-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Username</label>
                        <input type="text" value="{{ $user->username }}" disabled
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-100 text-xs font-mono text-slate-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">No. HP / WhatsApp</label>
                        <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="08..."
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold focus:outline-none focus:border-red-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Asal Sekolah / Instansi</label>
                        <input type="text" name="institution" value="{{ old('institution', $user->institution) }}" placeholder="Contoh: SMKN 1 Ciamis"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold focus:outline-none focus:border-red-500">
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100">
                    <div class="text-xs font-bold text-slate-800 mb-3">Ubah Password (Opsional)</div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Password Baru</label>
                            <input type="password" name="password" placeholder="Kosongkan jika tidak diubah"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-red-500">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirmation" placeholder="Ulangi password baru"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-red-500">
                        </div>
                    </div>
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-bold transition shadow-sm flex items-center gap-2 cursor-pointer">
                        <i data-lucide="save" class="w-4 h-4"></i>
                        <span>Simpan Biodata</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Crop Foto Profil (1:1) -->
    <div id="avatarCropperModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/70 backdrop-blur-xs p-4">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-md p-5">
            <div class="flex items-center justify-between mb-3 pb-2 border-b border-slate-100">
                <h3 class="text-sm font-bold text-slate-900">Crop Foto Profil (1:1)</h3>
                <button type="button" onclick="closeAvatarCropper()" class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center cursor-pointer">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
            <div class="w-full max-h-80 overflow-hidden bg-slate-900 rounded-xl">
                <img id="avatarCropperImage" src="" alt="Crop Preview" class="max-w-full block">
            </div>
            <p class="text-[11px] text-slate-500 mt-2">Setelah klik OK, jangan lupa klik <strong>Simpan Biodata</strong> untuk menyimpan foto.</p>
            <div class="flex items-center justify-end gap-2 mt-3">
                <button type="button" onclick="closeAvatarCropper()" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold cursor-pointer">
                    Batal
                </button>
                <button type="button" onclick="applyAvatarCrop()" class="px-4 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-bold cursor-pointer">
                    OK, Terapkan
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>
<script>
    let avatarCropper = null;

    function openAvatarCropper(event) {
        const file = event.target.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function(e) {
            const img = document.getElementById('avatarCropperImage');
            img.src = e.target.result;
            const modal = document.getElementById('avatarCropperModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            if (avatarCropper) avatarCropper.destroy();
            avatarCropper = new Cropper(img, {
                aspectRatio: 1,
                viewMode: 1,
                autoCropArea: 1,
            });
        };
        reader.readAsDataURL(file);
    }

    function closeAvatarCropper() {
        const modal = document.getElementById('avatarCropperModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        if (avatarCropper) {
            avatarCropper.destroy();
            avatarCropper = null;
        }
    }

    function applyAvatarCrop() {
        if (!avatarCropper) return;
        const canvas = avatarCropper.getCroppedCanvas({ width: 300, height: 300 });
        const dataUrl = canvas.toDataURL('image/jpeg', 0.9);
        document.getElementById('croppedAvatarInput').value = dataUrl;

        const previewImg = document.getElementById('avatarPreviewImg');
        previewImg.src = dataUrl;
        previewImg.classList.remove('hidden');
        const initials = document.getElementById('avatarInitials');
        if (initials) initials.classList.add('hidden');

        closeAvatarCropper();
    }
</script>
@endpush
