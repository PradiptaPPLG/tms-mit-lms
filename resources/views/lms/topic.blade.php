@extends('layouts.lms')

@section('title', $topic->title . ' • ' . $course->title)
@section('page_title', $topic->title)
@section('page_subtitle', $course->title . ' • Pembimbing: ' . ($course->instructor_name ?? 'Tim MIT'))

@section('content')
    <div class="mb-4 flex items-center justify-between gap-3 flex-wrap">
        <a href="{{ route('lms.course', $course->slug) }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-red-600 transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Kembali ke Daftar Topik
        </a>

        <span class="px-3 py-1 rounded-full text-xs font-bold {{ $isTopicCompleted ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
            {{ $isTopicCompleted ? 'Topik Selesai' : 'Sedang Dipelajari' }}
        </span>
    </div>

    <!-- Course Progress Bar di Atas (ala Bitt) -->
    <div class="mas-card p-4 sm:p-5 mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-2.5">
            <div class="min-w-0">
                <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Progres Kursus</div>
                <div class="text-sm sm:text-base font-extrabold text-slate-900 truncate">{{ $course->title }}</div>
            </div>
            <div class="flex items-center gap-2 shrink-0">
                <span class="text-xs font-semibold text-slate-500">{{ $completedCount }}/{{ $totalTopics }} Topik</span>
                <span class="px-2.5 py-0.5 rounded-full text-xs font-extrabold {{ $progressPercent === 100 ? 'bg-emerald-100 text-emerald-700' : 'bg-red-50 text-red-600' }}">
                    {{ $progressPercent }}%
                </span>
            </div>
        </div>
        <div class="w-full h-2.5 bg-slate-100 rounded-full overflow-hidden">
            <div class="h-full rounded-full transition-all duration-300 {{ $progressPercent === 100 ? 'bg-emerald-500' : 'bg-gradient-to-r from-red-500 to-red-600' }}"
                 style="width: {{ $progressPercent }}%"></div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Konten Utama Topik -->
        <div class="lg:col-span-8 space-y-5">
            <div class="mas-card p-6 sm:p-8">
                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 mb-2">{{ $topic->title }}</h2>
                @if($topic->summary)
                    <p class="text-xs sm:text-sm text-slate-500 mb-6">{{ $topic->summary }}</p>
                @endif

                @if(is_array($topic->blocks) && count($topic->blocks) > 0)
                    <div class="space-y-5">
                        @foreach($topic->blocks as $block)
                            @php $bType = $block['type'] ?? 'text'; @endphp

                            @if($bType === 'header')
                                <div class="rounded-2xl bg-gradient-to-r from-slate-900 to-red-900 text-white p-5 overflow-hidden">
                                    <h3 class="text-lg sm:text-xl font-extrabold break-words" style="overflow-wrap: anywhere;">{{ $block['text'] ?? '' }}</h3>
                                    @if(!empty($block['subtitle']))
                                        <p class="text-xs text-slate-200 mt-1 break-words" style="overflow-wrap: anywhere;">{{ $block['subtitle'] }}</p>
                                    @endif
                                </div>

                            @elseif($bType === 'text')
                                <div class="prose-lms text-sm sm:text-base text-slate-700 leading-relaxed break-words" style="overflow-wrap: anywhere;">
                                    {!! preg_replace('/\s+on\w+\s*=\s*(["\']).*?\1/i', '', strip_tags($block['text'] ?? '', '<p><br><b><i><u><strong><em><ul><ol><li><a><h1><h2><h3><h4><code><pre>')) !!}
                                </div>

                            @elseif($bType === 'youtube')
                                @php
                                    $ytUrl = $block['url'] ?? '';
                                    preg_match('/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/', $ytUrl, $m);
                                    $ytId = $m[1] ?? null;
                                @endphp
                                <div class="space-y-2">
                                    @if($ytId)
                                        <div class="rounded-2xl overflow-hidden aspect-video bg-slate-900 shadow-sm">
                                            <iframe class="w-full h-full" src="https://www.youtube.com/embed/{{ $ytId }}" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                                        </div>
                                    @endif
                                    <div class="flex items-center justify-between gap-2 flex-wrap">
                                        @if(!empty($block['caption']))
                                            <p class="text-xs text-slate-500 italic">{{ $block['caption'] }}</p>
                                        @endif
                                        @if(!empty($ytUrl))
                                            <a href="{{ $ytUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs font-bold text-red-600 hover:underline">
                                                <i data-lucide="external-link" class="w-3.5 h-3.5"></i> Buka di YouTube
                                            </a>
                                        @endif
                                    </div>
                                </div>

                            @elseif($bType === 'photo' && !empty($block['url']))
                                <figure class="space-y-2">
                                    <div class="rounded-2xl overflow-hidden border border-slate-200 bg-slate-50">
                                        <img src="{{ $block['url'] }}" alt="{{ $block['caption'] ?? 'Foto Materi' }}" class="w-full max-h-96 object-contain mx-auto">
                                    </div>
                                    @if(!empty($block['caption']))
                                        <figcaption class="text-xs text-slate-500 text-center">{{ $block['caption'] }}</figcaption>
                                    @endif
                                </figure>

                            @elseif($bType === 'task_file' && !empty($block['url']))
                                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4 flex items-center justify-between gap-3 flex-wrap">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-10 h-10 rounded-xl bg-red-50 text-red-600 flex items-center justify-center shrink-0">
                                            <i data-lucide="file-text" class="w-5 h-5"></i>
                                        </div>
                                        <div class="min-w-0">
                                            <div class="text-xs font-extrabold text-slate-900 truncate">{{ $block['name'] ?? 'File Soal / Modul' }}</div>
                                            @if(!empty($block['caption']))
                                                <div class="text-[11px] text-slate-500">{{ $block['caption'] }}</div>
                                            @endif
                                        </div>
                                    </div>
                                    <a href="{{ $block['url'] }}" download class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-red-600 text-white text-xs font-bold transition shrink-0">
                                        <i data-lucide="download" class="w-3.5 h-3.5"></i> Unduh Soal
                                    </a>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @else
                    <div class="py-8 text-center text-xs text-slate-400">
                        Pembimbing belum menambahkan konten pada topik ini.
                    </div>
                @endif

                <!-- Navigasi & Tandai Selesai -->
                <div class="mt-8 pt-6 border-t border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        @if($prevTopic)
                            <a href="{{ route('lms.topic', [$course->slug, $prevTopic->id]) }}"
                               class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                                <i data-lucide="chevron-left" class="w-4 h-4"></i>
                                Topik Sebelumnya
                            </a>
                        @endif
                    </div>

                    <div class="flex items-center gap-2.5 flex-wrap">
                        <form action="{{ route('lms.topic.toggle', [$course->slug, $topic->id]) }}" method="POST">
                            @csrf
                            @if(!$isTopicCompleted && $nextTopic)
                                <input type="hidden" name="next_url" value="{{ route('lms.topic', [$course->slug, $nextTopic->id]) }}">
                            @endif
                            <button type="submit"
                                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-xs font-bold transition shadow-sm {{ $isTopicCompleted ? 'bg-slate-100 text-slate-700 hover:bg-slate-200' : 'bg-emerald-600 hover:bg-emerald-700 text-white' }}">
                                <i data-lucide="{{ $isTopicCompleted ? 'rotate-ccw' : 'check-circle-2' }}" class="w-4 h-4"></i>
                                <span>{{ $isTopicCompleted ? 'Batalkan Selesai' : ($nextTopic ? 'Selesai & Lanjut' : 'Tandai Selesai') }}</span>
                            </button>
                        </form>

                        @if($nextTopic && $isTopicCompleted)
                            <a href="{{ route('lms.topic', [$course->slug, $nextTopic->id]) }}"
                               class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-bold transition">
                                Topik Berikutnya
                                <i data-lucide="chevron-right" class="w-4 h-4"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Upload Tugas Peserta (Jika diaktifkan pembimbing) -->
            @if($topic->allow_task_upload)
                <div class="mas-card p-6 space-y-4 border-l-4 border-l-emerald-500">
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900 flex items-center gap-2">
                            <i data-lucide="upload-cloud" class="w-4 h-4 text-emerald-600"></i>
                            <span>{{ $topic->task_title ?: 'Upload Tugas Peserta' }}</span>
                        </h3>
                        <p class="text-xs text-slate-500 mt-0.5">Unggah file hasil pengerjaan tugas Anda untuk diperiksa oleh pembimbing.</p>
                    </div>

                    <form action="{{ route('lms.topic.submit', [$course->slug, $topic->id]) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                        @csrf
                        <input type="file" name="task_file" required
                               class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-slate-900 file:text-white hover:file:bg-red-600">
                        <textarea name="notes" rows="2" placeholder="Catatan tambahan untuk pembimbing (opsional)..."
                                  class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-red-500"></textarea>
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">
                            Kumpulkan Tugas
                        </button>
                    </form>

                    @if($mySubmissions->isNotEmpty())
                        <div class="pt-3 border-t border-slate-100 space-y-2">
                            <div class="text-xs font-bold text-slate-700">Riwayat Pengumpulan Anda:</div>
                            @foreach($mySubmissions as $sub)
                                <div class="flex items-center justify-between gap-2 bg-slate-50 px-3 py-2 rounded-xl border border-slate-200 text-xs">
                                    <span class="font-semibold text-slate-800 truncate">{{ $sub->file_name }}</span>
                                    <a href="{{ $sub->file_path }}" download class="text-red-600 font-bold shrink-0">Unduh</a>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif
        </div>

        <!-- Sidebar Daftar Topik -->
        <div class="lg:col-span-4 mas-card overflow-hidden">
            <div class="px-5 py-4 bg-slate-50 border-b border-slate-200">
                <h3 class="text-sm font-bold text-slate-900">Daftar Topik Kelas</h3>
                <p class="text-[11px] text-slate-500 mt-0.5">{{ $course->topics->count() }} Topik Pembelajaran</p>
            </div>
            <div class="p-3 space-y-1">
                @foreach($course->topics as $t)
                    @php $tDone = in_array($t->id, $completedTopicIds, true); @endphp
                    <a href="{{ route('lms.topic', [$course->slug, $t->id]) }}"
                       class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-xs transition {{ $t->id === $topic->id ? 'bg-red-50 text-red-600 font-bold border border-red-200' : 'text-slate-600 hover:bg-slate-50' }}">
                        <i data-lucide="{{ $tDone ? 'check-circle-2' : ($t->id === $topic->id ? 'play-circle' : 'book-open') }}"
                           class="w-4 h-4 shrink-0 {{ $tDone ? 'text-emerald-600' : '' }}"></i>
                        <span class="truncate">{{ $t->title }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
@endsection
