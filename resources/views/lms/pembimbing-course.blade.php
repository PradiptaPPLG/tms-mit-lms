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
            <div class="mas-card overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between gap-2 flex-wrap">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Daftar Topik ({{ $course->topics->count() }})</h3>
                        <p class="text-[11px] text-slate-500">Klik topik untuk edit di Canvas</p>
                    </div>
                    <button type="button" onclick="toggleSection('addTopicBox')"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-bold transition">
                        <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                        <span>Tambah Topik</span>
                    </button>
                </div>

                <!-- Form Tambah Topik (Muncul saat tombol diklik) -->
                <div id="addTopicBox" class="hidden p-5 bg-slate-50 border-b border-slate-200">
                    <form action="{{ route('pembimbing.topics.store', $course->id) }}" method="POST" class="space-y-3">
                        @csrf
                        <div>
                            <input type="text" name="title" required placeholder="Judul Topik (contoh: Topik 1: Pengenalan HTML)"
                                   class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-xs font-semibold focus:outline-none focus:border-red-500">
                        </div>
                        <div>
                            <textarea name="summary" rows="2" placeholder="Ringkasan singkat topik (opsional)..."
                                      class="w-full px-3.5 py-2 rounded-xl border border-slate-200 bg-white text-xs focus:outline-none focus:border-red-500"></textarea>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="submit" class="px-4 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-bold transition inline-flex items-center gap-1.5">
                                <i data-lucide="layout-template" class="w-3.5 h-3.5"></i>
                                <span>Buat &amp; Buka Canvas</span>
                            </button>
                            <button type="button" onclick="toggleSection('addTopicBox')" class="px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs font-semibold text-slate-600 hover:bg-slate-100">
                                Batal
                            </button>
                        </div>
                    </form>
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
            <div class="mas-card overflow-visible">
                <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between gap-2 flex-wrap">
                    <div>
                        <h3 class="text-sm font-bold text-slate-900">Peserta Terdaftar ({{ $course->students->count() }})</h3>
                        <p class="text-[11px] text-slate-500">Peserta yang mengikuti program ini</p>
                    </div>
                    <button type="button" onclick="toggleSection('addStudentBox')"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-900 hover:bg-red-600 text-white text-xs font-bold transition">
                        <i data-lucide="user-plus" class="w-3.5 h-3.5"></i>
                        <span>Tambah Peserta</span>
                    </button>
                </div>

                <!-- Form Tambah Peserta (Muncul saat tombol diklik) -->
                <div id="addStudentBox" class="hidden p-4 bg-slate-50 border-b border-slate-200">
                    <form action="{{ route('pembimbing.students.enroll', $course->id) }}" method="POST" class="space-y-2.5" id="enrollStudentForm">
                        @csrf
                        <input type="hidden" name="user_id" id="selectedStudentId" required>

                        <div class="relative" id="studentDropdownWrap">
                            <button type="button" id="studentDropdownBtn" @disabled($availableStudents->isEmpty())
                                    onclick="toggleStudentDropdown()"
                                    class="w-full flex items-center justify-between gap-2 px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs font-semibold text-slate-700 focus:outline-none focus:border-red-500 disabled:bg-slate-100 disabled:text-slate-400">
                                <span id="studentDropdownLabel" class="truncate">
                                    {{ $availableStudents->isEmpty() ? 'Semua peserta sudah terdaftar' : 'Pilih atau cari peserta...' }}
                                </span>
                                <i data-lucide="chevron-down" class="w-4 h-4 text-slate-400 shrink-0"></i>
                            </button>

                            @if($availableStudents->isNotEmpty())
                                <div id="studentDropdownMenu" class="hidden absolute left-0 right-0 mt-1.5 bg-white border border-slate-200 rounded-xl shadow-lg z-30 overflow-hidden">
                                    <div class="p-2 border-b border-slate-100 bg-slate-50">
                                        <div class="relative">
                                            <i data-lucide="search" class="w-3.5 h-3.5 text-slate-400 absolute left-2.5 top-1/2 -translate-y-1/2"></i>
                                            <input type="text" id="studentSearchInput" oninput="filterStudents(this.value)"
                                                   placeholder="Cari nama atau username..."
                                                   class="w-full pl-8 pr-2.5 py-1.5 rounded-lg border border-slate-200 bg-white text-xs focus:outline-none focus:border-red-500">
                                        </div>
                                    </div>
                                    <div class="max-h-48 overflow-y-auto divide-y divide-slate-100" id="studentOptionsList">
                                        @foreach($availableStudents as $st)
                                            <button type="button"
                                                    data-id="{{ $st->id }}"
                                                    data-search="{{ strtolower($st->name . ' ' . $st->username . ' ' . ($st->institution ?? '')) }}"
                                                    data-label="{{ $st->name }} ({{ '@' . $st->username }})"
                                                    onclick="selectStudent(this)"
                                                    class="student-option-item w-full text-left px-3 py-2 hover:bg-red-50 transition">
                                                <div class="text-xs font-bold text-slate-800">{{ $st->name }}</div>
                                                <div class="text-[10px] text-slate-500 font-mono">{{ '@' . $st->username }} • {{ $st->institution ?: '-' }}</div>
                                            </button>
                                        @endforeach
                                        <div id="studentNoMatch" class="hidden px-3 py-3 text-center text-[11px] text-slate-400">
                                            Peserta tidak ditemukan.
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="flex items-center gap-2">
                            <button type="submit" id="enrollSubmitBtn" disabled
                                    class="flex-1 py-2 rounded-xl bg-slate-900 hover:bg-red-600 disabled:opacity-40 text-white text-xs font-bold transition">
                                Tambah ke Program
                            </button>
                            <button type="button" onclick="toggleSection('addStudentBox')" class="px-3 py-2 rounded-xl border border-slate-200 bg-white text-xs font-semibold text-slate-600 hover:bg-slate-100">
                                Batal
                            </button>
                        </div>
                    </form>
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

@push('scripts')
<script>
    function toggleSection(id) {
        const el = document.getElementById(id);
        if (el) el.classList.toggle('hidden');
    }

    function toggleStudentDropdown() {
        const menu = document.getElementById('studentDropdownMenu');
        if (!menu) return;
        menu.classList.toggle('hidden');
        if (!menu.classList.contains('hidden')) {
            const input = document.getElementById('studentSearchInput');
            if (input) setTimeout(() => input.focus(), 50);
        }
    }

    function filterStudents(query) {
        const q = query.toLowerCase().trim();
        let visibleCount = 0;
        document.querySelectorAll('.student-option-item').forEach(item => {
            const match = !q || item.dataset.search.includes(q);
            item.classList.toggle('hidden', !match);
            if (match) visibleCount++;
        });
        const noMatch = document.getElementById('studentNoMatch');
        if (noMatch) noMatch.classList.toggle('hidden', visibleCount > 0);
    }

    function selectStudent(btn) {
        document.getElementById('selectedStudentId').value = btn.dataset.id;
        document.getElementById('studentDropdownLabel').textContent = btn.dataset.label;
        document.getElementById('enrollSubmitBtn').disabled = false;
        document.getElementById('studentDropdownMenu').classList.add('hidden');
    }

    document.addEventListener('click', function(e) {
        const wrap = document.getElementById('studentDropdownWrap');
        const menu = document.getElementById('studentDropdownMenu');
        if (wrap && menu && !wrap.contains(e.target)) {
            menu.classList.add('hidden');
        }
    });
</script>
@endpush
