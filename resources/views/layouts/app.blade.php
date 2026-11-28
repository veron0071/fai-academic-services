<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Layanan Mahasiswa FAI - Universitas Wahid Hasyim')</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
                    },
                    colors: {
                        fai: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534',
                            900: '#14532d',
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    @stack('styles')
</head>
<body class="flex flex-col min-h-screen text-slate-800 antialiased font-sans selection:bg-emerald-600 selection:text-white">

    <!-- Top Campus Bar -->
    <div class="bg-gradient-to-r from-emerald-800 via-emerald-900 to-teal-900 text-white text-xs font-medium py-2 px-4 text-center">
        <span class="inline-flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
            Portal Resmi Pelayanan Akademik Fakultas Agama Islam &bull; Universitas Wahid Hasyim
        </span>
    </div>

    <!-- Navigation Header -->
    <header class="sticky top-0 z-50 bg-white/95 border-b border-slate-200/90 backdrop-blur-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Brand -->
                <a href="{{ route('services.index') }}" class="flex items-center gap-3.5 group">
                    <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-emerald-700 to-teal-800 flex items-center justify-center text-white shadow-md shadow-emerald-800/20 group-hover:scale-105 transition-transform duration-300">
                        <i data-lucide="graduation-cap" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-lg text-slate-900 group-hover:text-emerald-700 transition">FAI UNWAHAS</span>
                            <span class="px-2 py-0.5 text-[11px] font-bold bg-emerald-50 text-emerald-800 border border-emerald-200 rounded-full">Layanan Akademik</span>
                        </div>
                        <p class="text-xs text-slate-500 font-medium">S1 Sarjana &bull; S2 Magister &bull; S3 Doktoral</p>
                    </div>
                </a>

                <!-- Desktop Nav -->
                <nav class="hidden md:flex items-center gap-2">
                    <a href="{{ route('services.index') }}" class="px-3.5 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('services.index') ? 'text-emerald-800 bg-emerald-50' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                        Katalog Layanan
                    </a>
                    <a href="{{ route('services.tracking') }}" class="px-3.5 py-2 rounded-xl text-sm font-semibold transition {{ request()->routeIs('services.tracking') ? 'text-emerald-800 bg-emerald-50' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100' }}">
                        Lacak Status Permohonan
                    </a>
                    <div class="h-5 w-px bg-slate-200 mx-2"></div>
                    @auth
                        <a href="{{ route('admin.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-sm font-semibold text-emerald-800 bg-emerald-50 border border-emerald-200 transition">
                            <i data-lucide="shield-check" class="w-4 h-4 text-emerald-700"></i>
                            <span>Panel Admin</span>
                        </a>
                        <form method="post" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="px-3 py-2 rounded-xl text-xs font-bold text-rose-600 hover:bg-rose-50 transition cursor-pointer">
                                Keluar
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-sm font-semibold text-slate-700 hover:text-emerald-800 bg-slate-100 hover:bg-emerald-50 border border-slate-200 transition">
                            <i data-lucide="shield-check" class="w-4 h-4 text-emerald-700"></i>
                            <span>Login Staf</span>
                        </a>
                    @endauth
                </nav>

                <!-- Mobile Menu Button -->
                <div class="flex md:hidden">
                    <button type="button" id="mobile-btn" class="p-2 rounded-xl text-slate-600 hover:bg-slate-100">
                        <i data-lucide="menu" class="w-6 h-6"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Nav Menu -->
        <div id="mobile-menu" class="hidden md:hidden border-t border-slate-200 bg-white px-4 py-3 space-y-1">
            <a href="{{ route('services.index') }}" class="block px-3 py-2 rounded-lg text-base font-semibold {{ request()->routeIs('services.index') ? 'text-emerald-800 bg-emerald-50' : 'text-slate-700' }}">
                Katalog Layanan
            </a>
            <a href="{{ route('services.tracking') }}" class="block px-3 py-2 rounded-lg text-base font-semibold {{ request()->routeIs('services.tracking') ? 'text-emerald-800 bg-emerald-50' : 'text-slate-700' }}">
                Lacak Status Permohonan
            </a>
            <a href="{{ route('admin.index') }}" class="block px-3 py-2 rounded-lg text-base font-semibold text-emerald-800 bg-emerald-50/60">
                Panel Staf FAI
            </a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <div class="md:col-span-2 space-y-3">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-xl bg-emerald-800 text-white flex items-center justify-center font-bold">
                            <i data-lucide="graduation-cap" class="w-5 h-5"></i>
                        </div>
                        <span class="font-bold text-lg text-slate-900">Fakultas Agama Islam UNWAHAS</span>
                    </div>
                    <p class="text-sm text-slate-500 leading-relaxed max-w-md">
                        Sistem Layanan Mandiri Akademik bagi mahasiswa Sarjana (S1), Magister (S2), dan Doktoral (S3) Fakultas Agama Islam Universitas Wahid Hasyim Semarang.
                    </p>
                    <p class="text-xs text-slate-400">
                        Jl. Menoreh Tengah X No. 22 Sampangan, Gajahmungkur, Semarang, Jawa Tengah.
                    </p>
                </div>

                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-900 mb-4">Program Studi FAI</h4>
                    <ul class="space-y-2 text-xs text-slate-600">
                        <li>&bull; S1 Pendidikan Agama Islam (PAI)</li>
                        <li>&bull; S1 Pendidikan Guru MI (PGMI)</li>
                        <li>&bull; S1 Hukum Ekonomi Syariah (HES)</li>
                        <li>&bull; S2 Magister PAI & HES</li>
                        <li>&bull; S3 Doktoral PAI</li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-900 mb-4">Integrasi Kampus</h4>
                    <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-100 text-xs text-emerald-900 space-y-1.5">
                        <div class="font-bold flex items-center gap-1.5">
                            <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600"></i>
                            SIKADU UNWAHAS
                        </div>
                        <p class="text-slate-600">Verifikasi status mahasiswa dan NIM otomatis terhubung dengan database akademik pusat.</p>
                    </div>
                </div>
            </div>

            <div class="pt-8 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
                <p>&copy; {{ date('Y') }} FAI Universitas Wahid Hasyim Semarang. All rights reserved.</p>
                <p>Digital Academic Service System</p>
            </div>
        </div>
    </footer>

    <script>
        lucide.createIcons();
        const mBtn = document.getElementById('mobile-btn');
        const mMenu = document.getElementById('mobile-menu');
        if(mBtn && mMenu) {
            mBtn.addEventListener('click', () => mMenu.classList.toggle('hidden'));
        }
    </script>
    @stack('scripts')
</body>
</html>
