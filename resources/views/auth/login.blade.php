<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk • MIT-LMS • PT. Teknologi Multi Sistem</title>

    <!-- Google Fonts: Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #f8fafc;
        }
        .mas-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 1.25rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>
<body class="min-h-screen bg-slate-50 flex items-center justify-center p-4 antialiased text-slate-800">

    <div class="w-full max-w-md">
        <!-- Logo & Header (Hitam - Putih - Merah TMS Style) -->
        <div class="text-center mb-6">
            <div class="w-16 h-16 mx-auto rounded-2xl bg-gradient-to-br from-red-500 to-red-700 flex items-center justify-center text-white font-black text-xl shadow-lg shadow-red-500/25 mb-3">
                MIT
            </div>
            <h1 class="text-2xl font-black tracking-tight text-slate-900">MIT-LMS</h1>
            <p class="text-xs text-slate-500 mt-1">Platform Bimbingan Teknologi &amp; Bootcamp</p>
            <p class="text-[11px] font-bold text-red-600 uppercase tracking-wider mt-0.5">PT. Teknologi Multi Sistem</p>
        </div>

        <!-- Card Form Login -->
        <div class="mas-card p-6 sm:p-8 space-y-5">
            @if(session('success'))
                <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-semibold flex items-center gap-2">
                    <i data-lucide="check-circle" class="w-4 h-4 text-emerald-500 shrink-0"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="p-3 rounded-xl bg-red-50 border border-red-200 text-red-600 text-xs font-semibold">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="login_id" class="block text-xs font-bold text-slate-700 mb-1.5">Username atau Email</label>
                    <div class="relative">
                        <i data-lucide="user" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        <input type="text" id="login_id" name="login_id" value="{{ old('login_id') }}" required autofocus
                               class="w-full pl-10 pr-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 font-semibold focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-500 transition-all"
                               placeholder="Contoh: peserta atau admin@mit.id">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-slate-700 mb-1.5">Password</label>
                    <div class="relative">
                        <i data-lucide="lock" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        <input type="password" id="password" name="password" required
                               class="w-full pl-10 pr-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 font-semibold focus:outline-none focus:ring-2 focus:ring-red-500/20 focus:border-red-500 transition-all"
                               placeholder="Masukkan password">
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs">
                    <label class="inline-flex items-center gap-2 text-slate-600 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-red-600 focus:ring-red-500">
                        <span>Ingat saya</span>
                    </label>
                    <a href="{{ route('register') }}" class="font-bold text-red-600 hover:text-red-700">Daftar Peserta Baru</a>
                </div>

                <button type="submit"
                        class="w-full py-2.5 px-4 rounded-xl bg-slate-900 hover:bg-red-600 text-white text-xs font-bold transition-all shadow-sm flex items-center justify-center gap-2">
                    <i data-lucide="log-in" class="w-4 h-4"></i>
                    <span>Masuk ke MIT-LMS</span>
                </button>
            </form>

            <!-- Info Akun Demo -->
            <div class="pt-4 border-t border-slate-100 text-[11px] text-slate-500 space-y-1.5">
                <div class="font-bold text-slate-700">Akun Demo (Password: <code class="px-1.5 py-0.5 rounded bg-slate-100 text-red-600">password</code>)</div>
                <div class="flex items-center justify-between bg-slate-50 px-3 py-2 rounded-lg border border-slate-200/70">
                    <span>Peserta: <strong>peserta</strong> / <code class="text-slate-700">peserta@mit.id</code></span>
                </div>
                <div class="flex items-center justify-between bg-slate-50 px-3 py-2 rounded-lg border border-slate-200/70">
                    <span>Pembimbing: <strong>pembimbing</strong> / <code class="text-slate-700">pembimbing@mit.id</code></span>
                </div>
                <div class="flex items-center justify-between bg-slate-50 px-3 py-2 rounded-lg border border-slate-200/70">
                    <span>Admin: <strong>admin</strong> / <code class="text-slate-700">admin@mit.id</code></span>
                </div>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
