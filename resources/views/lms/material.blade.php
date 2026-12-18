@extends('layouts.lms')

@section('title', $material->title . ' • ' . $course->title)
@section('page_title', $material->title)
@section('page_subtitle', $course->title . ' • ' . $material->topic->title)

@section('content')
    <div class="mb-4 flex items-center justify-between gap-3 flex-wrap">
        <a href="{{ route('lms.course', $course->slug) }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-tms-red transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Kembali ke Kurikulum Kelas
        </a>

        <div class="flex items-center gap-2">
            @if(auth()->user()?->isAdmin())
                <a href="{{ route('lms.builder.edit', $material->id) }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-900 hover:bg-red-600 text-white text-xs font-bold transition">
                    <i data-lucide="layout-template" class="w-3.5 h-3.5"></i>
                    <span>Edit di Canvas</span>
                </a>
            @endif
            <span class="px-3 py-1 rounded-full text-xs font-bold {{ $isCompleted ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                {{ $isCompleted ? 'Sudah Selesai' : 'Sedang Dipelajari' }}
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Konten Utama Materi -->
        <div class="lg:col-span-8 space-y-5">
            <div class="mas-card p-6 sm:p-8">
                <div class="flex flex-wrap items-center gap-2 mb-4">
                    <span class="px-2.5 py-1 rounded-lg bg-red-50 text-tms-redDark text-[11px] font-bold uppercase">
                        {{ $material->type }}
                    </span>
                    <span class="text-xs text-slate-500 flex items-center gap-1">
                        <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                        Estimasi {{ $material->duration_minutes }} menit
                    </span>
                </div>

                <h2 class="text-xl sm:text-2xl font-extrabold text-slate-900 mb-5">{{ $material->title }}</h2>

                @if(is_array($material->blocks) && count($material->blocks) > 0)
                    <div class="space-y-5">
                        @foreach($material->blocks as $bIdx => $block)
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

                            @elseif($bType === 'quiz_pg')
                                @php $letters = ['A', 'B', 'C', 'D']; @endphp
                                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5 space-y-3" data-pg-answer="{{ $block['answer'] ?? 0 }}">
                                    <div class="flex items-center gap-2 text-xs font-extrabold uppercase tracking-wider text-red-600">
                                        <i data-lucide="list-checks" class="w-4 h-4"></i>
                                        <span>Latihan Pilihan Ganda</span>
                                    </div>
                                    <p class="text-sm font-bold text-slate-900">{{ $block['question'] ?? '' }}</p>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                        @foreach(($block['options'] ?? []) as $oIdx => $opt)
                                            <button type="button"
                                                    onclick="checkPgAnswer(this, {{ $oIdx }}, {{ (int) ($block['answer'] ?? 0) }})"
                                                    class="pg-opt-btn flex items-center gap-2.5 p-3 rounded-xl bg-white border border-slate-200 text-left text-xs font-semibold text-slate-700 hover:border-red-400 transition">
                                                <span class="w-6 h-6 rounded-lg bg-slate-100 text-slate-700 font-bold flex items-center justify-center shrink-0">{{ $letters[$oIdx] ?? '' }}</span>
                                                <span>{{ $opt }}</span>
                                            </button>
                                        @endforeach
                                    </div>
                                    <div class="pg-feedback text-xs font-bold hidden"></div>
                                </div>

                            @elseif($bType === 'quiz_essay')
                                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5 space-y-3">
                                    <div class="flex items-center gap-2 text-xs font-extrabold uppercase tracking-wider text-slate-800">
                                        <i data-lucide="pen-line" class="w-4 h-4"></i>
                                        <span>Tugas Essay</span>
                                    </div>
                                    <p class="text-sm font-bold text-slate-900">{{ $block['question'] ?? '' }}</p>
                                    <textarea rows="3" placeholder="Tuliskan jawaban essay Anda di sini..."
                                              class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-xs focus:outline-none focus:border-red-500"></textarea>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @else
                    <div class="prose-lms text-sm sm:text-base">
                        {!! preg_replace('/\s+on\w+\s*=\s*(["\']).*?\1/i', '', strip_tags($material->content ?? '', '<p><br><b><i><u><strong><em><ul><ol><li><a><h1><h2><h3><h4><code><pre>')) !!}
                    </div>
                @endif

                <!-- Action Bar: Tandai Selesai & Navigasi -->
                <div class="mt-8 pt-6 border-t border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div class="flex items-center gap-2">
                        @if($prevMaterial)
                            <a href="{{ route('lms.material', [$course->slug, $prevMaterial->id]) }}"
                               class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition">
                                <i data-lucide="chevron-left" class="w-4 h-4"></i>
                                Sebelumnya
                            </a>
                        @endif
                    </div>

                    <div class="flex items-center gap-2.5">
                        <form action="{{ route('lms.material.toggle', $material->id) }}" method="POST">
                            @csrf
                            @if(!$isCompleted && $nextMaterial)
                                <input type="hidden" name="next_url" value="{{ route('lms.material', [$course->slug, $nextMaterial->id]) }}">
                            @endif
                            <button type="submit"
                                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-xs font-bold transition shadow-sm {{ $isCompleted ? 'bg-slate-100 text-slate-700 hover:bg-slate-200' : 'bg-emerald-600 hover:bg-emerald-700 text-white' }}">
                                <i data-lucide="{{ $isCompleted ? 'rotate-ccw' : 'check-circle-2' }}" class="w-4 h-4"></i>
                                <span>{{ $isCompleted ? 'Batalkan Selesai' : ($nextMaterial ? 'Selesai & Lanjut' : 'Tandai Selesai') }}</span>
                            </button>
                        </form>

                        @if($nextMaterial && $isCompleted)
                            <a href="{{ route('lms.material', [$course->slug, $nextMaterial->id]) }}"
                               class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-tms-red hover:bg-tms-redDark text-white text-xs font-bold transition">
                                Berikutnya
                                <i data-lucide="chevron-right" class="w-4 h-4"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Daftar Topik & Materi -->
        <div class="lg:col-span-4 mas-card overflow-hidden">
            <div class="px-5 py-4 bg-slate-50 border-b border-slate-200">
                <h3 class="text-sm font-bold text-slate-900">Daftar Materi Kelas</h3>
                <p class="text-[11px] text-slate-500 mt-0.5">{{ $course->topics->count() }} Topik Pembelajaran</p>
            </div>

            <div class="divide-y divide-slate-100 max-h-[70vh] overflow-y-auto">
                @foreach($course->topics as $topic)
                    <div class="p-4">
                        <div class="text-xs font-bold text-slate-800 mb-2">{{ $topic->title }}</div>
                        <div class="space-y-1">
                            @foreach($topic->materials as $item)
                                @php
                                    $itemDone = in_array($item->id, $completedIds, true);
                                    $isCurrent = $item->id === $material->id;
                                @endphp
                                <a href="{{ route('lms.material', [$course->slug, $item->id]) }}"
                                   class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs transition {{ $isCurrent ? 'bg-red-50 text-tms-redDark font-bold border border-red-200' : 'text-slate-600 hover:bg-slate-50' }}">
                                    <i data-lucide="{{ $itemDone ? 'check-circle-2' : ($isCurrent ? 'play-circle' : 'circle') }}"
                                       class="w-3.5 h-3.5 shrink-0 {{ $itemDone ? 'text-emerald-600' : ($isCurrent ? 'text-tms-red' : 'text-slate-400') }}"></i>
                                    <span class="truncate">{{ $item->title }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function checkPgAnswer(btn, selected, correct) {
        const box = btn.closest('[data-pg-answer]');
        const feedback = box.querySelector('.pg-feedback');
        box.querySelectorAll('.pg-opt-btn').forEach(b => {
            b.classList.remove('border-emerald-500', 'bg-emerald-50', 'border-red-500', 'bg-red-50');
        });
        feedback.classList.remove('hidden', 'text-emerald-600', 'text-red-600');
        if (selected === correct) {
            btn.classList.add('border-emerald-500', 'bg-emerald-50');
            feedback.classList.add('text-emerald-600');
            feedback.textContent = 'Jawaban benar!';
        } else {
            btn.classList.add('border-red-500', 'bg-red-50');
            feedback.classList.add('text-red-600');
            feedback.textContent = 'Kurang tepat, coba pilih opsi lain.';
        }
    }
</script>
@endpush
