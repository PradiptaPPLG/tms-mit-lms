@extends('layouts.lms')

@section('title', 'Profil Saya')
@section('page_title', 'Profil & Biodata')
@section('page_subtitle', 'Kelola informasi biodata dasar akun MIT-LMS Anda')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Kartu Ringkasan Profil -->
        <div class="lg:col-span-4 mas-card p-6 space-y-5">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-2xl {{ $user->isAdmin() ? 'bg-slate-900 text-white' : 'bg-red-50 text-red-600 border border-red-200' }} flex items-center justify-center font-black text-xl shrink-0">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
                <div class="min-w-0">
                    <h2 class="text-base font-extrabold text-slate-900 truncate">{{ $user->name }}</h2>
                    <div class="text-xs text-slate-500 font-mono truncate">{{ '@' . ($user->username ?? 'user') }}</div>
                    <span class="inline-block mt-1.5 px-2.5 py-0.5 rounded-md text-[10px] font-bold uppercase {{ $user->isAdmin() ? 'bg-slate-900 text-white' : 'bg-red-50 text-red-600 border border-red-200' }}">
                        {{ $user->isAdmin() ? 'Admin / Instruktur' : 'Peserta Pelatihan' }}
                    </span>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-100 space-y-2.5 text-xs">
                <div class="flex items-center justify-between">
                    <span class="text-slate-500">Email</span>
                    <span class="font-semibold text-slate-800 truncate max-w-[180px]">{{ $user->email }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-500">Asal Instansi</span>
                    <span class="font-semibold text-slate-800 truncate max-w-[180px]">{{ $user->institution ?: '-' }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-500">No. HP</span>
                    <span class="font-semibold text-slate-800">{{ $user->phone ?: '-' }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-slate-500">Materi Diselesaikan</span>
                    <span class="font-bold text-emerald-600">{{ $completedCount }} Materi</span>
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

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Minat / Bidang Pelatihan</label>
                    <input type="text" name="interest" value="{{ old('interest', $user->interest) }}" placeholder="Contoh: AI, Web Development, UI/UX"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold focus:outline-none focus:border-red-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Bio Singkat</label>
                    <textarea name="bio" rows="3" placeholder="Ceritakan singkat tentang diri Anda..."
                              class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-red-500">{{ old('bio', $user->bio) }}</textarea>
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
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-bold transition shadow-sm flex items-center gap-2">
                        <i data-lucide="save" class="w-4 h-4"></i>
                        <span>Simpan Biodata</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
