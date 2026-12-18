@extends('layouts.lms')

@section('title', $pageTitle)
@section('page_title', $pageTitle)
@section('page_subtitle', 'Kelola data master ' . $targetRole . ' pada sistem MIT-LMS')

@section('content')
    <div class="space-y-6">
        <!-- Daftar Data Master (Full Width) -->
        <div class="mas-card" data-tms-total="{{ $users->total() }}">
            <div class="px-5 py-4 border-b border-slate-200 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <h3 class="text-sm font-bold text-slate-900">Daftar {{ ucfirst($targetRole) }}</h3>
                    <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600">{{ $users->total() }} Terdaftar</span>
                </div>
                <div class="flex items-center gap-2 w-full sm:w-auto">
                    <div class="flex-1 sm:flex-initial">
                        @include('partials.export-dropdown', [
                            'xlsUrl' => route('admin.users.export', [$targetRole, 'xls']),
                            'csvUrl' => route('admin.users.export', [$targetRole, 'csv']),
                            'buttonTitle' => 'Ekspor Data ' . ucfirst($targetRole) . ' (Excel / CSV)',
                            'buttonClass' => 'w-full sm:w-auto px-3 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl transition-all shadow-md shadow-emerald-600/20 flex items-center justify-center gap-1.5 cursor-pointer',
                        ])
                    </div>
                    <button type="button" onclick="openAddUserModal()" class="flex-1 sm:flex-initial inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl bg-red-600 hover:bg-red-700 active:scale-95 text-white text-xs font-bold transition shadow-sm cursor-pointer whitespace-nowrap">
                        <i data-lucide="user-plus" class="w-4 h-4 shrink-0"></i>
                        <span>Tambah {{ ucfirst($targetRole) }}</span>
                    </button>
                </div>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($users as $u)
                    <div class="px-5 py-3.5 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-9 h-9 rounded-xl bg-slate-100 text-slate-700 font-bold text-xs flex items-center justify-center shrink-0">
                                {{ strtoupper(substr($u->name, 0, 2)) }}
                            </div>
                            <div class="min-w-0">
                                <div class="text-sm font-bold text-slate-900 truncate">{{ $u->name }}</div>
                                <div class="text-[11px] text-slate-500 truncate">
                                    <span class="font-mono">{{ '@' . $u->username }}</span> • {{ $u->email }} • {{ $u->institution ?: '-' }}
                                </div>
                            </div>
                        </div>

                        <div class="relative shrink-0">
                            <button type="button" onclick="toggleActionMenu({{ $u->id }}, event)" class="p-2 rounded-lg text-slate-500 hover:text-slate-900 hover:bg-slate-100 transition cursor-pointer" title="Aksi">
                                <i data-lucide="more-vertical" class="w-4 h-4"></i>
                            </button>
                            <div id="actionMenu_{{ $u->id }}" class="action-dropdown hidden absolute right-0 mt-1 w-48 bg-white rounded-xl border border-slate-200 shadow-lg py-1.5 z-30">
                                <button type="button"
                                        data-id="{{ $u->id }}"
                                        data-name="{{ $u->name }}"
                                        data-username="{{ $u->username }}"
                                        data-email="{{ $u->email }}"
                                        data-phone="{{ $u->phone }}"
                                        data-institution="{{ $u->institution }}"
                                        onclick="openEditUserModal(this)"
                                        class="w-full px-3.5 py-2 text-left text-xs font-semibold text-slate-700 hover:bg-slate-50 flex items-center gap-2.5 cursor-pointer">
                                    <i data-lucide="pencil" class="w-3.5 h-3.5 text-slate-500"></i>
                                    <span>Edit Data</span>
                                </button>
                                <button type="button"
                                        data-id="{{ $u->id }}"
                                        data-name="{{ $u->name }}"
                                        onclick="openResetPasswordModal(this)"
                                        class="w-full px-3.5 py-2 text-left text-xs font-semibold text-slate-700 hover:bg-slate-50 flex items-center gap-2.5 cursor-pointer">
                                    <i data-lucide="key-round" class="w-3.5 h-3.5 text-amber-500"></i>
                                    <span>Reset / Ubah Password</span>
                                </button>
                                <div class="my-1 border-t border-slate-100"></div>
                                <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Hapus {{ $u->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full px-3.5 py-2 text-left text-xs font-semibold text-red-600 hover:bg-red-50 flex items-center gap-2.5 cursor-pointer">
                                        <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                        <span>Hapus</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-xs text-slate-400">Belum ada data {{ $targetRole }}.</div>
                @endforelse
            </div>
            @if($users->hasPages())
                <div class="px-5 py-3.5 border-t border-slate-200">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Modal Tambah User -->
    <div id="addUserModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-md p-5 relative">
            <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-red-50 text-red-600 flex items-center justify-center">
                        <i data-lucide="user-plus" class="w-4 h-4"></i>
                    </div>
                    <h2 class="text-sm font-bold text-slate-900">Tambah {{ ucfirst($targetRole) }}</h2>
                </div>
                <button type="button" onclick="closeAddUserModal()" class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center transition cursor-pointer">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-3">
                @csrf
                <input type="hidden" name="role" value="{{ $targetRole }}">

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" required placeholder="Nama lengkap..."
                           class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-red-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Username</label>
                    <input type="text" name="username" required placeholder="contoh: budi_mit"
                           class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-mono focus:outline-none focus:border-red-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Email</label>
                    <input type="email" name="email" required placeholder="email@mit.id"
                           class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-red-500">
                </div>
                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">No. HP</label>
                        <input type="text" name="phone" placeholder="08..."
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-red-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Instansi / Sekolah</label>
                        <input type="text" name="institution" placeholder="SMKN / TMS"
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-red-500">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Password Awal</label>
                    <input type="password" name="password" value="password" required
                           class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-red-500">
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" onclick="closeAddUserModal()" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-bold transition cursor-pointer">
                        Simpan {{ ucfirst($targetRole) }}
                    </button>
                </div>
            </form>
        </div>
    </div>
    <!-- Modal Edit User -->
    <div id="editUserModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-md p-5 relative">
            <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center">
                        <i data-lucide="pencil" class="w-4 h-4"></i>
                    </div>
                    <h2 class="text-sm font-bold text-slate-900">Edit {{ ucfirst($targetRole) }}</h2>
                </div>
                <button type="button" onclick="closeEditUserModal()" class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center transition cursor-pointer">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <form id="editUserForm" method="POST" class="space-y-3">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" id="edit_name" required
                           class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-red-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Username</label>
                    <input type="text" name="username" id="edit_username" required
                           class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-mono focus:outline-none focus:border-red-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Email</label>
                    <input type="email" name="email" id="edit_email" required
                           class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-red-500">
                </div>
                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">No. HP</label>
                        <input type="text" name="phone" id="edit_phone"
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-red-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Instansi / Sekolah</label>
                        <input type="text" name="institution" id="edit_institution"
                               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:outline-none focus:border-red-500">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" onclick="closeEditUserModal()" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-bold transition cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Reset / Ubah Password -->
    <div id="resetPasswordModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-sm p-5 relative">
            <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <i data-lucide="key-round" class="w-4 h-4"></i>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">Reset / Ubah Password</h2>
                        <p id="resetPasswordUserName" class="text-[11px] text-slate-500 truncate"></p>
                    </div>
                </div>
                <button type="button" onclick="closeResetPasswordModal()" class="w-8 h-8 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 flex items-center justify-center transition cursor-pointer">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>

            <form id="resetPasswordForm" method="POST" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Password Baru</label>
                    <input type="text" name="password" id="reset_password_input" placeholder="Kosongkan untuk reset ke: password"
                           class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs font-mono focus:outline-none focus:border-red-500">
                    <p class="text-[10px] text-slate-400 mt-1">Contoh: <code class="text-red-600">@02032009</code> atau kosongkan untuk default <code class="text-slate-600">password</code>.</p>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" onclick="closeResetPasswordModal()" class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-bold transition cursor-pointer">
                        Simpan Password
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function openAddUserModal() {
        const modal = document.getElementById('addUserModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }
    function closeAddUserModal() {
        const modal = document.getElementById('addUserModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
    document.getElementById('addUserModal')?.addEventListener('click', function(e) {
        if (e.target === this) closeAddUserModal();
    });

    function toggleActionMenu(id, e) {
        e.stopPropagation();
        document.querySelectorAll('.action-dropdown').forEach(el => {
            if (el.id !== 'actionMenu_' + id) el.classList.add('hidden');
        });
        document.getElementById('actionMenu_' + id)?.classList.toggle('hidden');
    }
    document.addEventListener('click', function() {
        document.querySelectorAll('.action-dropdown').forEach(el => el.classList.add('hidden'));
    });

    function openEditUserModal(btn) {
        document.querySelectorAll('.action-dropdown').forEach(el => el.classList.add('hidden'));
        document.getElementById('editUserForm').action = '/admin/users/' + btn.dataset.id;
        document.getElementById('edit_name').value = btn.dataset.name || '';
        document.getElementById('edit_username').value = btn.dataset.username || '';
        document.getElementById('edit_email').value = btn.dataset.email || '';
        document.getElementById('edit_phone').value = btn.dataset.phone || '';
        document.getElementById('edit_institution').value = btn.dataset.institution || '';
        const modal = document.getElementById('editUserModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }
    function closeEditUserModal() {
        const modal = document.getElementById('editUserModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
    document.getElementById('editUserModal')?.addEventListener('click', function(e) {
        if (e.target === this) closeEditUserModal();
    });

    function openResetPasswordModal(btn) {
        document.querySelectorAll('.action-dropdown').forEach(el => el.classList.add('hidden'));
        document.getElementById('resetPasswordForm').action = '/admin/users/' + btn.dataset.id + '/reset-password';
        document.getElementById('resetPasswordUserName').textContent = btn.dataset.name || '';
        document.getElementById('reset_password_input').value = '';
        const modal = document.getElementById('resetPasswordModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }
    function closeResetPasswordModal() {
        const modal = document.getElementById('resetPasswordModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
    document.getElementById('resetPasswordModal')?.addEventListener('click', function(e) {
        if (e.target === this) closeResetPasswordModal();
    });
</script>
@endpush
