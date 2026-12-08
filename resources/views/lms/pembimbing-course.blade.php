@extends('layouts.lms')

@section('title', $course->title)
@section('page_title', $course->title)
@section('page_subtitle', $course->category . ' • ' . $course->topics->count() . ' Topik • ' . $course->students->count() . ' Peserta')

@section('content')
    <div class="mb-4">
        <a href="{{ route('pembimbing.kurikulum') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-red-600 transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Kembali ke Daftar Kurikulum
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- KOLOM KIRI: TOPIK PEMBELAJARAN (Klik Topik -> Edit di Canvas Builder) -->
        <div class="lg:col-span-7 space-y-4">
            <div class="mas-card p-5">
                <h2 class="text-sm font-bold text-slate-900 mb-3 flex items-center gap-2">
                    <i data-lucide="folder-plus" class="w-4 h-4 text-red-600"></i>
                    Tambah Topik Baru
                </h2>
                <form action="{{ route('pembimbing.topics.store', $course->id) }}" method="POST" class="space-y-3">
                    @csrf
                    <div>
                        <input type="text" name="title" required placeholder="Judul Topik (contoh: Topik 1: Pengenalan HTML)"
                               class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:outline-none focus:border-red-500">
                    </div>
                    <div>
                        <textarea name="summary" rows="2" placeholder="Ringkasan singkat topik (opsional)..."
                                  class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-red-500"></textarea>
                    </div>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-bold transition inline-flex items-center gap-1.5">
                        <i data-lucide="layout-template" class="w-3.5 h-3.5"></i>
                        <span>Buat Topik &amp; Buka Canvas</span>
                    </button>
                </form>
            </div>

            <div class="mas-card overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-slate-900">Daftar Topik ({{ $course->topics->count() }})</h3>
                    <span class="text-[11px] text-slate-500">Klik topik untuk edit di Canvas</span>
                </div>

                <div class="divide-y divide-slate-100">
                    @forelse($course->topics as $topic)
                        <a href="{{ route('pembimbing.topic.canvas', $topic->id) }}"
                           class="px-5 py-3.5 flex items-center justify-between gap-3 hover:bg-slate-50 transition group">
                            <div class="min-w-0">
                                <div class="text-sm font-bold text-slate-900 group-hover:text-red-600 truncate">{{ $topic->title }}</div>
                                <div class="text-[11px] text-slate-500 mt-0.5">
                                    {{ is_array($topic->blocks) ? count($topic->blocks) : 0 }} Blok Konten
                                    @if($topic->allow_task_upload)
                                        • <span class="text-emerald-600 font-semibold">Ada Upload Tugas ({{ $topic->submissions->count() }} terkumpul)</span>
                                    @endif
                                </div>
                            </div>
                            <span class="px-3 py-1.5 rounded-lg bg-slate-100 group-hover:bg-slate-900 group-hover:text-white text-xs font-semibold text-slate-700 transition shrink-0">
                                Edit Canvas
                            </span>
                        </a>
                    @empty
                        <div class="p-6 text-center text-xs text-slate-400">Belum ada topik. Tambahkan topik pertama di atas.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- KOLOM KANAN: PESERTA PROGRAM -->
        <div class="lg:col-span-5 space-y-4">
            <div class="mas-card p-5">
                <h2 class="text-sm font-bold text-slate-900 mb-3 flex items-center gap-2">
                    <i data-lucide="user-plus" class="w-4 h-4 text-slate-700"></i>
                    Tambah Peserta ke Program
                </h2>
                <form action="{{ route('pembimbing.students.enroll', $course->id) }}" method="POST" class="flex items-center gap-2">
                    @csrf
                    <select name="user_id" required class="flex-1 px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold focus:outline-none focus:border-red-500">
                        @forelse($availableStudents as $st)
                            <option value="{{ $st->id }}">{{ $st->name }} ({{ '@' . $st->username }})</option>
                        @empty
                            <option value="">Semua peserta sudah terdaftar</option>
                        @endforelse
                    </select>
                    <button type="submit" @disabled($availableStudents->isEmpty())
                            class="px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 disabled:opacity-40 text-white text-xs font-bold transition shrink-0">
                        Tambah
                    </button>
                </form>
            </div>

            <div class="mas-card overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                    <h3 class="text-sm font-bold text-slate-900">Peserta Terdaftar</h3>
                    <span class="text-xs font-semibold text-slate-500">{{ $course->students->count() }} Peserta</span>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse($course->students as $student)
                        <div class="px-5 py-3 flex items-center justify-between gap-2">
                            <div class="min-w-0">
                                <div class="text-xs font-bold text-slate-900 truncate">{{ $student->name }}</div>
                                <div class="text-[11px] text-slate-500 truncate">{{ '@' . $student->username }} • {{ $student->institution ?: '-' }}</div>
                            </div>
                            <form action="{{ route('pembimbing.students.remove', [$course->id, $student->id]) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-red-600 hover:bg-red-50 transition" title="Keluarkan">
                                    <i data-lucide="x" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    @empty
                        <div class="p-6 text-center text-xs text-slate-400">Belum ada peserta di program ini.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
