@extends('layouts.lms')

@section('title', 'Kelola Kurikulum')
@section('page_title', 'Kelola Kurikulum')
@section('page_subtitle', 'Tambah program pelatihan dan kelola topik serta peserta di dalamnya')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Form Tambah Program Pelatihan (Hanya tambah program) -->
        <div class="lg:col-span-4 mas-card p-5">
            <div class="flex items-center gap-2.5 mb-4 pb-3 border-b border-slate-100">
                <div class="w-8 h-8 rounded-xl bg-red-50 text-red-600 flex items-center justify-center">
                    <i data-lucide="graduation-cap" class="w-4 h-4"></i>
                </div>
                <h2 class="text-sm font-bold text-slate-900">Tambah Program Pelatihan</h2>
            </div>

            <form action="{{ route('pembimbing.courses.store') }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Program / Keahlian</label>
                    <input type="text" name="title" required placeholder="Contoh: Dasar-Dasar HTML & Web"
                           class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-red-500">
                </div>
                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Kategori</label>
                        <select name="category" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-red-500">
                            <option value="Bootcamp">Bootcamp</option>
                            <option value="Bimbingan Teknologi">Bimbingan Teknologi</option>
                            <option value="Pelatihan">Pelatihan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Durasi (Jam)</label>
                        <input type="number" name="duration_hours" value="16" min="1" required
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-red-500">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Level</label>
                    <input type="text" name="level" value="Pemula - Menengah" required
                           class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-red-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Singkat</label>
                    <textarea name="description" rows="3" placeholder="Deskripsi program pelatihan..."
                              class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-red-500"></textarea>
                </div>

                <button type="submit" class="w-full py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-bold transition">
                    Simpan Program
                </button>
            </form>
        </div>

        <!-- Daftar Program Pelatihan Milik Pembimbing -->
        <div class="lg:col-span-8 mas-card overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Daftar Kurikulum Saya</h3>
                    <p class="text-[11px] text-slate-500">Klik program untuk menambah topik, mengedit canvas, dan memilih peserta</p>
                </div>
                <span class="text-xs font-semibold text-slate-500">{{ $courses->count() }} Program</span>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($courses as $c)
                    <a href="{{ route('pembimbing.course.show', $c->id) }}"
                       class="px-5 py-4 flex items-center justify-between gap-3 hover:bg-slate-50 transition group">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="px-2 py-0.5 rounded-md bg-red-50 text-red-600 text-[10px] font-bold">{{ $c->category }}</span>
                                <span class="text-[11px] text-slate-400">{{ $c->duration_hours }} Jam</span>
                            </div>
                            <div class="text-sm font-extrabold text-slate-900 group-hover:text-red-600 truncate">{{ $c->title }}</div>
                            <div class="text-xs text-slate-500 mt-0.5">
                                {{ $c->topics->count() }} Topik • {{ $c->students->count() }} Peserta
                            </div>
                        </div>

                        <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-slate-100 group-hover:bg-red-600 group-hover:text-white text-xs font-semibold text-slate-700 transition shrink-0">
                            <span>Kelola</span>
                            <i data-lucide="chevron-right" class="w-4 h-4"></i>
                        </span>
                    </a>
                @empty
                    <div class="p-10 text-center text-xs text-slate-400">
                        Belum ada program pelatihan. Tambahkan program pertama Anda di form sebelah kiri.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
