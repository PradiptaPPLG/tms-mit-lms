@extends('layouts.lms')

@section('title', $course->title)
@section('page_title', $course->title)
@section('page_subtitle', $course->category . ' • ' . $course->level . ' • ' . $course->instructor_name)

@section('content')
    <div class="mb-4">
        <a href="{{ route('lms.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-tms-red transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Kembali ke Katalog Pelatihan
        </a>
    </div>

    <!-- Header Ringkasan Kelas -->
    <div class="mas-card p-5 sm:p-6 mb-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
            <div class="space-y-2 max-w-2xl">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-2.5 py-1 rounded-lg bg-red-50 text-tms-redDark text-xs font-bold">{{ $course->category }}</span>
                    <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-semibold">{{ $course->level }}</span>
                    <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-semibold">{{ $course->duration_hours }} Jam</span>
                </div>
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900">{{ $course->title }}</h2>
                <p class="text-sm text-slate-600 leading-relaxed">{{ $course->description }}</p>
            </div>

            <div class="bg-slate-50 border border-slate-200 rounded-2xl p-4 min-w-[250px] space-y-3">
                <div class="flex items-center justify-between text-xs">
                    <span class="text-slate-500 font-medium">Progres Kelas</span>
                    <span class="font-bold text-slate-900">{{ $completedCount }}/{{ $totalMaterials }} Materi ({{ $progressPercent }}%)</span>
                </div>
                <div class="w-full h-2 bg-slate-200 rounded-full overflow-hidden">
                    <div class="h-full {{ $progressPercent === 100 ? 'bg-emerald-500' : 'bg-tms-red' }} rounded-full" style="width: {{ $progressPercent }}%"></div>
                </div>
                @if($firstMaterial)
                    <a href="{{ route('lms.material', [$course->slug, $firstMaterial->id]) }}"
                       class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-tms-red hover:bg-tms-redDark text-white text-xs font-bold transition shadow-sm">
                        <i data-lucide="play-circle" class="w-4 h-4"></i>
                        <span>{{ $completedCount > 0 ? 'Lanjutkan Materi' : 'Mulai Belajar Sekarang' }}</span>
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Daftar Topik & Materi -->
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="text-base font-bold text-slate-900">Kurikulum &amp; Daftar Topik</h3>
            <span class="text-xs text-slate-500">{{ $course->topics->count() }} Topik Pembelajaran</span>
        </div>

        @forelse($course->topics as $topic)
            <div class="mas-card overflow-hidden">
                <div class="bg-slate-50/80 px-5 py-4 border-b border-slate-200/80 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div>
                        <h4 class="text-sm sm:text-base font-bold text-slate-900">{{ $topic->title }}</h4>
                        @if($topic->summary)
                            <p class="text-xs text-slate-500 mt-0.5">{{ $topic->summary }}</p>
                        @endif
                    </div>
                    <span class="text-[11px] font-semibold text-slate-600 bg-white border border-slate-200 px-2.5 py-1 rounded-lg self-start sm:self-center shrink-0">
                        {{ $topic->materials->count() }} Materi
                    </span>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse($topic->materials as $material)
                        @php
                            $done = in_array($material->id, $completedIds, true);
                        @endphp
                        <a href="{{ route('lms.material', [$course->slug, $material->id]) }}"
                           class="flex items-center justify-between gap-3 px-5 py-3.5 hover:bg-slate-50 transition group">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-8 h-8 rounded-xl flex items-center justify-center shrink-0 {{ $done ? 'bg-emerald-100 text-emerald-600' : 'bg-slate-100 text-slate-500 group-hover:bg-red-50 group-hover:text-tms-red' }}">
                                    @if($done)
                                        <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                                    @elseif($material->type === 'video')
                                        <i data-lucide="play" class="w-4 h-4"></i>
                                    @elseif($material->type === 'modul')
                                        <i data-lucide="file-text" class="w-4 h-4"></i>
                                    @else
                                        <i data-lucide="book-open" class="w-4 h-4"></i>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <div class="text-sm font-semibold text-slate-800 group-hover:text-tms-red truncate">
                                        {{ $material->title }}
                                    </div>
                                    <div class="text-[11px] text-slate-500 flex items-center gap-2">
                                        <span class="uppercase font-bold text-[10px] text-slate-400">{{ $material->type }}</span>
                                        <span>•</span>
                                        <span>{{ $material->duration_minutes }} menit</span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex items-center gap-3 shrink-0">
                                @if(auth()->user()?->isAdmin())
                                    <a href="{{ route('lms.builder.edit', $material->id) }}"
                                       onclick="event.stopPropagation();"
                                       class="px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-slate-900 hover:text-white text-[11px] font-semibold text-slate-700 transition">
                                        Edit Canvas
                                    </a>
                                @endif
                                <span class="text-xs font-semibold {{ $done ? 'text-emerald-600' : 'text-slate-400 group-hover:text-tms-red' }} flex items-center gap-1">
                                    <span>{{ $done ? 'Selesai' : 'Buka' }}</span>
                                    <i data-lucide="chevron-right" class="w-4 h-4"></i>
                                </span>
                            </div>
                        </a>
                    @empty
                        <div class="px-5 py-4 text-xs text-slate-400 italic">Belum ada materi pada topik ini.</div>
                    @endforelse
                </div>
            </div>
        @empty
            <div class="mas-card p-8 text-center text-sm text-slate-500">
                Belum ada topik pada program pelatihan ini.
            </div>
        @endforelse
    </div>
@endsection
