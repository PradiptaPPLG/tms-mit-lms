<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
    <title>@yield('title', 'Beranda') • MIT-LMS • PT. Teknologi Multi Sistem</title>

    <!-- Google Fonts: Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Outfit', 'sans-serif'],
                    },
                    colors: {
                        tms: {
                            red: '#ef4444',
                            redDark: '#dc2626',
                            redDarker: '#991b1b',
                            redLight: '#fee2e2',
                            redLighter: '#fef2f2',
                            black: '#090d16',
                            charcoal: '#0f172a',
                            slate: '#1e293b'
                        }
                    }
                }
            }
        }
    </script>

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        html, body {
            overflow-x: hidden;
            max-width: 100vw;
        }
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #f8fafc;
            color: #0f172a;
            -webkit-tap-highlight-color: transparent;
        }
        .mas-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.04), 0 1px 2px -1px rgba(0, 0, 0, 0.04);
            min-width: 0;
            max-width: 100%;
        }
        .mas-card-hover {
            transition: all 0.2s ease-in-out;
        }
        .mas-card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.08), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
        }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .prose-lms h3 {
            font-size: 1.125rem;
            font-weight: 700;
            color: #0f172a;
            margin-top: 1.25rem;
            margin-bottom: 0.5rem;
        }
        .prose-lms p {
            color: #334155;
            line-height: 1.75;
            margin-bottom: 0.85rem;
        }
        .prose-lms ul {
            list-style-type: disc;
            padding-left: 1.25rem;
            margin-bottom: 1rem;
            color: #334155;
        }
        .prose-lms li {
            margin-bottom: 0.35rem;
            line-height: 1.65;
        }
        .prose-lms pre {
            background: #0f172a;
            color: #f8fafc;
            padding: 1rem;
            border-radius: 0.75rem;
            overflow-x: auto;
            font-size: 0.875rem;
            margin-bottom: 1rem;
        }
        .prose-lms code {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.875em;
            background: #f1f5f9;
            color: #dc2626;
            padding: 0.15rem 0.35rem;
            border-radius: 0.35rem;
        }
        .prose-lms pre code {
            background: transparent;
            color: inherit;
            padding: 0;
        }
    </style>
    @stack('styles')
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
    @php
        $authUser = auth()->user();
        $isAdmin = $authUser && $authUser->isAdmin();
        $isPembimbing = $authUser && $authUser->isPembimbing();
        $roleLabel = $isAdmin ? 'Admin Data Master' : ($isPembimbing ? 'Pembimbing MIT' : 'Peserta Pelatihan');
        $bannerFile = storage_path('app/sidebar_banners.json');
        $allBanners = file_exists($bannerFile) ? (json_decode(file_get_contents($bannerFile), true) ?: []) : [];
        $sidebarBanner = $authUser ? ($allBanners[$authUser->role] ?? null) : null;
        $hasSidebarBanner = !empty($sidebarBanner['image']) || !empty($sidebarBanner['title']) || !empty($sidebarBanner['subtitle']);
    @endphp

    <style>
        @media (min-width: 768px) {
            html.sidebar-collapsed #desktopSidebar { transform: translateX(-100%); }
            html.sidebar-collapsed #mainContentWrapper { padding-left: 0 !important; }
        }
        /* Dark Mode Global Overrides (TMS Neutral Charcoal Style) */
        html.dark body,
        html.dark #mainContentWrapper,
        html.dark .bg-slate-50,
        html.dark .bg-gray-50 { background-color: #18191a !important; color: #f4f4f5 !important; }
        html.dark aside,
        html.dark header,
        html.dark .mas-card,
        html.dark .bg-white,
        html.dark .bg-white\/95,
        html.dark .bg-white\/90,
        html.dark nav.fixed.bottom-0 { background-color: #242526 !important; color: #f4f4f5 !important; }
        html.dark .bg-slate-100,
        html.dark .bg-slate-50\/50 { background-color: #3a3b3c !important; }
        html.dark .border-slate-200,
        html.dark .border-slate-200\/80,
        html.dark .border-slate-100,
        html.dark .border-gray-200 { border-color: #3a3b3c !important; }
        html.dark .divide-slate-100 > :not([hidden]) ~ :not([hidden]),
        html.dark .divide-slate-200 > :not([hidden]) ~ :not([hidden]) { border-color: #3a3b3c !important; }
        html.dark .text-slate-900,
        html.dark .text-slate-800,
        html.dark .text-gray-900,
        html.dark .text-gray-800 { color: #f4f4f5 !important; }
        html.dark .text-slate-700,
        html.dark .text-slate-600,
        html.dark .text-gray-700,
        html.dark .text-gray-600 { color: #d4d4d8 !important; }
        html.dark .text-slate-500,
        html.dark .text-slate-400 { color: #a1a1aa !important; }
        html.dark input:not([type="checkbox"]):not([type="radio"]),
        html.dark select,
        html.dark textarea { background-color: #18191a !important; color: #f4f4f5 !important; border-color: #3e4042 !important; }
        html.dark .bg-red-50 { background-color: rgba(220, 38, 38, 0.16) !important; }
        html.dark .hover\:bg-slate-50:hover,
        html.dark .hover\:bg-slate-100:hover { background-color: #3a3b3c !important; }
        html.dark .hover\:text-slate-900:hover { color: #ffffff !important; }
        .skeleton-shine {
            position: relative;
            overflow: hidden;
            background-color: #e2e8f0;
        }
        html.dark .skeleton-shine { background-color: #2f3031; }
        .skeleton-shine::after {
            content: '';
            position: absolute;
            inset: 0;
            transform: translateX(-100%);
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.85), transparent);
            animation: tmsShimmer 0.9s infinite;
        }
        html.dark .skeleton-shine::after {
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.18), transparent);
        }
        @keyframes tmsShimmer { 100% { transform: translateX(100%); } }
    </style>
    <script>
        if (localStorage.getItem('mit_sidebar_collapsed') === '1') {
            document.documentElement.classList.add('sidebar-collapsed');
        }
        if (localStorage.getItem('mit_theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
    </script>

    <!-- 1. DESKTOP LEFT SIDEBAR (Hitam - Putih - Merah TMS Style, Konsisten dengan SIMAK-TMS) -->
    <aside id="desktopSidebar" class="fixed inset-y-0 left-0 w-64 bg-white border-r border-slate-200 hidden md:flex flex-col justify-between z-30 overflow-y-auto no-scrollbar transition-transform duration-300 ease-in-out">
        <div>
            <!-- App Brand Header -->
            <div class="h-16 flex items-center px-6 border-b border-slate-100 gap-3">
                <img src="{{ asset('images/mit-logo.jpg') }}" alt="MIT-LMS Logo" class="w-9 h-9 rounded-xl object-cover shadow-sm shrink-0">
                <div>
                    <div class="font-black text-base tracking-tight text-slate-900 flex items-center gap-1.5">
                        <span>MIT-LMS</span>
                        <span class="text-[9px] font-bold uppercase px-1.5 py-0.5 rounded bg-red-50 text-red-600 border border-red-200">BIMTEK</span>
                    </div>
                    <div class="text-[10px] text-slate-400 font-medium">PT. Teknologi Multi Sistem</div>
                </div>
            </div>

            @if($hasSidebarBanner)
                <!-- Sidebar Welcome Banner (TMS Style) -->
                <div class="relative w-full h-28 overflow-hidden bg-slate-900 flex items-end border-b border-slate-200">
                    @if(!empty($sidebarBanner['image']))
                        <img src="{{ asset($sidebarBanner['image']) }}" alt="Welcome Banner" class="absolute inset-0 w-full h-full object-cover">
                    @endif
                    <div class="relative z-10 w-full px-4 py-3 bg-gradient-to-t from-black/85 via-black/45 to-transparent">
                        @if(!empty($sidebarBanner['title']))
                            <div class="text-xs font-bold text-white leading-tight truncate">{{ $sidebarBanner['title'] }}</div>
                        @endif
                        @if(!empty($sidebarBanner['subtitle']))
                            <div class="text-[10px] text-slate-200 truncate mt-0.5">{{ $sidebarBanner['subtitle'] }}</div>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Navigation Links -->
            <nav class="py-3.5 space-y-0.5">
                <div class="px-6 pb-1.5 text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                    {{ $isAdmin ? 'Data Master Admin' : ($isPembimbing ? 'Area Pembimbing' : 'Aktivitas Peserta') }}
                </div>

                @if($isAdmin)
                    <a href="{{ route('admin.peserta') }}"
                       class="flex items-center gap-2.5 px-6 py-2.5 text-[13px] transition-all {{ request()->routeIs('admin.peserta') ? 'bg-red-50 text-red-600 font-semibold border-l-4 border-red-600' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium border-l-4 border-transparent' }}">
                        <i data-lucide="users" class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.peserta') ? 'text-red-600' : 'text-slate-400' }}"></i>
                        <span class="truncate">Data Peserta</span>
                    </a>
                    <a href="{{ route('admin.pembimbing') }}"
                       class="flex items-center gap-2.5 px-6 py-2.5 text-[13px] transition-all {{ request()->routeIs('admin.pembimbing') ? 'bg-red-50 text-red-600 font-semibold border-l-4 border-red-600' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium border-l-4 border-transparent' }}">
                        <i data-lucide="user-check" class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.pembimbing') ? 'text-red-600' : 'text-slate-400' }}"></i>
                        <span class="truncate">Data Pembimbing</span>
                    </a>
                    <a href="{{ route('admin.banners') }}"
                       class="flex items-center gap-2.5 px-6 py-2.5 text-[13px] transition-all {{ request()->routeIs('admin.banners*') ? 'bg-red-50 text-red-600 font-semibold border-l-4 border-red-600' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium border-l-4 border-transparent' }}">
                        <i data-lucide="image" class="w-4 h-4 shrink-0 {{ request()->routeIs('admin.banners*') ? 'text-red-600' : 'text-slate-400' }}"></i>
                        <span class="truncate">Banner Sidebar</span>
                    </a>
                @elseif($isPembimbing)
                    <a href="{{ route('pembimbing.kurikulum') }}"
                       class="flex items-center gap-2.5 px-6 py-2.5 text-[13px] transition-all {{ request()->routeIs('pembimbing.*') ? 'bg-red-50 text-red-600 font-semibold border-l-4 border-red-600' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium border-l-4 border-transparent' }}">
                        <i data-lucide="layers" class="w-4 h-4 shrink-0 {{ request()->routeIs('pembimbing.*') ? 'text-red-600' : 'text-slate-400' }}"></i>
                        <span class="truncate">Kelola Kurikulum</span>
                    </a>
                @else
                    <a href="{{ route('lms.index') }}"
                       class="flex items-center gap-2.5 px-6 py-2.5 text-[13px] transition-all {{ request()->routeIs('lms.index', 'lms.course', 'lms.topic') ? 'bg-red-50 text-red-600 font-semibold border-l-4 border-red-600' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium border-l-4 border-transparent' }}">
                        <i data-lucide="graduation-cap" class="w-4 h-4 shrink-0 {{ request()->routeIs('lms.index', 'lms.course', 'lms.topic') ? 'text-red-600' : 'text-slate-400' }}"></i>
                        <span class="truncate">Program Saya</span>
                    </a>
                @endif

            </nav>
        </div>
    </aside>

    <!-- 2. MOBILE DRAWER OVERLAY & SIDEBAR -->
    <div id="mobileDrawerOverlay" onclick="closeMobileDrawer()" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-40 hidden md:hidden"></div>
    <aside id="mobileDrawer" class="fixed inset-y-0 left-0 w-64 bg-white border-r border-slate-200 z-50 -translate-x-full transition-transform duration-200 md:hidden flex flex-col justify-between">
        <div>
            <div class="h-16 flex items-center justify-between px-5 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <img src="{{ asset('images/mit-logo.jpg') }}" alt="MIT-LMS Logo" class="w-8 h-8 rounded-xl object-cover">
                    <span class="font-black text-base text-slate-900">MIT-LMS</span>
                </div>
                <button type="button" onclick="closeMobileDrawer()" class="p-1.5 rounded-lg text-slate-500 hover:bg-slate-100">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
            <nav class="p-4 space-y-1">
                @if($isAdmin)
                    <a href="{{ route('admin.peserta') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm {{ request()->routeIs('admin.peserta') ? 'bg-red-50 text-red-600 font-semibold' : 'text-slate-600' }}">
                        <i data-lucide="users" class="w-4 h-4"></i>
                        <span>Data Peserta</span>
                    </a>
                    <a href="{{ route('admin.pembimbing') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm {{ request()->routeIs('admin.pembimbing') ? 'bg-red-50 text-red-600 font-semibold' : 'text-slate-600' }}">
                        <i data-lucide="user-check" class="w-4 h-4"></i>
                        <span>Data Pembimbing</span>
                    </a>
                @elseif($isPembimbing)
                    <a href="{{ route('pembimbing.kurikulum') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm {{ request()->routeIs('pembimbing.*') ? 'bg-red-50 text-red-600 font-semibold' : 'text-slate-600' }}">
                        <i data-lucide="layers" class="w-4 h-4"></i>
                        <span>Kelola Kurikulum</span>
                    </a>
                @else
                    <a href="{{ route('lms.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm {{ request()->routeIs('lms.index', 'lms.course', 'lms.topic') ? 'bg-red-50 text-red-600 font-semibold' : 'text-slate-600' }}">
                        <i data-lucide="graduation-cap" class="w-4 h-4"></i>
                        <span>Program Saya</span>
                    </a>
                @endif
                <a href="{{ route('lms.profile') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm {{ request()->routeIs('lms.profile*') ? 'bg-red-50 text-red-600 font-semibold' : 'text-slate-600' }}">
                    <i data-lucide="user" class="w-4 h-4"></i>
                    <span>Profil Saya</span>
                </a>
            </nav>
        </div>
        <div class="p-4 border-t border-slate-100">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-2.5 rounded-xl text-xs font-semibold text-red-600 bg-red-50 border border-red-200">
                    <i data-lucide="log-out" class="w-4 h-4"></i>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- 3. MAIN CONTENT AREA -->
    <div id="mainContentWrapper" class="md:pl-64 flex flex-col min-h-screen pb-20 md:pb-0 transition-[padding] duration-300 ease-in-out">
        <!-- Topbar -->
        <header class="sticky top-0 z-20 bg-white/95 backdrop-blur-md border-b border-slate-200/80 h-16 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" onclick="openMobileDrawer()" class="md:hidden w-9 h-9 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center shrink-0">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <button type="button" onclick="toggleDesktopSidebar()" class="hidden md:flex w-9 h-9 rounded-xl hover:bg-slate-100 active:scale-95 text-slate-700 items-center justify-center shrink-0 transition-all cursor-pointer" title="Sembunyikan / Tampilkan Sidebar">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <div class="min-w-0">
                    <h1 class="text-base sm:text-lg font-bold text-slate-900 truncate">@yield('page_title', 'Katalog Pelatihan MIT')</h1>
                    <p class="text-[11px] text-slate-500 hidden sm:block truncate">@yield('page_subtitle', 'Program Bimbingan Teknologi & Bootcamp • PT. Teknologi Multi Sistem')</p>
                </div>
            </div>

            <div class="flex items-center gap-2.5 shrink-0">
                <button type="button" onclick="toggleTheme()" id="themeToggleBtn" class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-slate-200 active:scale-95 text-slate-700 flex items-center justify-center transition-all cursor-pointer" title="Ganti Tema (Light / Dark)">
                    <i data-lucide="moon" id="themeIconMoon" class="w-4 h-4"></i>
                    <i data-lucide="sun" id="themeIconSun" class="w-4 h-4 hidden text-amber-400"></i>
                </button>
                @php
                    $navAvatarRel = $authUser ? 'uploads/avatars/user_' . $authUser->id . '.jpg' : '';
                    $navHasAvatar = $navAvatarRel && file_exists(public_path($navAvatarRel));
                @endphp
                <a href="{{ route('lms.profile') }}" class="flex items-center gap-2.5 pl-2.5 sm:border-l border-slate-200 hover:opacity-85 transition" title="Profil Saya">
                    <div class="w-9 h-9 rounded-xl overflow-hidden {{ $isAdmin ? 'bg-slate-900 text-white' : 'bg-red-50 text-red-600 border border-red-200' }} flex items-center justify-center font-bold text-xs shrink-0">
                        @if($navHasAvatar)
                            <img src="{{ asset($navAvatarRel) }}?v={{ filemtime(public_path($navAvatarRel)) }}" alt="Avatar" class="w-full h-full object-cover">
                        @else
                            {{ strtoupper(substr($authUser->name, 0, 2)) }}
                        @endif
                    </div>
                    <div class="hidden sm:block text-left">
                        <div class="text-xs font-bold text-slate-800 leading-tight uppercase">{{ $authUser->name }}</div>
                        <div class="text-[10px] font-semibold text-red-600 uppercase">{{ $roleLabel }}</div>
                    </div>
                </a>
                <form action="{{ route('logout') }}" method="POST" class="shrink-0">
                    @csrf
                    <button type="submit" class="w-9 h-9 rounded-xl hover:bg-red-50 text-slate-500 hover:text-red-600 flex items-center justify-center transition cursor-pointer" title="Keluar / Logout">
                        <i data-lucide="log-out" class="w-4 h-4"></i>
                    </button>
                </form>
            </div>
        </header>

        <!-- Flash Messages -->
        @if(session('success'))
            <div class="px-4 sm:px-6 lg:px-8 pt-4 max-w-7xl w-full mx-auto">
                <div class="rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm font-medium flex items-center gap-2.5">
                    <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0"></i>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="px-4 sm:px-6 lg:px-8 pt-4 max-w-7xl w-full mx-auto">
                <div class="rounded-xl bg-red-50 border border-red-200 text-red-800 px-4 py-3 text-sm">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <!-- Page Content -->
        <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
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
        </main>
    </div>

    <!-- 4. MOBILE BOTTOM NAVIGATION (Floating Center Button ala SIMAK-TMS / MAS-PKL) -->
    <nav class="fixed bottom-0 left-0 right-0 z-30 bg-white/95 backdrop-blur-md border-t border-slate-200 md:hidden h-16 px-2">
        <div class="grid grid-cols-3 items-center h-full max-w-md mx-auto">
            <button type="button" onclick="openMobileDrawer()"
                    class="flex flex-col items-center justify-center gap-0.5 text-[10px] font-semibold text-slate-500">
                <i data-lucide="menu" class="w-5 h-5"></i>
                <span>Menu</span>
            </button>

            <!-- Floating Center Button -->
            <div class="flex flex-col items-center justify-center relative -top-4">
                <a href="{{ $isAdmin ? route('admin.peserta') : ($isPembimbing ? route('pembimbing.kurikulum') : route('lms.index')) }}"
                   class="w-[52px] h-[52px] rounded-full flex items-center justify-center shadow-lg border-4 border-white transition-transform active:scale-95 bg-red-600 text-white shadow-red-600/30">
                    <i data-lucide="{{ $isAdmin ? 'users' : ($isPembimbing ? 'layers' : 'graduation-cap') }}" class="w-6 h-6"></i>
                </a>
                <span class="text-[10px] font-bold mt-0.5 text-red-600">
                    {{ $isAdmin ? 'Master' : ($isPembimbing ? 'Kurikulum' : 'Pelatihan') }}
                </span>
            </div>

            <a href="{{ route('lms.profile') }}"
               class="flex flex-col items-center justify-center gap-0.5 text-[10px] font-semibold {{ request()->routeIs('lms.profile*') ? 'text-red-600' : 'text-slate-500' }}">
                <i data-lucide="user" class="w-5 h-5"></i>
                <span>Profil</span>
            </a>
        </div>
    </nav>

    <script>
        lucide.createIcons();
        function openMobileDrawer() {
            document.getElementById('mobileDrawerOverlay').classList.remove('hidden');
            document.getElementById('mobileDrawer').classList.remove('-translate-x-full');
        }
        function closeMobileDrawer() {
            document.getElementById('mobileDrawerOverlay').classList.add('hidden');
            document.getElementById('mobileDrawer').classList.add('-translate-x-full');
        }
        function toggleDesktopSidebar() {
            const collapsed = document.documentElement.classList.toggle('sidebar-collapsed');
            localStorage.setItem('mit_sidebar_collapsed', collapsed ? '1' : '0');
        }
        function syncThemeIcon() {
            const isDark = document.documentElement.classList.contains('dark');
            const moon = document.getElementById('themeIconMoon');
            const sun = document.getElementById('themeIconSun');
            if (moon && sun) {
                moon.classList.toggle('hidden', isDark);
                sun.classList.toggle('hidden', !isDark);
            }
        }
        function toggleTheme() {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('mit_theme', isDark ? 'dark' : 'light');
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
