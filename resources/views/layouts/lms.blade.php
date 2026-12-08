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
    @endphp

    <!-- 1. DESKTOP LEFT SIDEBAR (Hitam - Putih - Merah TMS Style, Konsisten dengan SIMAK-TMS) -->
    <aside class="fixed inset-y-0 left-0 w-64 bg-white border-r border-slate-200 hidden md:flex flex-col justify-between z-30 overflow-y-auto no-scrollbar">
        <div>
            <!-- App Brand Header -->
            <div class="h-16 flex items-center px-6 border-b border-slate-100 gap-3">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-red-500 to-red-700 flex items-center justify-center font-black text-white text-xs shadow-sm shrink-0">
                    MIT
                </div>
                <div>
                    <div class="font-black text-base tracking-tight text-slate-900 flex items-center gap-1.5">
                        <span>MIT-LMS</span>
                        <span class="text-[9px] font-bold uppercase px-1.5 py-0.5 rounded bg-red-50 text-red-600 border border-red-200">BIMTEK</span>
                    </div>
                    <div class="text-[10px] text-slate-400 font-medium">PT. Teknologi Multi Sistem</div>
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="p-3.5 space-y-1">
                <div class="px-3 pb-1 text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                    {{ $isAdmin ? 'Area Instruktur / Admin' : 'Aktivitas Peserta' }}
                </div>

                <a href="{{ route('lms.index') }}"
                   class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-[13px] transition-all {{ request()->routeIs('lms.index', 'lms.course', 'lms.material') ? 'bg-red-50 text-red-600 font-semibold border-l-2 border-red-600' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 font-medium border-l-2 border-transparent' }}">
                    <i data-lucide="graduation-cap" class="w-4 h-4 shrink-0 {{ request()->routeIs('lms.index', 'lms.course', 'lms.material') ? 'text-red-600' : 'text-slate-400' }}"></i>
                    <span class="truncate">Katalog Pelatihan</span>
                </a>

                @if($isAdmin)
                    <a href="{{ route('lms.manage') }}"
                       class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-[13px] transition-all {{ request()->routeIs('lms.manage') ? 'bg-red-50 text-red-600 font-semibold border-l-2 border-red-600' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 font-medium border-l-2 border-transparent' }}">
                        <i data-lucide="layers" class="w-4 h-4 shrink-0 {{ request()->routeIs('lms.manage') ? 'text-red-600' : 'text-slate-400' }}"></i>
                        <span class="truncate">Kelola Kurikulum</span>
                    </a>
                    <a href="{{ route('lms.builder') }}"
                       class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-[13px] transition-all {{ request()->routeIs('lms.builder') ? 'bg-red-50 text-red-600 font-semibold border-l-2 border-red-600' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 font-medium border-l-2 border-transparent' }}">
                        <i data-lucide="layout-template" class="w-4 h-4 shrink-0 {{ request()->routeIs('lms.builder') ? 'text-red-600' : 'text-slate-400' }}"></i>
                        <span class="truncate">Canvas Builder</span>
                    </a>
                @endif

                <a href="{{ route('lms.profile') }}"
                   class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-[13px] transition-all {{ request()->routeIs('lms.profile*') ? 'bg-red-50 text-red-600 font-semibold border-l-2 border-red-600' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900 font-medium border-l-2 border-transparent' }}">
                    <i data-lucide="user" class="w-4 h-4 shrink-0 {{ request()->routeIs('lms.profile*') ? 'text-red-600' : 'text-slate-400' }}"></i>
                    <span class="truncate">Profil Saya</span>
                </a>
            </nav>
        </div>

        <!-- Sidebar Footer: User & Logout -->
        <div class="p-3.5 border-t border-slate-100 space-y-2">
            <a href="{{ route('lms.profile') }}" class="flex items-center gap-2.5 p-2 rounded-xl hover:bg-slate-50 transition">
                <div class="w-8 h-8 rounded-full {{ $isAdmin ? 'bg-slate-900 text-white' : 'bg-red-50 text-red-600 border border-red-200' }} flex items-center justify-center font-bold text-xs shrink-0">
                    {{ strtoupper(substr($authUser->name, 0, 2)) }}
                </div>
                <div class="min-w-0 flex-1">
                    <div class="text-xs font-bold text-slate-900 truncate">{{ $authUser->name }}</div>
                    <div class="text-[10px] text-slate-500 truncate">{{ $isAdmin ? 'Admin / Instruktur' : 'Peserta Pelatihan' }}</div>
                </div>
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:text-red-600 hover:bg-red-50 border border-slate-200 transition">
                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- 2. MOBILE DRAWER OVERLAY & SIDEBAR -->
    <div id="mobileDrawerOverlay" onclick="closeMobileDrawer()" class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-40 hidden md:hidden"></div>
    <aside id="mobileDrawer" class="fixed inset-y-0 left-0 w-64 bg-white border-r border-slate-200 z-50 -translate-x-full transition-transform duration-200 md:hidden flex flex-col justify-between">
        <div>
            <div class="h-16 flex items-center justify-between px-5 border-b border-slate-100">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-xl bg-gradient-to-br from-red-500 to-red-700 flex items-center justify-center font-black text-white text-xs">MIT</div>
                    <span class="font-black text-base text-slate-900">MIT-LMS</span>
                </div>
                <button type="button" onclick="closeMobileDrawer()" class="p-1.5 rounded-lg text-slate-500 hover:bg-slate-100">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
            <nav class="p-4 space-y-1">
                <a href="{{ route('lms.index') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm {{ request()->routeIs('lms.index', 'lms.course', 'lms.material') ? 'bg-red-50 text-red-600 font-semibold' : 'text-slate-600' }}">
                    <i data-lucide="graduation-cap" class="w-4 h-4"></i>
                    <span>Katalog Pelatihan</span>
                </a>
                @if($isAdmin)
                    <a href="{{ route('lms.manage') }}" class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm {{ request()->routeIs('lms.manage') ? 'bg-red-50 text-red-600 font-semibold' : 'text-slate-600' }}">
                        <i data-lucide="layers" class="w-4 h-4"></i>
                        <span>Kelola Kurikulum</span>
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
    <div class="md:pl-64 flex flex-col min-h-screen pb-20 md:pb-0">
        <!-- Topbar -->
        <header class="sticky top-0 z-20 bg-white/95 backdrop-blur-md border-b border-slate-200/80 h-16 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <button type="button" onclick="openMobileDrawer()" class="md:hidden w-9 h-9 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center shrink-0">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                </button>
                <div class="min-w-0">
                    <h1 class="text-base sm:text-lg font-bold text-slate-900 truncate">@yield('page_title', 'Katalog Pelatihan MIT')</h1>
                    <p class="text-[11px] text-slate-500 hidden sm:block truncate">@yield('page_subtitle', 'Program Bimbingan Teknologi & Bootcamp • PT. Teknologi Multi Sistem')</p>
                </div>
            </div>

            <div class="flex items-center gap-2.5 shrink-0">
                @if($isAdmin)
                    <a href="{{ route('lms.manage') }}"
                       class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold border border-slate-200 text-slate-700 hover:bg-slate-50 transition">
                        <i data-lucide="plus-circle" class="w-3.5 h-3.5 text-red-600"></i>
                        <span>Kelola Materi</span>
                    </a>
                @endif

                <a href="{{ route('lms.profile') }}" class="flex items-center gap-2 pl-2 sm:border-l border-slate-200">
                    <div class="w-8 h-8 rounded-full {{ $isAdmin ? 'bg-slate-900 text-white' : 'bg-red-50 text-red-600 border border-red-200' }} flex items-center justify-center font-bold text-xs">
                        {{ strtoupper(substr($authUser->name, 0, 2)) }}
                    </div>
                    <div class="hidden sm:block text-left">
                        <div class="text-xs font-semibold text-slate-800 leading-tight">{{ $authUser->name }}</div>
                        <div class="text-[10px] text-slate-500">{{ $isAdmin ? 'Admin / Instruktur' : 'Peserta Pelatihan' }}</div>
                    </div>
                </a>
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
            @yield('content')
        </main>
    </div>

    <!-- 4. MOBILE BOTTOM NAVIGATION (Floating Center Button ala SIMAK-TMS / MAS-PKL) -->
    <nav class="fixed bottom-0 left-0 right-0 z-30 bg-white/95 backdrop-blur-md border-t border-slate-200 md:hidden h-16 px-2">
        <div class="grid {{ $isAdmin ? 'grid-cols-5' : 'grid-cols-3' }} items-center h-full max-w-md mx-auto">
            @if($isAdmin)
                <a href="{{ route('lms.manage') }}"
                   class="flex flex-col items-center justify-center gap-0.5 text-[10px] font-semibold {{ request()->routeIs('lms.manage') ? 'text-red-600' : 'text-slate-500' }}">
                    <i data-lucide="layers" class="w-5 h-5"></i>
                    <span>Kelola</span>
                </a>
                <a href="{{ route('lms.builder') }}"
                   class="flex flex-col items-center justify-center gap-0.5 text-[10px] font-semibold {{ request()->routeIs('lms.builder') ? 'text-red-600' : 'text-slate-500' }}">
                    <i data-lucide="layout-template" class="w-5 h-5"></i>
                    <span>Canvas</span>
                </a>
            @else
                <button type="button" onclick="openMobileDrawer()"
                        class="flex flex-col items-center justify-center gap-0.5 text-[10px] font-semibold text-slate-500">
                    <i data-lucide="menu" class="w-5 h-5"></i>
                    <span>Menu</span>
                </button>
            @endif

            <!-- Floating Center Button (Pelatihan / Katalog) -->
            <div class="flex flex-col items-center justify-center relative -top-4">
                <a href="{{ route('lms.index') }}"
                   class="w-13 h-13 w-[52px] h-[52px] rounded-full flex items-center justify-center shadow-lg border-4 border-white transition-transform active:scale-95 {{ request()->routeIs('lms.index', 'lms.course', 'lms.material') ? 'bg-red-600 text-white shadow-red-600/30' : 'bg-slate-900 text-white shadow-slate-900/25' }}">
                    <i data-lucide="graduation-cap" class="w-6 h-6"></i>
                </a>
                <span class="text-[10px] font-bold mt-0.5 {{ request()->routeIs('lms.index', 'lms.course', 'lms.material') ? 'text-red-600' : 'text-slate-600' }}">Pelatihan</span>
            </div>

            @if($isAdmin)
                <a href="{{ route('lms.profile') }}"
                   class="flex flex-col items-center justify-center gap-0.5 text-[10px] font-semibold {{ request()->routeIs('lms.profile*') ? 'text-red-600' : 'text-slate-500' }}">
                    <i data-lucide="user" class="w-5 h-5"></i>
                    <span>Profil</span>
                </a>
                <form action="{{ route('logout') }}" method="POST" class="flex justify-center">
                    @csrf
                    <button type="submit" class="flex flex-col items-center justify-center gap-0.5 text-[10px] font-semibold text-slate-500 hover:text-red-600">
                        <i data-lucide="log-out" class="w-5 h-5"></i>
                        <span>Keluar</span>
                    </button>
                </form>
            @else
                <a href="{{ route('lms.profile') }}"
                   class="flex flex-col items-center justify-center gap-0.5 text-[10px] font-semibold {{ request()->routeIs('lms.profile*') ? 'text-red-600' : 'text-slate-500' }}">
                    <i data-lucide="user" class="w-5 h-5"></i>
                    <span>Profil</span>
                </a>
            @endif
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
    </script>
    @stack('scripts')
</body>
</html>
