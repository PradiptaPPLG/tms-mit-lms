@php
    $buttonClass = $buttonClass ?? 'w-full px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl transition-all shadow-md shadow-emerald-600/20 flex items-center justify-center gap-1.5 cursor-pointer';
    $buttonTitle = $buttonTitle ?? 'Unduh Berkas Spreadsheet (Excel / CSV)';
    $dropdownAlign = $dropdownAlign ?? 'left-0 sm:right-0 sm:left-auto';
@endphp

<div class="relative w-full sm:w-auto export-dropdown-container">
    <button type="button"
            onclick="toggleExportDropdown(this, event)"
            class="{{ $buttonClass }}"
            title="{{ $buttonTitle }}"
            aria-expanded="false">
        <i data-lucide="file-spreadsheet" class="w-4 h-4 text-emerald-100 shrink-0"></i>
        <span class="truncate">Ekspor Excel / CSV</span>
        <i data-lucide="chevron-down" class="w-3 h-3 text-emerald-200 shrink-0 transition-transform duration-150 export-chevron"></i>
    </button>

    <div class="export-dropdown-menu hidden absolute {{ $dropdownAlign }} mt-2 w-64 max-w-[calc(100vw-2rem)] bg-white rounded-2xl shadow-2xl border border-slate-200/90 p-1.5 z-50 text-left">
        <div class="px-2.5 py-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">
            Pilih Format Unduhan
        </div>
        <a href="{{ $xlsUrl }}"
           onclick="closeAllExportDropdowns()"
           class="flex items-center gap-2.5 p-2.5 rounded-xl hover:bg-emerald-50 transition-colors group">
            <div class="w-8 h-8 rounded-lg bg-emerald-600 text-white font-black text-[10px] flex items-center justify-center shrink-0">
                XLS
            </div>
            <div class="min-w-0 flex-1">
                <div class="flex items-center justify-between gap-1.5">
                    <span class="text-xs font-bold text-slate-900 group-hover:text-emerald-700">Microsoft Excel (.xls)</span>
                    <span class="px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-700 text-[9px] font-bold shrink-0">Rekomendasi</span>
                </div>
                <p class="text-[10px] text-slate-500 truncate mt-0.5">Format tabel rapi &amp; kop resmi</p>
            </div>
        </a>
        <a href="{{ $csvUrl }}"
           onclick="closeAllExportDropdowns()"
           class="flex items-center gap-2.5 p-2.5 rounded-xl hover:bg-slate-50 transition-colors group mt-0.5">
            <div class="w-8 h-8 rounded-lg bg-slate-900 text-white font-black text-[10px] flex items-center justify-center shrink-0">
                CSV
            </div>
            <div class="min-w-0 flex-1">
                <div class="flex items-center justify-between gap-1.5">
                    <span class="text-xs font-bold text-slate-900">CSV (.csv)</span>
                    <span class="px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 text-[9px] font-bold shrink-0">Universal</span>
                </div>
                <p class="text-[10px] text-slate-500 truncate mt-0.5">UTF-8 BOM untuk Sheets / SQL</p>
            </div>
        </a>
    </div>
</div>

@once
<script>
    function closeAllExportDropdowns() {
        document.querySelectorAll('.export-dropdown-menu').forEach(menu => {
            menu.classList.add('hidden');
        });
        document.querySelectorAll('.export-dropdown-container button[aria-expanded]').forEach(btn => {
            btn.setAttribute('aria-expanded', 'false');
            const chevron = btn.querySelector('.export-chevron');
            if (chevron) chevron.classList.remove('rotate-180');
        });
    }

    function toggleExportDropdown(btn, event) {
        if (event) event.stopPropagation();
        const container = btn.closest('.export-dropdown-container');
        const menu = container ? container.querySelector('.export-dropdown-menu') : null;
        if (!menu) return;

        const isHidden = menu.classList.contains('hidden');
        closeAllExportDropdowns();

        if (isHidden) {
            menu.classList.remove('hidden');
            btn.setAttribute('aria-expanded', 'true');
            const chevron = btn.querySelector('.export-chevron');
            if (chevron) chevron.classList.add('rotate-180');
        }
    }

    if (!window.__exportDropdownBound) {
        window.__exportDropdownBound = true;
        document.addEventListener('click', function (e) {
            if (!e.target.closest('.export-dropdown-container')) {
                closeAllExportDropdowns();
            }
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeAllExportDropdowns();
            }
        });
    }
</script>
@endonce
