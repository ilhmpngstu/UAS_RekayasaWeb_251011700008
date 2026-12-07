<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Admin GIOI GROUP</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FAF7F2] text-stone-800 min-h-screen font-sans antialiased">
    <div class="min-h-screen flex flex-col lg:flex-row">
        <!-- Sidebar Navigation -->
        <aside id="admin-sidebar" class="hidden lg:flex lg:flex-col lg:w-68 bg-[#141F1B] text-stone-200 shrink-0 border-r border-stone-800">
            <div class="h-20 px-6 flex items-center space-x-3 border-b border-stone-800">
                <div class="w-10 h-10 rounded-full bg-amber-700 flex items-center justify-center text-amber-100 font-serif font-black text-xl">
                    G
                </div>
                <div>
                    <span class="text-lg font-serif font-bold tracking-widest text-white uppercase block">GIỎI ADMIN</span>
                    <span class="text-[10px] text-amber-300/80 tracking-[0.2em] uppercase block">Backend CMS</span>
                </div>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-1.5 text-sm">
                <p class="px-3 text-[10px] font-semibold uppercase tracking-[0.2em] text-stone-500 mb-2">Menu Utama</p>

                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-amber-700 text-white font-semibold shadow-sm' : 'text-stone-300 hover:bg-white/10 hover:text-white' }}">
                    <span>📊</span>
                    <span>Dashboard</span>
                </a>

                <p class="px-3 pt-4 text-[10px] font-semibold uppercase tracking-[0.2em] text-stone-500 mb-2">Kelola Data (CRUD)</p>

                <a href="{{ route('admin.company-profiles.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.company-profiles.*') ? 'bg-amber-700 text-white font-semibold shadow-sm' : 'text-stone-300 hover:bg-white/10 hover:text-white' }}">
                    <span>🏛️</span>
                    <span>Profil Perusahaan</span>
                </a>

                <a href="{{ route('admin.outlets.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.outlets.*') ? 'bg-amber-700 text-white font-semibold shadow-sm' : 'text-stone-300 hover:bg-white/10 hover:text-white' }}">
                    <span>📍</span>
                    <span>Outlet / Cabang</span>
                </a>

                <a href="{{ route('admin.services.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.services.*') ? 'bg-amber-700 text-white font-semibold shadow-sm' : 'text-stone-300 hover:bg-white/10 hover:text-white' }}">
                    <span>🍽️</span>
                    <span>Produk & Layanan</span>
                </a>

                <a href="{{ route('admin.articles.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.articles.*') ? 'bg-amber-700 text-white font-semibold shadow-sm' : 'text-stone-300 hover:bg-white/10 hover:text-white' }}">
                    <span>📰</span>
                    <span>Artikel & Berita</span>
                </a>

                <a href="{{ route('admin.galleries.index') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.galleries.*') ? 'bg-amber-700 text-white font-semibold shadow-sm' : 'text-stone-300 hover:bg-white/10 hover:text-white' }}">
                    <span>🖼️</span>
                    <span>Galeri Foto</span>
                </a>

                <p class="px-3 pt-4 text-[10px] font-semibold uppercase tracking-[0.2em] text-stone-500 mb-2">Laporan</p>

                <a href="{{ route('admin.reports.outlets') }}"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('admin.reports.*') ? 'bg-amber-700 text-white font-semibold shadow-sm' : 'text-stone-300 hover:bg-white/10 hover:text-white' }}">
                    <span>📄</span>
                    <span>Report PDF Outlet</span>
                </a>
            </nav>

            <div class="p-4 border-t border-stone-800 space-y-2">
                <a href="{{ route('home') }}"
                   target="_blank"
                   class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/15 text-xs font-medium text-amber-100 transition">
                    <span>🌐</span> Lihat Website Publik
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-rose-900/60 hover:bg-rose-800 text-xs font-medium text-rose-100 transition cursor-pointer">
                        <span>🚪</span> Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Area -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Top Bar -->
            <header class="h-20 bg-white border-b border-stone-200 px-4 sm:px-8 flex items-center justify-between sticky top-0 z-30">
                <div class="flex items-center gap-3">
                    <button id="admin-menu-toggle" type="button" class="lg:hidden p-2 rounded-lg border border-stone-200 text-stone-700 hover:bg-stone-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <div>
                        <h1 class="text-lg sm:text-xl font-serif font-bold text-stone-900">@yield('page-title', 'Dashboard Admin')</h1>
                        <p class="text-xs text-stone-500 hidden sm:block">@yield('page-subtitle', 'Panel Pengelolaan Konten Company Profile GIOI Group')</p>
                    </div>
                </div>

                <div class="flex items-center gap-4">
                    <div class="text-right hidden sm:block">
                        <p class="text-xs font-bold text-stone-900">{{ session('admin_user.name', 'Administrator') }}</p>
                        <p class="text-[11px] text-stone-500">{{ session('admin_user.email', 'admin@gioigroup.com') }}</p>
                    </div>
                    <div class="w-9 h-9 rounded-full bg-[#1C2D27] text-amber-200 flex items-center justify-center font-serif font-bold text-sm">
                        {{ strtoupper(substr(session('admin_user.name', 'A'), 0, 1)) }}
                    </div>
                </div>
            </header>

            <!-- Page Body -->
            <main class="flex-1 p-4 sm:p-8 space-y-6">
                @if(session('success'))
                    <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium flex items-center justify-between">
                        <span>✓ {{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-medium">
                        {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                        <p class="font-semibold mb-1">Terdapat kesalahan pada input form:</p>
                        <ul class="list-disc list-inside text-xs space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        const toggleBtn = document.getElementById('admin-menu-toggle');
        const sidebar = document.getElementById('admin-sidebar');
        if (toggleBtn && sidebar) {
            toggleBtn.addEventListener('click', () => {
                sidebar.classList.toggle('hidden');
                sidebar.classList.toggle('fixed');
                sidebar.classList.toggle('inset-y-0');
                sidebar.classList.toggle('left-0');
                sidebar.classList.toggle('z-50');
                sidebar.classList.toggle('w-68');
                sidebar.classList.toggle('flex');
                sidebar.classList.toggle('flex-col');
            });
        }
    </script>
</body>
</html>
