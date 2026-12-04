@extends('layouts.lms')

@section('title', 'Kelola Kurikulum')
@section('page_title', 'Kelola Program & Kurikulum MIT')
@section('page_subtitle', 'Tambah program pelatihan, topik pembelajaran, dan materi baru')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Form 1: Tambah Program Pelatihan -->
        <div class="mas-card p-5">
            <div class="flex items-center gap-2 mb-4">
                <div class="w-8 h-8 rounded-xl bg-red-50 text-tms-red flex items-center justify-center">
                    <i data-lucide="graduation-cap" class="w-4 h-4"></i>
                </div>
                <h2 class="text-sm font-bold text-slate-900">1. Tambah Program Pelatihan</h2>
            </div>

            <form action="{{ route('lms.courses.store') }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Program / Bootcamp</label>
                    <input type="text" name="title" required placeholder="Contoh: Bootcamp React & Next.js"
                           class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-tms-red">
                </div>
                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kategori</label>
                        <select name="category" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-tms-red">
                            <option value="Bootcamp">Bootcamp</option>
                            <option value="Bimbingan Teknologi">Bimbingan Teknologi</option>
                            <option value="Pelatihan">Pelatihan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Durasi (Jam)</label>
                        <input type="number" name="duration_hours" value="16" min="1" required
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-tms-red">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Level</label>
                        <input type="text" name="level" value="Pemula - Menengah" required
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-tms-red">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Instruktur</label>
                        <input type="text" name="instructor_name" value="Tim Instruktur MIT" required
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-tms-red">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi Singkat</label>
                    <textarea name="description" rows="2" placeholder="Deskripsi program pelatihan..."
                              class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-tms-red"></textarea>
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-tms-red hover:bg-tms-redDark text-white text-xs font-bold transition">
                    Simpan Program
                </button>
            </form>
        </div>

        <!-- Form 2: Tambah Topik -->
        <div class="mas-card p-5">
            <div class="flex items-center gap-2 mb-4">
                <div class="w-8 h-8 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center">
                    <i data-lucide="folder-plus" class="w-4 h-4"></i>
                </div>
                <h2 class="text-sm font-bold text-slate-900">2. Tambah Topik Kelas</h2>
            </div>

            <form action="{{ route('lms.topics.store') }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Pilih Program</label>
                    <select name="course_id" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-tms-red">
                        @foreach($courses as $c)
                            <option value="{{ $c->id }}">{{ $c->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Topik</label>
                    <input type="text" name="title" required placeholder="Contoh: Topik 4: Deployment ke Server"
                           class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-tms-red">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Ringkasan Topik</label>
                    <textarea name="summary" rows="3" placeholder="Penjelasan singkat apa yang dipelajari pada topik ini..."
                              class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-tms-red"></textarea>
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold transition">
                    Simpan Topik
                </button>
            </form>
        </div>

        <!-- Form 3: Tambah Materi -->
        <div class="mas-card p-5">
            <div class="flex items-center gap-2 mb-4">
                <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <i data-lucide="file-plus-2" class="w-4 h-4"></i>
                </div>
                <h2 class="text-sm font-bold text-slate-900">3. Tambah Materi Belajar</h2>
            </div>

            <form action="{{ route('lms.materials.store') }}" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Pilih Topik</label>
                    <select name="topic_id" required class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-tms-red">
                        @foreach($courses as $c)
                            <optgroup label="{{ $c->title }}">
                                @foreach($c->topics as $t)
                                    <option value="{{ $t->id }}">{{ $t->title }}</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Materi</label>
                    <input type="text" name="title" required placeholder="Contoh: Konfigurasi Nginx & SSL"
                           class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-tms-red">
                </div>
                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tipe</label>
                        <select name="type" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-tms-red">
                            <option value="article">Article</option>
                            <option value="video">Video</option>
                            <option value="modul">Modul</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Durasi (Menit)</label>
                        <input type="number" name="duration_minutes" value="15" min="1" required
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-tms-red">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Isi Materi (HTML / Teks)</label>
                    <textarea name="content" rows="3" required placeholder="<p>Tuliskan isi materi pembelajaran di sini...</p>"
                              class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-tms-red"></textarea>
                </div>
                <button type="submit" class="w-full py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">
                    Simpan Materi
                </button>
            </form>
        </div>
    </div>

    <!-- Ringkasan Daftar Program -->
    <div class="mas-card overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-900">Daftar Program Pelatihan Aktif</h3>
            <span class="text-xs text-slate-500">{{ $courses->count() }} Program</span>
        </div>
        <div class="divide-y divide-slate-100">
            @foreach($courses as $c)
                <div class="px-5 py-3.5 flex items-center justify-between gap-3">
                    <div class="min-w-0">
                        <div class="text-sm font-bold text-slate-900 truncate">{{ $c->title }}</div>
                        <div class="text-xs text-slate-500">{{ $c->category }} • {{ $c->topics->count() }} Topik • {{ $c->topics->flatMap->materials->count() }} Materi</div>
                    </div>
                    <a href="{{ route('lms.course', $c->slug) }}" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-tms-red hover:text-white text-xs font-semibold text-slate-700 transition shrink-0">
                        Buka
                    </a>
                </div>
            @endforeach
        </div>
    </div>
@endsection
