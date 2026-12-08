@extends('layouts.lms')

@section('title', 'Canvas Topik: ' . $topic->title)
@section('page_title', 'Canvas Builder Topik')
@section('page_subtitle', $topic->course->title . ' • ' . $topic->title)

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('pembimbing.course.show', $topic->course_id) }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-red-600 transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Kembali ke {{ $topic->course->title }}
        </a>
        <div class="text-xs text-slate-500">
            Seret blok dari sidebar kanan ke canvas, atau klik langsung untuk menambahkan.
        </div>
    </div>

    <form action="{{ route('pembimbing.topic.canvas.update', $topic->id) }}" method="POST" id="builderForm">
        @csrf
        <input type="hidden" name="blocks_json" id="blocksJsonInput">

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            <!-- KIRI / TENGAH: CANVAS AREA -->
            <div class="lg:col-span-8 space-y-4">
                <!-- Kotak Metadata Topik -->
                <div class="mas-card p-5 space-y-3 border-t-4 border-t-red-600">
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">Judul Topik</label>
                        <input type="text" name="title" value="{{ old('title', $topic->title) }}" required
                               class="w-full text-lg sm:text-xl font-extrabold text-slate-900 border-0 border-b border-slate-200 pb-2 focus:outline-none focus:border-red-600 bg-transparent">
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 mb-1">Ringkasan Topik (Opsional)</label>
                        <input type="text" name="summary" value="{{ old('summary', $topic->summary) }}"
                               placeholder="Ringkasan singkat topik..."
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-red-500">
                    </div>

                    <!-- Pengaturan Upload Tugas Peserta -->
                    <div class="pt-2 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center gap-3">
                        <label class="inline-flex items-center gap-2 cursor-pointer text-xs font-bold text-slate-800">
                            <input type="checkbox" name="allow_task_upload" value="1" {{ old('allow_task_upload', $topic->allow_task_upload) ? 'checked' : '' }}
                                   class="rounded border-slate-300 text-red-600 focus:ring-red-500">
                            <span>Aktifkan Kotak Upload Tugas Peserta</span>
                        </label>
                        <input type="text" name="task_title" value="{{ old('task_title', $topic->task_title) }}"
                               placeholder="Judul tugas peserta (mis: Upload Praktik HTML)..."
                               class="flex-1 px-3 py-1.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-red-500">
                    </div>
                </div>

                <!-- Dropzone Canvas -->
                <div id="canvasDropzone"
                     class="min-h-[360px] rounded-2xl border-2 border-dashed border-slate-300 bg-white/70 p-4 sm:p-5 space-y-3 transition-colors">
                    <div id="canvasEmptyState" class="py-16 text-center text-slate-400">
                        <div class="w-12 h-12 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                            <i data-lucide="mouse-pointer-click" class="w-6 h-6"></i>
                        </div>
                        <p class="text-sm font-bold text-slate-600">Canvas Topik Masih Kosong</p>
                        <p class="text-xs text-slate-400 mt-1">Drag atau klik komponen di sidebar kanan (Header, Paragraf, YouTube, Box Foto, File Soal)</p>
                    </div>
                </div>

                <!-- Tombol Simpan -->
                <div class="flex items-center justify-end gap-3 pt-1">
                    <button type="submit"
                            class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-bold shadow-md shadow-red-600/20 transition">
                        <i data-lucide="save" class="w-4 h-4"></i>
                        <span>Simpan Topik</span>
                    </button>
                </div>
            </div>

            <!-- KANAN: SIDEBAR PALET BLOK & STYLE TEKS -->
            <div class="lg:col-span-4 lg:sticky lg:top-20 space-y-4">
                <div class="mas-card p-5 space-y-4">
                    <div>
                        <h3 class="text-sm font-extrabold text-slate-900">Komponen Konten</h3>
                        <p class="text-[11px] text-slate-500">Klik atau drag ke dalam canvas</p>
                    </div>

                    <div class="grid grid-cols-2 gap-2.5">
                        <button type="button" draggable="true" data-block-type="header"
                                class="palette-item flex flex-col items-center justify-center gap-1.5 p-3 rounded-xl border border-slate-200 bg-slate-50 hover:bg-red-50 hover:border-red-300 text-slate-700 hover:text-red-700 transition cursor-grab">
                            <i data-lucide="heading" class="w-5 h-5"></i>
                            <span class="text-xs font-bold">Header</span>
                        </button>

                        <button type="button" draggable="true" data-block-type="text"
                                class="palette-item flex flex-col items-center justify-center gap-1.5 p-3 rounded-xl border border-slate-200 bg-slate-50 hover:bg-red-50 hover:border-red-300 text-slate-700 hover:text-red-700 transition cursor-grab">
                            <i data-lucide="align-left" class="w-5 h-5"></i>
                            <span class="text-xs font-bold">Paragraf</span>
                        </button>

                        <button type="button" draggable="true" data-block-type="youtube"
                                class="palette-item flex flex-col items-center justify-center gap-1.5 p-3 rounded-xl border border-slate-200 bg-slate-50 hover:bg-red-50 hover:border-red-300 text-slate-700 hover:text-red-700 transition cursor-grab">
                            <i data-lucide="youtube" class="w-5 h-5 text-red-600"></i>
                            <span class="text-xs font-bold">Video YouTube</span>
                        </button>

                        <button type="button" draggable="true" data-block-type="photo"
                                class="palette-item flex flex-col items-center justify-center gap-1.5 p-3 rounded-xl border border-slate-200 bg-slate-50 hover:bg-red-50 hover:border-red-300 text-slate-700 hover:text-red-700 transition cursor-grab">
                            <i data-lucide="image" class="w-5 h-5 text-emerald-600"></i>
                            <span class="text-xs font-bold">Box Foto</span>
                        </button>
                    </div>

                    <button type="button" draggable="true" data-block-type="task_file"
                            class="palette-item w-full flex items-center gap-3 p-3 rounded-xl border border-slate-200 bg-slate-50 hover:bg-red-50 hover:border-red-300 text-left transition cursor-grab">
                        <div class="w-8 h-8 rounded-lg bg-slate-900 text-white flex items-center justify-center shrink-0">
                            <i data-lucide="file-up" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-slate-800">Upload Soal / Modul</div>
                            <div class="text-[10px] text-slate-500">Lampiran PDF/DOCX/ZIP soal dari pembimbing</div>
                        </div>
                    </button>

                    <!-- Panel Style Teks -->
                    <div class="pt-3 border-t border-slate-100">
                        <h3 class="text-sm font-extrabold text-slate-900 mb-1">Style Teks</h3>
                        <p class="text-[11px] text-slate-500 mb-3">Klik di blok Paragraf atau blok teksnya, lalu pilih style:</p>
                        <div class="grid grid-cols-4 gap-2">
                            <button type="button" onmousedown="event.preventDefault(); execActiveRichCmd('bold')"
                                    class="py-2 rounded-xl border border-slate-200 bg-slate-50 hover:bg-red-50 hover:border-red-300 hover:text-red-600 text-xs font-black text-slate-800 transition" title="Bold">
                                B
                            </button>
                            <button type="button" onmousedown="event.preventDefault(); execActiveRichCmd('italic')"
                                    class="py-2 rounded-xl border border-slate-200 bg-slate-50 hover:bg-red-50 hover:border-red-300 hover:text-red-600 text-xs italic font-serif font-bold text-slate-800 transition" title="Italic">
                                I
                            </button>
                            <button type="button" onmousedown="event.preventDefault(); execActiveRichCmd('insertUnorderedList')"
                                    class="py-2 rounded-xl border border-slate-200 bg-slate-50 hover:bg-red-50 hover:border-red-300 hover:text-red-600 text-xs font-bold text-slate-800 transition flex items-center justify-center" title="Bullet Point">
                                <i data-lucide="list" class="w-4 h-4"></i>
                            </button>
                            <button type="button" onmousedown="event.preventDefault(); execActiveRichCmd('insertOrderedList')"
                                    class="py-2 rounded-xl border border-slate-200 bg-slate-50 hover:bg-red-50 hover:border-red-300 hover:text-red-600 text-xs font-bold text-slate-800 transition flex items-center justify-center" title="Numbered List">
                                <i data-lucide="list-ordered" class="w-4 h-4"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    let blocks = @json($topic->blocks ?? []);
    let activeRichIdx = null;

    function execActiveRichCmd(cmd) {
        if (activeRichIdx !== null) {
            execRichCmd(activeRichIdx, cmd);
            return;
        }
        const firstIdx = blocks.findIndex(b => b.type === 'text');
        if (firstIdx !== -1) {
            activeRichIdx = firstIdx;
            execRichCmd(firstIdx, cmd);
        }
    }

    function extractYoutubeId(url) {
        if (!url) return '';
        const match = url.match(/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/);
        return match ? match[1] : '';
    }

    function createDefaultBlock(type) {
        const id = 'blk_' + Date.now() + '_' + Math.random().toString(36).slice(2, 6);
        switch (type) {
            case 'header':
                return { id, type, text: 'Sub-Judul Materi Baru', subtitle: 'Ringkasan singkat bagian ini' };
            case 'text':
                return { id, type, text: '<p>Tuliskan penjelasan materi di sini...</p>' };
            case 'youtube':
                return { id, type, url: '', caption: '' };
            case 'photo':
                return { id, type, url: '', caption: '' };
            case 'task_file':
                return { id, type, url: '', name: '', caption: '' };
            default:
                return { id, type: 'text', text: '' };
        }
    }

    function addBlock(type) {
        blocks.push(createDefaultBlock(type));
        renderCanvas();
    }

    function removeBlock(index) {
        blocks.splice(index, 1);
        renderCanvas();
    }

    function moveBlock(index, dir) {
        const target = index + dir;
        if (target < 0 || target >= blocks.length) return;
        const temp = blocks[index];
        blocks[index] = blocks[target];
        blocks[target] = temp;
        renderCanvas();
    }

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function renderCanvas() {
        const zone = document.getElementById('canvasDropzone');
        const empty = document.getElementById('canvasEmptyState');

        zone.querySelectorAll('.canvas-block-item').forEach(el => el.remove());

        if (blocks.length === 0) {
            empty.classList.remove('hidden');
            return;
        }
        empty.classList.add('hidden');

        blocks.forEach((blk, idx) => {
            const card = document.createElement('div');
            card.className = 'canvas-block-item mas-card p-4 border-l-4 border-l-slate-900 space-y-3';

            let label = 'Blok';
            let bodyHtml = '';

            if (blk.type === 'header') {
                label = 'Header / Banner';
                bodyHtml = `
                    <input type="text" value="${escapeHtml(blk.text)}" oninput="blocks[${idx}].text = this.value"
                           class="w-full text-base font-extrabold text-slate-900 px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:border-red-500" placeholder="Judul Header...">
                    <input type="text" value="${escapeHtml(blk.subtitle)}" oninput="blocks[${idx}].subtitle = this.value"
                           class="w-full text-xs text-slate-600 px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:border-red-500" placeholder="Sub-judul (opsional)...">
                `;
            } else if (blk.type === 'text') {
                label = 'Teks / Paragraf';
                bodyHtml = `
                    <div id="rich_editor_${idx}" contenteditable="true"
                         onfocus="activeRichIdx = ${idx}"
                         oninput="blocks[${idx}].text = this.innerHTML"
                         class="prose-lms min-h-[96px] w-full text-xs sm:text-sm text-slate-700 px-3 py-2.5 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:border-red-500">${blk.text || ''}</div>
                `;
            } else if (blk.type === 'youtube') {
                label = 'Video YouTube (Linkbox)';
                const ytId = extractYoutubeId(blk.url);
                bodyHtml = `
                    <input type="url" value="${escapeHtml(blk.url)}" oninput="blocks[${idx}].url = this.value; updateYtPreview(${idx}, this.value)"
                           class="w-full text-xs px-3 py-2 rounded-xl bg-slate-50 border border-slate-200 focus:outline-none focus:border-red-500"
                           placeholder="Tempel link YouTube (contoh: https://www.youtube.com/watch?v=...)">
                    <div id="yt_preview_${idx}" class="${ytId ? '' : 'hidden'} rounded-xl overflow-hidden aspect-video bg-slate-900">
                        ${ytId ? `<iframe class="w-full h-full" src="https://www.youtube.com/embed/${ytId}" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>` : ''}
                    </div>
                    <input type="text" value="${escapeHtml(blk.caption)}" oninput="blocks[${idx}].caption = this.value"
                           class="w-full text-xs px-3 py-1.5 rounded-lg bg-slate-50 border border-slate-200" placeholder="Keterangan video (opsional)...">
                `;
            } else if (blk.type === 'photo') {
                label = 'Box Foto / Gambar';
                bodyHtml = `
                    <label class="flex flex-col items-center justify-center gap-1.5 p-4 rounded-xl border-2 border-dashed border-slate-300 bg-slate-50 hover:border-red-400 hover:bg-red-50/30 cursor-pointer transition">
                        <i data-lucide="upload-cloud" class="w-6 h-6 text-slate-400"></i>
                        <span class="text-xs font-bold text-slate-700">${blk.url ? 'Ganti File Foto' : 'Pilih File Foto dari Perangkat'}</span>
                        <span class="text-[10px] text-slate-400" id="file_status_${idx}">JPG, PNG, WEBP (Maks. 10MB)</span>
                        <input type="file" accept="image/*" class="hidden" onchange="uploadCanvasFile(${idx}, this, 'photo')">
                    </label>
                    <div id="photo_preview_${idx}" class="${blk.url ? '' : 'hidden'} rounded-xl overflow-hidden border border-slate-200 bg-slate-50 max-h-56 flex items-center justify-center">
                        ${blk.url ? `<img src="${escapeHtml(blk.url)}" class="max-h-56 object-contain">` : ''}
                    </div>
                    <input type="text" value="${escapeHtml(blk.caption)}" oninput="blocks[${idx}].caption = this.value"
                           class="w-full text-xs px-3 py-1.5 rounded-lg bg-slate-50 border border-slate-200" placeholder="Caption foto (opsional)...">
                `;
            } else if (blk.type === 'task_file') {
                label = 'Upload Soal / Modul Tugas';
                bodyHtml = `
                    <label class="flex items-center justify-between gap-3 p-3.5 rounded-xl border-2 border-dashed border-slate-300 bg-slate-50 hover:border-red-400 cursor-pointer transition">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <i data-lucide="file-text" class="w-5 h-5 text-red-600 shrink-0"></i>
                            <span class="text-xs font-bold text-slate-700 truncate" id="file_status_${idx}">${blk.name ? escapeHtml(blk.name) : 'Pilih File Soal (PDF, DOCX, ZIP, dll)'}</span>
                        </div>
                        <span class="px-2.5 py-1 rounded-lg bg-slate-900 text-white text-[10px] font-bold shrink-0">Pilih File</span>
                        <input type="file" class="hidden" onchange="uploadCanvasFile(${idx}, this, 'task_file')">
                    </label>
                    <input type="text" value="${escapeHtml(blk.caption)}" oninput="blocks[${idx}].caption = this.value"
                           class="w-full text-xs px-3 py-1.5 rounded-lg bg-slate-50 border border-slate-200" placeholder="Instruksi soal untuk peserta (opsional)...">
                `;
            }

            card.innerHTML = `
                <div class="flex items-center justify-between gap-2 pb-2 border-b border-slate-100">
                    <span class="text-[11px] font-extrabold uppercase tracking-wider text-red-600">${label}</span>
                    <div class="flex items-center gap-1">
                        <button type="button" onclick="moveBlock(${idx}, -1)" class="p-1 rounded-lg hover:bg-slate-100 text-slate-500" title="Naik">
                            <i data-lucide="arrow-up" class="w-3.5 h-3.5"></i>
                        </button>
                        <button type="button" onclick="moveBlock(${idx}, 1)" class="p-1 rounded-lg hover:bg-slate-100 text-slate-500" title="Turun">
                            <i data-lucide="arrow-down" class="w-3.5 h-3.5"></i>
                        </button>
                        <button type="button" onclick="removeBlock(${idx})" class="p-1 rounded-lg hover:bg-red-50 text-red-500" title="Hapus">
                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                        </button>
                    </div>
                </div>
                <div class="space-y-2.5">${bodyHtml}</div>
            `;

            zone.appendChild(card);
        });

        lucide.createIcons();
    }

    function execRichCmd(idx, cmd) {
        const editor = document.getElementById('rich_editor_' + idx);
        if (!editor) return;
        editor.focus();
        document.execCommand(cmd, false, null);
        blocks[idx].text = editor.innerHTML;
    }

    async function uploadCanvasFile(idx, input, type) {
        const file = input.files && input.files[0];
        if (!file) return;
        const statusEl = document.getElementById('file_status_' + idx);
        if (statusEl) statusEl.textContent = 'Mengunggah file...';

        const formData = new FormData();
        formData.append('file', file);
        formData.append('_token', '{{ csrf_token() }}');

        try {
            const res = await fetch('{{ route('pembimbing.upload-file') }}', {
                method: 'POST',
                body: formData
            });
            const json = await res.json();
            if (res.ok && json.url) {
                blocks[idx].url = json.url;
                blocks[idx].name = json.name || file.name;
                if (type === 'photo') {
                    updatePhotoPreview(idx, json.url);
                }
                if (statusEl) statusEl.textContent = json.name || 'File berhasil diunggah!';
            } else {
                if (statusEl) statusEl.textContent = 'Gagal mengunggah file.';
            }
        } catch (err) {
            if (statusEl) statusEl.textContent = 'Terjadi kesalahan saat mengunggah.';
        }
    }

    function updateYtPreview(idx, url) {
        const ytId = extractYoutubeId(url);
        const box = document.getElementById('yt_preview_' + idx);
        if (!box) return;
        if (ytId) {
            box.classList.remove('hidden');
            box.innerHTML = `<iframe class="w-full h-full" src="https://www.youtube.com/embed/${ytId}" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>`;
        } else {
            box.classList.add('hidden');
            box.innerHTML = '';
        }
    }

    function updatePhotoPreview(idx, url) {
        const box = document.getElementById('photo_preview_' + idx);
        if (!box) return;
        if (url && url.trim() !== '') {
            box.classList.remove('hidden');
            box.innerHTML = `<img src="${escapeHtml(url)}" class="max-h-56 object-contain">`;
        } else {
            box.classList.add('hidden');
            box.innerHTML = '';
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        if (blocks.length > 0) {
            renderCanvas();
        }
        document.querySelectorAll('.palette-item').forEach(btn => {
            btn.addEventListener('click', () => addBlock(btn.dataset.blockType));
            btn.addEventListener('dragstart', e => {
                e.dataTransfer.setData('text/plain', btn.dataset.blockType);
            });
        });

        const dropzone = document.getElementById('canvasDropzone');
        dropzone.addEventListener('dragover', e => {
            e.preventDefault();
            dropzone.classList.add('border-red-500', 'bg-red-50/40');
        });
        dropzone.addEventListener('dragleave', () => {
            dropzone.classList.remove('border-red-500', 'bg-red-50/40');
        });
        dropzone.addEventListener('drop', e => {
            e.preventDefault();
            dropzone.classList.remove('border-red-500', 'bg-red-50/40');
            const type = e.dataTransfer.getData('text/plain');
            if (type) addBlock(type);
        });

        document.getElementById('builderForm').addEventListener('submit', function() {
            document.getElementById('blocksJsonInput').value = JSON.stringify(blocks);
        });
    });
</script>
@endpush
