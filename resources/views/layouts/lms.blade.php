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
            box-shadow: 0 8px 16px -4px rgba(15, 23, 42, 0.08), 0 2px 6px -2px rgba(15, 23, 42, 0.04);
        }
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
<body class="min-h-screen flex flex-col lg:flex-row">

    <!-- Sidebar Desktop -->
    <aside class="hidden lg:flex lg:flex-col lg:w-64 lg:fixed lg:inset-y-0 bg-tms-black text-white border-r border-slate-800 z-30">
        <div class="flex items-center gap-3 px-6 h-16 border-b border-slate-800/80">
            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-tms-red to-tms-redDarker flex items-center justify-center shadow-lg shadow-red-600/30 font-extrabold text-white text-sm">
                MIT
            </div>
            <div>
                <div class="font-bold text-base tracking-tight leading-none">MIT-LMS</div>
                <div class="text-[11px] text-slate-400 mt-0.5">Bimbingan Teknologi</div>
            </div>
        </div>

        @php
            $currentRole = session('lms_role', 'peserta');
            $isInstructor = $currentRole === 'instruktur';
        @endphp

        <nav class="flex-1 px-4 py-5 space-y-1.5">
            <div class="px-3 mb-2 text-[10px] font-bold uppercase tracking-wider text-slate-500">Menu Utama</div>
            <a href="{{ route('lms.index') }}"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('lms.index', 'lms.course', 'lms.material') ? 'bg-tms-red text-white shadow-md shadow-red-600/20' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                <i data-lucide="graduation-cap" class="w-4 h-4"></i>
                <span>Katalog Pelatihan</span>
            </a>

            @if($isInstructor)
                <a href="{{ route('lms.manage') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('lms.manage') ? 'bg-tms-red text-white shadow-md shadow-red-600/20' : 'text-slate-300 hover:bg-slate-800/70 hover:text-white' }}">
                    <i data-lucide="layers" class="w-4 h-4"></i>
                    <span>Kelola Kurikulum</span>
                </a>
            @endif
        </nav>

        <div class="p-4 border-t border-slate-800/80">
            <div class="rounded-xl bg-slate-900/90 border border-slate-800 p-3.5">
                <div class="text-xs font-semibold text-white">PT. Teknologi Multi Sistem</div>
                <div class="text-[11px] text-slate-400 mt-0.5">Platform Pelatihan &amp; Bootcamp MIT</div>
            </div>
        </div>
    </aside>

    <!-- Main Content Wrapper -->
    <div class="flex-1 lg:pl-64 flex flex-col min-h-screen pb-20 lg:pb-0">
        <!-- Topbar -->
        <header class="sticky top-0 z-20 bg-white/90 backdrop-blur-md border-b border-slate-200/80 h-16 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <div class="lg:hidden w-8 h-8 rounded-lg bg-gradient-to-br from-tms-red to-tms-redDarker flex items-center justify-center font-extrabold text-white text-xs shrink-0">
                    MIT
                </div>
                <div class="min-w-0">
                    <h1 class="text-base sm:text-lg font-bold text-slate-900 truncate">@yield('page_title', 'Katalog Pelatihan MIT')</h1>
                    <p class="text-[11px] text-slate-500 hidden sm:block truncate">@yield('page_subtitle', 'Program Bimbingan Teknologi & Bootcamp • PT. Teknologi Multi Sistem')</p>
                </div>
            </div>

            <div class="flex items-center gap-2.5 shrink-0">
                @if($isInstructor)
                    <a href="{{ route('lms.manage') }}"
                       class="hidden sm:inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold border border-slate-200 text-slate-700 hover:bg-slate-50 transition">
                        <i data-lucide="plus-circle" class="w-3.5 h-3.5 text-tms-red"></i>
                        <span>Kelola Materi</span>
                    </a>
                @endif

                <form action="{{ route('lms.switch-role') }}" method="POST" class="flex items-center bg-slate-100 p-1 rounded-xl border border-slate-200">
                    @csrf
                    <button type="submit" name="role" value="peserta"
                            class="px-2.5 py-1 rounded-lg text-[11px] font-semibold transition {{ !$isInstructor ? 'bg-white text-slate-900 shadow-sm' : 'text-slate-500 hover:text-slate-800' }}">
                        Peserta
                    </button>
                    <button type="submit" name="role" value="instruktur"
                            class="px-2.5 py-1 rounded-lg text-[11px] font-semibold transition {{ $isInstructor ? 'bg-tms-red text-white shadow-sm' : 'text-slate-500 hover:text-slate-800' }}">
                        Instruktur
                    </button>
                </form>

                <div class="flex items-center gap-2 pl-2 sm:border-l border-slate-200">
                    <div class="w-8 h-8 rounded-full {{ $isInstructor ? 'bg-slate-900 text-white' : 'bg-tms-redLight text-tms-redDark' }} flex items-center justify-center font-bold text-xs">
                        {{ $isInstructor ? 'IN' : 'PS' }}
                    </div>
                    <div class="hidden md:block text-left">
                        <div class="text-xs font-semibold text-slate-800 leading-tight">{{ $isInstructor ? 'Instruktur MIT' : 'Peserta Pelatihan' }}</div>
                        <div class="text-[10px] text-slate-500">{{ $isInstructor ? 'Admin Kurikulum' : 'Batch Bootcamp MIT' }}</div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Flash Message -->
        @if(session('success'))
            <div class="px-4 sm:px-6 lg:px-8 pt-4">
                <div class="rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm font-medium flex items-center gap-2.5">
                    <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0"></i>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="px-4 sm:px-6 lg:px-8 pt-4">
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

    <!-- Mobile Bottom Nav -->
    <nav class="lg:hidden fixed bottom-0 inset-x-0 bg-white border-t border-slate-200 z-30 flex items-center justify-around h-16 px-2">
        <a href="{{ route('lms.index') }}"
           class="flex flex-col items-center justify-center gap-1 text-[11px] font-semibold {{ request()->routeIs('lms.index', 'lms.course', 'lms.material') ? 'text-tms-red' : 'text-slate-500' }}">
            <i data-lucide="graduation-cap" class="w-5 h-5"></i>
            <span>Pelatihan</span>
        </a>
        @if($isInstructor)
            <a href="{{ route('lms.manage') }}"
               class="flex flex-col items-center justify-center gap-1 text-[11px] font-semibold {{ request()->routeIs('lms.manage') ? 'text-tms-red' : 'text-slate-500' }}">
                <i data-lucide="layers" class="w-5 h-5"></i>
                <span>Kelola</span>
            </a>
        @endif
    </nav>

    <script>
        lucide.createIcons();
    </script>
    @stack('scripts')
</body>
</html>
