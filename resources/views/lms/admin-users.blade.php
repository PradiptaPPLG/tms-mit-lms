@extends('layouts.lms')

@section('title', $pageTitle)
@section('page_title', $pageTitle)
@section('page_subtitle', 'Kelola data master ' . $targetRole . ' pada sistem MIT-LMS')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Form Tambah -->
        <div class="lg:col-span-4 mas-card p-5">
            <div class="flex items-center gap-2.5 mb-4 pb-3 border-b border-slate-100">
                <div class="w-8 h-8 rounded-xl bg-red-50 text-red-600 flex items-center justify-center">
                    <i data-lucide="user-plus" class="w-4 h-4"></i>
                </div>
                <h2 class="text-sm font-bold text-slate-900">Tambah {{ ucfirst($targetRole) }}</h2>
            </div>

            <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-3">
                @csrf
                <input type="hidden" name="role" value="{{ $targetRole }}">

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" required placeholder="Nama lengkap..."
                           class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-red-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Username</label>
                    <input type="text" name="username" required placeholder="contoh: budi_mit"
                           class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-mono focus:outline-none focus:border-red-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Email</label>
                    <input type="email" name="email" required placeholder="email@mit.id"
                           class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-red-500">
                </div>
                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">No. HP</label>
                        <input type="text" name="phone" placeholder="08..."
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-red-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Instansi / Sekolah</label>
                        <input type="text" name="institution" placeholder="SMKN / TMS"
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-red-500">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Password Awal</label>
                    <input type="password" name="password" value="password" required
                           class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-red-500">
                </div>

                <button type="submit" class="w-full py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-bold transition">
                    Simpan {{ ucfirst($targetRole) }}
                </button>
            </form>
        </div>

        <!-- Daftar Data Master -->
        <div class="lg:col-span-8 mas-card overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900">Daftar {{ ucfirst($targetRole) }}</h3>
                <span class="text-xs font-semibold text-slate-500">{{ $users->count() }} Terdaftar</span>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($users as $u)
                    <div class="px-5 py-3.5 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-9 h-9 rounded-xl bg-slate-100 text-slate-700 font-bold text-xs flex items-center justify-center shrink-0">
                                {{ strtoupper(substr($u->name, 0, 2)) }}
                            </div>
                            <div class="min-w-0">
                                <div class="text-sm font-bold text-slate-900 truncate">{{ $u->name }}</div>
                                <div class="text-[11px] text-slate-500 truncate">
                                    <span class="font-mono">{{ '@' . $u->username }}</span> • {{ $u->email }} • {{ $u->institution ?: '-' }}
                                </div>
                            </div>
                        </div>

                        <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Hapus {{ $u->name }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="p-2 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition" title="Hapus">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </form>
                    </div>
                @empty
                    <div class="p-8 text-center text-xs text-slate-400">Belum ada data {{ $targetRole }}.</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
