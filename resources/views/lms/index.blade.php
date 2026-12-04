@extends('layouts.lms')

@section('title', 'Katalog Pelatihan')
@section('page_title', 'Katalog Pelatihan & Bootcamp')
@section('page_subtitle', 'Program Bimbingan Teknologi MIT • PT. Teknologi Multi Sistem')

@section('content')
    @php
        $overallPercent = $totalMaterialsAll > 0 ? (int) round(($totalCompletedAll / $totalMaterialsAll) * 100) : 0;
    @endphp

    <!-- Hero Banner + Ringkasan Progres -->
    <div class="rounded-2xl bg-gradient-to-br from-tms-black via-slate-900 to-tms-redDarker text-white p-6 sm:p-8 mb-6 shadow-lg relative overflow-hidden">
        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/10 border border-white/15 text-xs font-semibold text-red-200 mb-3">
                    <i data-lucide="sparkles" class="w-3.5 h-3.5"></i>
                    MIT Learning Management System
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold tracking-tight leading-snug mb-2">
                    Tingkatkan Skill Teknologi Bersama Bootcamp &amp; Bimtek MIT
                </h2>
                <p class="text-sm text-slate-300 leading-relaxed">
                    Pelajari materi terstruktur mulai dari Topik 1 hingga proyek akhir, pantau progres belajar secara real-time, dan kuasai stack industri.
                </p>
            </div>

            <div class="bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl p-4 sm:p-5 min-w-[240px]">
                <div class="flex items-center justify-between text-xs text-slate-300 mb-1.5">
                    <span>Progres Belajar Kamu</span>
                    <span class="font-bold text-white">{{ $overallPercent }}%</span>
                </div>
                <div class="w-full h-2.5 bg-white/15 rounded-full overflow-hidden mb-3">
                    <div class="h-full bg-gradient-to-r from-emerald-400 to-emerald-500 rounded-full transition-all" style="width: {{ $overallPercent }}%"></div>
                </div>
                <div class="grid grid-cols-2 gap-3 text-xs">
                    <div class="bg-black/20 rounded-xl p-2.5">
                        <div class="text-slate-400">Program</div>
                        <div class="text-base font-bold text-white">{{ $courses->count() }} Kelas</div>
                    </div>
                    <div class="bg-black/20 rounded-xl p-2.5">
                        <div class="text-slate-400">Selesai</div>
                        <div class="text-base font-bold text-emerald-400">{{ $totalCompletedAll }}/{{ $totalMaterialsAll }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter Kategori & Pencarian -->
    <div class="mas-card p-4 mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
        <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-1 md:pb-0">
            <a href="{{ route('lms.index', ['q' => $search]) }}"
               class="px-3.5 py-2 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ $category === 'all' ? 'bg-tms-red text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                Semua Program
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('lms.index', ['category' => $cat, 'q' => $search]) }}"
                   class="px-3.5 py-2 rounded-xl text-xs font-semibold whitespace-nowrap transition {{ $category === $cat ? 'bg-tms-red text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                    {{ $cat }}
                </a>
            @endforeach
        </div>

        <form action="{{ route('lms.index') }}" method="GET" class="flex items-center gap-2 w-full md:w-72">
            @if($category !== 'all')
                <input type="hidden" name="category" value="{{ $category }}">
            @endif
            <div class="relative flex-1">
                <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                <input type="text" name="q" value="{{ $search }}" placeholder="Cari kelas atau instruktur..."
                       class="w-full pl-9 pr-3 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:border-tms-red">
            </div>
            <button type="submit" class="px-3.5 py-2 rounded-xl bg-slate-900 text-white text-xs font-semibold hover:bg-slate-800 transition">
                Cari
            </button>
        </form>
    </div>

    <!-- Grid Program Pelatihan -->
    @if($courses->isEmpty())
        <div class="mas-card p-10 text-center">
            <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                <i data-lucide="book-open" class="w-6 h-6"></i>
            </div>
            <h3 class="text-base font-bold text-slate-800 mb-1">Belum ada program pelatihan</h3>
            <p class="text-xs text-slate-500 mb-4">Coba ubah kata kunci pencarian atau tambahkan kelas baru di menu Kelola Kurikulum.</p>
            <a href="{{ route('lms.manage') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-tms-red text-white text-xs font-semibold">
                <i data-lucide="plus" class="w-4 h-4"></i> Tambah Program
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($courses as $course)
                <div class="mas-card mas-card-hover flex flex-col overflow-hidden">
                    <div class="h-2 bg-gradient-to-r from-tms-red to-tms-redDarker"></div>
                    <div class="p-5 flex-1 flex flex-col">
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <span class="px-2.5 py-1 rounded-lg bg-red-50 text-tms-redDark text-[11px] font-bold">
                                {{ $course->category }}
                            </span>
                            <span class="text-[11px] font-medium text-slate-500 flex items-center gap-1">
                                <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                                {{ $course->duration_hours }} Jam
                            </span>
                        </div>

                        <h3 class="text-base font-bold text-slate-900 leading-snug mb-2">
                            {{ $course->title }}
                        </h3>
                        <p class="text-xs text-slate-600 line-clamp-3 leading-relaxed mb-4">
                            {{ $course->description }}
                        </p>

                        <div class="mt-auto space-y-3 pt-3 border-t border-slate-100">
                            <div class="flex items-center justify-between text-[11px] text-slate-500">
                                <span class="flex items-center gap-1.5 font-medium text-slate-700">
                                    <i data-lucide="user-check" class="w-3.5 h-3.5 text-slate-400"></i>
                                    {{ $course->instructor_name }}
                                </span>
                                <span>{{ $course->topics->count() }} Topik · {{ $course->total_materials }} Materi</span>
                            </div>

                            <div>
                                <div class="flex items-center justify-between text-[11px] mb-1">
                                    <span class="text-slate-500 font-medium">Progres</span>
                                    <span class="font-bold {{ $course->progress_percent === 100 ? 'text-emerald-600' : 'text-slate-800' }}">
                                        {{ $course->progress_percent }}%
                                    </span>
                                </div>
                                <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full {{ $course->progress_percent === 100 ? 'bg-emerald-500' : 'bg-tms-red' }} rounded-full"
                                         style="width: {{ $course->progress_percent }}%"></div>
                                </div>
                            </div>

                            <a href="{{ route('lms.course', $course->slug) }}"
                               class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-tms-red text-white text-xs font-semibold transition">
                                <span>{{ $course->completed_materials > 0 ? 'Lanjutkan Belajar' : 'Lihat Kurikulum' }}</span>
                                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
