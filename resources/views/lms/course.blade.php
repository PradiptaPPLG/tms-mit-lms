@extends('layouts.lms')

@section('title', $course->title)
@section('page_title', $course->title)
@section('page_subtitle', $course->category . ' • ' . $course->level . ' • ' . $course->instructor_name)

@section('content')
    <div class="mb-4">
        <a href="{{ route('lms.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-red-600 transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Kembali ke Program Saya
        </a>
    </div>

    <!-- Header Ringkasan Kelas -->
    <div class="mas-card p-5 sm:p-6 mb-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
            <div class="space-y-2 max-w-2xl">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-2.5 py-1 rounded-lg bg-red-50 text-red-600 text-xs font-bold">{{ $course->category }}</span>
                    <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-semibold">{{ $course->level }}</span>
                    <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-semibold">{{ $course->duration_hours }} Jam</span>
                </div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900">{{ $course->title }}</h2>
                <p class="text-sm text-slate-600 leading-relaxed">{{ $course->description }}</p>
            </div>

            @if($firstTopic)
                <a href="{{ route('lms.topic', [$course->slug, $firstTopic->id]) }}"
                   class="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-bold transition shadow-sm shrink-0">
                    <i data-lucide="play-circle" class="w-4 h-4"></i>
                    <span>Mulai Belajar</span>
                </a>
            @endif
        </div>
    </div>

    <!-- Daftar Topik -->
    <div class="mas-card overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <h3 class="text-sm font-bold text-slate-900">Daftar Topik Pembelajaran</h3>
            <span class="text-xs text-slate-500">{{ $course->topics->count() }} Topik</span>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse($course->topics as $topic)
                <a href="{{ route('lms.topic', [$course->slug, $topic->id]) }}"
                   class="flex items-center justify-between gap-3 px-5 py-4 hover:bg-slate-50 transition group">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-9 h-9 rounded-xl bg-red-50 text-red-600 flex items-center justify-center font-bold text-xs shrink-0">
                            {{ $loop->iteration }}
                        </div>
                        <div class="min-w-0">
                            <div class="text-sm font-bold text-slate-900 group-hover:text-red-600 truncate">{{ $topic->title }}</div>
                            @if($topic->summary)
                                <div class="text-xs text-slate-500 truncate">{{ $topic->summary }}</div>
                            @endif
                        </div>
                    </div>
                    <span class="text-xs font-semibold text-slate-400 group-hover:text-red-600 flex items-center gap-1 shrink-0">
                        <span>Buka Topik</span>
                        <i data-lucide="chevron-right" class="w-4 h-4"></i>
                    </span>
                </a>
            @empty
                <div class="p-8 text-center text-xs text-slate-400">Belum ada topik pada program ini.</div>
            @endforelse
        </div>
    </div>
@endsection
