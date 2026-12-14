@extends('layouts.lms')

@section('title', 'Pengaturan Banner Sidebar')
@section('page_title', 'Banner Sidebar per Role')
@section('page_subtitle', 'Atur gambar, judul, dan subjudul welcome banner di sidebar untuk setiap role')

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.css" />
@endpush

@section('content')
    @php
        $roles = [
            'peserta' => ['label' => 'Peserta', 'desc' => 'Tampil di sidebar peserta pelatihan'],
            'pembimbing' => ['label' => 'Pembimbing', 'desc' => 'Tampil di sidebar instruktur / pembimbing'],
            'admin' => ['label' => 'Admin', 'desc' => 'Tampil di sidebar admin data master'],
        ];
    @endphp

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        @foreach($roles as $roleKey => $roleInfo)
            @php
                $cfg = $banners[$roleKey] ?? null;
                $hasBanner = !empty($cfg['image']) || !empty($cfg['title']) || !empty($cfg['subtitle']);
            @endphp
            <div class="mas-card p-5 flex flex-col justify-between gap-4">
                <div>
                    <div class="flex items-center justify-between mb-3 pb-3 border-b border-slate-100">
                        <div>
                            <h2 class="text-sm font-bold text-slate-900">Role: {{ $roleInfo['label'] }}</h2>
                            <p class="text-[11px] text-slate-500">{{ $roleInfo['desc'] }}</p>
                        </div>
                        @if($hasBanner)
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-600 border border-emerald-200">Aktif</span>
                        @else
                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-slate-100 text-slate-500">Default</span>
                        @endif
                    </div>

                    <!-- Live Preview Sidebar Banner -->
                    <div class="mb-4">
                        <div class="text-[11px] font-bold text-slate-600 mb-1.5">Preview di Sidebar</div>
                        <div id="previewBox_{{ $roleKey }}" class="relative w-full h-28 rounded-xl overflow-hidden border border-slate-200 bg-slate-900 flex items-end">
                            @if(!empty($cfg['image']))
                                <img id="previewImg_{{ $roleKey }}" src="{{ asset($cfg['image']) }}" alt="Banner {{ $roleKey }}" class="absolute inset-0 w-full h-full object-cover">
                            @else
                                <img id="previewImg_{{ $roleKey }}" src="" alt="" class="absolute inset-0 w-full h-full object-cover hidden">
                                <div id="previewEmpty_{{ $roleKey }}" class="absolute inset-0 flex items-center justify-center text-[11px] text-slate-400 bg-slate-100">
                                    Belum ada banner (tampilan default)
                                </div>
                            @endif
                            <div id="previewOverlay_{{ $roleKey }}" class="relative z-10 w-full p-3 bg-gradient-to-t from-black/85 via-black/45 to-transparent {{ $hasBanner ? '' : 'hidden' }}">
                                <div id="previewTitle_{{ $roleKey }}" class="text-xs font-bold text-white leading-tight truncate">{{ $cfg['title'] ?? 'Selamat Datang' }}</div>
                                <div id="previewSubtitle_{{ $roleKey }}" class="text-[10px] text-slate-200 truncate mt-0.5">{{ $cfg['subtitle'] ?? 'Semangat, Tetap Produktif' }}</div>
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('admin.banners.store') }}" method="POST" class="space-y-3">
                        @csrf
                        <input type="hidden" name="role" value="{{ $roleKey }}">
                        <input type="hidden" name="cropped_image" id="croppedInput_{{ $roleKey }}">

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Gambar Banner (Rasio 16:7)</label>
                            <input type="file" accept="image/*" onchange="openCropper(event, '{{ $roleKey }}')"
                                   class="block w-full text-xs text-slate-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-red-50 file:text-red-600 hover:file:bg-red-100 cursor-pointer">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Title</label>
                            <input type="text" name="title" value="{{ $cfg['title'] ?? '' }}" placeholder="Contoh: Selamat Datang"
                                   oninput="updatePreviewText('{{ $roleKey }}', 'title', this.value)"
                                   class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-red-500">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Sub Title</label>
                            <input type="text" name="subtitle" value="{{ $cfg['subtitle'] ?? '' }}" placeholder="Contoh: Semangat, Tetap Produktif"
                                   oninput="updatePreviewText('{{ $roleKey }}', 'subtitle', this.value)"
                                   class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-red-500">
                        </div>

                        <button type="submit" class="w-full py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-bold transition cursor-pointer">
                            Simpan Banner {{ $roleInfo['label'] }}
                        </button>
                    </form>
                </div>

                @if($hasBanner)
                    <form action="{{ route('admin.banners.destroy', $roleKey) }}" method="POST" onsubmit="return confirm('Hapus banner untuk role {{ $roleInfo['label'] }} dan kembalikan ke default?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full py-2 rounded-xl bg-slate-100 hover:bg-red-50 text-slate-600 hover:text-red-600 text-xs font-semibold transition cursor-pointer">
                            Hapus / Reset ke Default
                        </button>
                    </form>
                @endif
            </div>
        @endforeach
    </div>

    <!-- Modal Cropper -->
    <div id="cropperModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/70 backdrop-blur-xs p-4">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-lg p-5">
            <div class="flex items-center justify-between mb-3 pb-2 border-b border-slate-100">
                <h3 class="text-sm font-bold text-slate-900">Crop Gambar Banner</h3>
                <button type="button" onclick="closeCropper()" class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center cursor-pointer">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
            <div class="w-full max-h-80 overflow-hidden bg-slate-900 rounded-xl">
                <img id="cropperImage" src="" alt="Crop Preview" class="max-w-full block">
            </div>
            <div class="flex items-center justify-end gap-2 mt-4">
                <button type="button" onclick="closeCropper()" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold cursor-pointer">
                    Batal
                </button>
                <button type="button" onclick="applyCrop()" class="px-4 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-bold cursor-pointer">
                    OK, Terapkan Crop
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>
<script>
    let activeCropRole = null;
    let cropperInstance = null;

    function openCropper(event, role) {
        const file = event.target.files[0];
        if (!file) return;
        activeCropRole = role;

        const reader = new FileReader();
        reader.onload = function(e) {
            const img = document.getElementById('cropperImage');
            img.src = e.target.result;

            const modal = document.getElementById('cropperModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');

            if (cropperInstance) {
                cropperInstance.destroy();
            }
            cropperInstance = new Cropper(img, {
                aspectRatio: 16 / 7,
                viewMode: 1,
                autoCropArea: 1,
            });
        };
        reader.readAsDataURL(file);
    }

    function closeCropper() {
        const modal = document.getElementById('cropperModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        if (cropperInstance) {
            cropperInstance.destroy();
            cropperInstance = null;
        }
    }

    function applyCrop() {
        if (!cropperInstance || !activeCropRole) return;
        const canvas = cropperInstance.getCroppedCanvas({ width: 512, height: 224 });
        const dataUrl = canvas.toDataURL('image/jpeg', 0.88);

        document.getElementById('croppedInput_' + activeCropRole).value = dataUrl;
        const previewImg = document.getElementById('previewImg_' + activeCropRole);
        previewImg.src = dataUrl;
        previewImg.classList.remove('hidden');

        const emptyBox = document.getElementById('previewEmpty_' + activeCropRole);
        if (emptyBox) emptyBox.classList.add('hidden');

        const overlay = document.getElementById('previewOverlay_' + activeCropRole);
        if (overlay) overlay.classList.remove('hidden');

        closeCropper();
    }

    function updatePreviewText(role, field, value) {
        const overlay = document.getElementById('previewOverlay_' + role);
        if (overlay) overlay.classList.remove('hidden');
        if (field === 'title') {
            document.getElementById('previewTitle_' + role).textContent = value || 'Selamat Datang';
        } else {
            document.getElementById('previewSubtitle_' + role).textContent = value || 'Semangat, Tetap Produktif';
        }
    }
</script>
@endpush
