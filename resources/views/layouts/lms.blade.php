<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'MIT-LMS') — PT. Teknologi Multi Sistem</title>

    <!-- AdminLTE 3, Tailwind, Lucide -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .main-header.tms-navbar { background-color: #dc2626 !important; border-bottom: 1px solid #b91c1c !important; }
        .main-header.tms-navbar .nav-link { color: #ffffff !important; }
        .sidebar-dark-danger .nav-sidebar > .nav-item > .nav-link.active { background-color: #dc2626 !important; color: #ffffff !important; }
        .nav-sidebar .nav-link { font-size: 0.84rem !important; font-weight: 500 !important; padding: 0.52rem 0.9rem !important; border-radius: 0.45rem !important; display: flex !important; align-items: center !important; gap: 0.65rem !important; }
        .nav-sidebar .nav-link.active { font-weight: 600 !important; }
        .brand-link { display: flex !important; align-items: center !important; gap: 0.65rem !important; padding: 0.75rem 1rem !important; }
        .brand-link .brand-text { font-size: 1.05rem !important; font-weight: 700 !important; letter-spacing: -0.01em !important; }
        .mas-card { background: #ffffff; border: 1px solid #e2e8f0; border-radius: 1rem; }
        .skeleton-shine { position: relative; overflow: hidden; background-color: #e2e8f0; }
        body.dark-mode .skeleton-shine { background-color: #2f3031; }
        .skeleton-shine::after {
            content: ''; position: absolute; inset: 0; transform: translateX(-100%);
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.85), transparent);
            animation: tmsShimmer 0.9s infinite;
        }
        body.dark-mode .skeleton-shine::after { background: linear-gradient(90deg, transparent, rgba(255,255,255,0.18), transparent); }
        @keyframes tmsShimmer { 100% { transform: translateX(100%); } }
        body.dark-mode .content-wrapper { background-color: #18191a !important; color: #f4f4f5 !important; }
        body.dark-mode .mas-card,
        body.dark-mode .bg-white,
        body.dark-mode nav.fixed.bottom-0 { background-color: #242526 !important; border-color: #3a3b3c !important; color: #f4f4f5 !important; }
        body.dark-mode .bg-slate-100, body.dark-mode .bg-slate-50 { background-color: #303134 !important; }
        body.dark-mode .border-slate-200, body.dark-mode .border-slate-100, body.dark-mode .divide-slate-100 > :not([hidden]) ~ :not([hidden]) { border-color: #3a3b3c !important; }
        body.dark-mode .text-slate-900, body.dark-mode .text-slate-800 { color: #f4f4f5 !important; }
        body.dark-mode .text-slate-700, body.dark-mode .text-slate-600 { color: #d4d4d8 !important; }
        body.dark-mode .text-slate-500, body.dark-mode .text-slate-400 { color: #a1a1aa !important; }
        body.dark-mode input:not([type="checkbox"]):not([type="radio"]), body.dark-mode select, body.dark-mode textarea { background-color: #18191a !important; color: #f4f4f5 !important; border-color: #3e4042 !important; }
    </style>
    @stack('styles')
</head>
<body class="hold-transition sidebar-mini layout-fixed">
@php
    $authUser = auth()->user();
    $isAdmin = $authUser && $authUser->isAdmin();
    $isPembimbing = $authUser && $authUser->isPembimbing();
    $roleLabel = $isAdmin ? 'Admin Data Master' : ($isPembimbing ? 'Pembimbing MIT' : 'Peserta Pelatihan');
    $bannerFile = storage_path('app/sidebar_banners.json');
    $allBanners = file_exists($bannerFile) ? (json_decode(file_get_contents($bannerFile), true) ?: []) : [];
    $sidebarBanner = $authUser ? ($allBanners[$authUser->role] ?? null) : null;
    $hasSidebarBanner = !empty($sidebarBanner['image']) || !empty($sidebarBanner['title']) || !empty($sidebarBanner['subtitle']);
    $navAvatarRel = $authUser ? 'uploads/avatars/user_' . $authUser->id . '.jpg' : '';
    $navHasAvatar = $navAvatarRel && file_exists(public_path($navAvatarRel));
@endphp

<div class="wrapper">
    <!-- Top Navbar (TMS Red AdminLTE Style) -->
    <nav class="main-header navbar navbar-expand navbar-dark tms-navbar">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link d-flex align-items-center" data-widget="pushmenu" href="#" role="button"><i data-lucide="menu" class="w-4 h-4"></i></a>
            </li>
        </ul>

        <ul class="navbar-nav ml-auto align-items-center gap-2">
            <li class="nav-item">
                <button type="button" onclick="toggleTheme()" class="btn btn-link nav-link d-flex align-items-center" title="Ganti Tema (Light / Dark)">
                    <i data-lucide="moon" class="w-4 h-4 d-none" id="themeIconMoon"></i>
                    <i data-lucide="sun" class="w-4 h-4 text-white" id="themeIconSun"></i>
                </button>
            </li>
            <li class="nav-item">
                <a href="{{ route('lms.profile') }}" class="nav-link d-flex align-items-center gap-2 py-1">
                    <div class="w-7 h-7 rounded-lg overflow-hidden bg-white/20 text-white flex items-center justify-center font-bold text-[11px] shrink-0">
                        @if($navHasAvatar)
                            <img src="{{ asset($navAvatarRel) }}?v={{ filemtime(public_path($navAvatarRel)) }}" alt="Avatar" class="w-full h-full object-cover">
                        @else
                            {{ strtoupper(substr($authUser->name ?? 'U', 0, 2)) }}
                        @endif
                    </div>
                    <span class="hidden sm:inline text-xs font-bold text-white">{{ $authUser->name ?? 'User' }}</span>
                </a>
            </li>
        </ul>
    </nav>

    <!-- Left Sidebar (AdminLTE Dark Charcoal + Red Active) -->
    <aside class="main-sidebar sidebar-dark-danger elevation-4">
        <a href="{{ $isAdmin ? route('admin.peserta') : ($isPembimbing ? route('pembimbing.kurikulum') : route('lms.index')) }}" class="brand-link">
            <img src="{{ asset('images/mit-logo.jpg') }}" alt="MIT-LMS Logo" class="w-8 h-8 rounded-lg object-cover shrink-0">
            <span class="brand-text text-white">MIT-LMS</span>
        </a>

        <div class="sidebar px-0">
            @if($hasSidebarBanner)
                <div class="relative w-full h-24 overflow-hidden bg-slate-900 hidden lg:flex items-end border-b border-slate-700">
                    @if(!empty($sidebarBanner['image']))
                        <img src="{{ asset($sidebarBanner['image']) }}" alt="Welcome Banner" class="absolute inset-0 w-full h-full object-cover">
                    @endif
                    <div class="relative z-10 w-full px-3 py-2 bg-gradient-to-t from-black/85 via-black/45 to-transparent">
                        @if(!empty($sidebarBanner['title']))
                            <div class="text-xs font-bold text-white leading-tight truncate">{{ $sidebarBanner['title'] }}</div>
                        @endif
                        @if(!empty($sidebarBanner['subtitle']))
                            <div class="text-[10px] text-slate-200 truncate">{{ $sidebarBanner['subtitle'] }}</div>
                        @endif
                    </div>
                </div>
            @endif

            <nav class="mt-2 px-2">
                <ul class="nav nav-pills nav-sidebar flex-column" role="menu">
                    @if($isAdmin)
                        <li class="nav-item">
                            <a href="{{ route('admin.peserta') }}" class="nav-link {{ request()->routeIs('admin.peserta') ? 'active' : '' }}">
                                <i data-lucide="users" class="w-4 h-4 shrink-0"></i>
                                <p>Data Peserta</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.pembimbing') }}" class="nav-link {{ request()->routeIs('admin.pembimbing') ? 'active' : '' }}">
                                <i data-lucide="user-check" class="w-4 h-4 shrink-0"></i>
                                <p>Data Pembimbing</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.banners') }}" class="nav-link {{ request()->routeIs('admin.banners*') ? 'active' : '' }}">
                                <i data-lucide="image" class="w-4 h-4 shrink-0"></i>
                                <p>Banner Sidebar</p>
                            </a>
                        </li>
                    @elseif($isPembimbing)
                        <li class="nav-item">
                            <a href="{{ route('pembimbing.kurikulum') }}" class="nav-link {{ request()->routeIs('pembimbing.*') ? 'active' : '' }}">
                                <i data-lucide="layers" class="w-4 h-4 shrink-0"></i>
                                <p>Kelola Kurikulum</p>
                            </a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a href="{{ route('lms.index') }}" class="nav-link {{ request()->routeIs('lms.index', 'lms.course', 'lms.topic') ? 'active' : '' }}">
                                <i data-lucide="graduation-cap" class="w-4 h-4 shrink-0"></i>
                                <p>Program Saya</p>
                            </a>
                        </li>
                    @endif

                    <li class="nav-item mt-2">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="nav-link text-danger w-100 text-left border-0 bg-transparent cursor-pointer">
                                <i data-lucide="log-out" class="w-4 h-4 shrink-0"></i>
                                <p>Logout</p>
                            </button>
                        </form>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <!-- Content Wrapper -->
    <div class="content-wrapper p-3 p-md-4 pb-20 md:pb-6">
        <div class="mb-4">
            <h1 class="text-lg sm:text-xl font-extrabold text-slate-900">@yield('page_title', 'MIT-LMS')</h1>
            <p class="text-xs text-slate-500">@yield('page_subtitle', 'Platform Bimbingan Teknologi & Bootcamp • PT. Teknologi Multi Sistem')</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show text-xs font-weight-bold" role="alert">
                <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger text-xs font-weight-bold" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <div id="tmsPageSkeleton" class="hidden opacity-0 transition-opacity duration-300 mas-card p-5 space-y-5">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="h-5 w-40 rounded-lg skeleton-shine"></div>
                    <div class="h-5 w-16 rounded-full skeleton-shine"></div>
                </div>
                <div class="h-9 w-28 rounded-xl skeleton-shine"></div>
            </div>
            <div class="space-y-4">
                @for($s = 0; $s < 6; $s++)
                    <div class="flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3 flex-1">
                            <div class="w-10 h-10 rounded-xl skeleton-shine shrink-0"></div>
                            <div class="space-y-2 flex-1 max-w-md">
                                <div class="h-3.5 w-3/4 rounded-md skeleton-shine"></div>
                                <div class="h-2.5 w-1/2 rounded-md skeleton-shine"></div>
                            </div>
                        </div>
                        <div class="h-6 w-16 rounded-lg skeleton-shine shrink-0"></div>
                    </div>
                @endfor
            </div>
        </div>

        <div id="tmsPageContent" class="transition-opacity duration-300 opacity-100">
            @yield('content')
        </div>
    </div>
</div>

<!-- Mobile Bottom Navigation -->
<nav class="md:hidden fixed bottom-0 inset-x-0 z-30 bg-white border-t border-slate-200 h-16 px-4 flex items-center justify-around">
    <a href="{{ $isAdmin ? route('admin.peserta') : ($isPembimbing ? route('pembimbing.kurikulum') : route('lms.index')) }}" class="flex flex-col items-center gap-0.5 text-[10px] font-semibold text-red-600">
        <i data-lucide="{{ $isAdmin ? 'users' : ($isPembimbing ? 'layers' : 'graduation-cap') }}" class="w-5 h-5"></i>
        <span>{{ $isAdmin ? 'Master' : ($isPembimbing ? 'Kurikulum' : 'Pelatihan') }}</span>
    </a>
    <a href="{{ route('lms.profile') }}" class="flex flex-col items-center gap-0.5 text-[10px] font-semibold text-slate-500">
        <i data-lucide="user" class="w-5 h-5"></i>
        <span>Profil</span>
    </a>
</nav>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script>
    lucide.createIcons();

    function syncThemeIcon() {
        const isDark = document.body.classList.contains('dark-mode');
        document.getElementById('themeIconMoon')?.classList.toggle('d-none', !isDark);
        document.getElementById('themeIconSun')?.classList.toggle('d-none', isDark);
    }
    function toggleTheme() {
        const isDark = document.body.classList.toggle('dark-mode');
        localStorage.setItem('mit_theme', isDark ? 'dark' : 'light');
        syncThemeIcon();
    }
    if (localStorage.getItem('mit_theme') === 'dark') {
        document.body.classList.add('dark-mode');
    }
    syncThemeIcon();

    (function() {
        const totalEl = document.querySelector('[data-tms-total]');
        const total = totalEl ? parseInt(totalEl.getAttribute('data-tms-total') || '0', 10) : 0;
        const skel = document.getElementById('tmsPageSkeleton');
        const cont = document.getElementById('tmsPageContent');
        if (total > 10 && skel && cont) {
            cont.classList.add('hidden', 'opacity-0');
            cont.classList.remove('opacity-100');
            skel.classList.remove('hidden', 'opacity-0');
            skel.classList.add('opacity-100');
            setTimeout(() => {
                skel.classList.remove('opacity-100');
                skel.classList.add('opacity-0');
                setTimeout(() => {
                    skel.classList.add('hidden');
                    cont.classList.remove('hidden');
                    requestAnimationFrame(() => {
                        cont.classList.remove('opacity-0');
                        cont.classList.add('opacity-100');
                    });
                }, 220);
            }, 700);
        }
    })();

    // Unsaved Changes Warning
    (function() {
        let isDirty = false;
        document.addEventListener('input', (e) => {
            const form = e.target.closest('form');
            if (form && (form.method || '').toUpperCase() !== 'GET') isDirty = true;
        });
        document.addEventListener('change', (e) => {
            const form = e.target.closest('form');
            if (form && (form.method || '').toUpperCase() !== 'GET') isDirty = true;
        });
        document.addEventListener('submit', () => { isDirty = false; });
        window.addEventListener('beforeunload', (e) => {
            if (isDirty) { e.preventDefault(); e.returnValue = ''; }
        });
    })();
</script>
@stack('scripts')
</body>
</html>
