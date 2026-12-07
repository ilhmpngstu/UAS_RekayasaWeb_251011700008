<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrator - GIOI GROUP</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FAF7F2] text-stone-800 min-h-screen flex items-center justify-center p-4 font-sans antialiased">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-flex items-center space-x-3">
                <div class="w-12 h-12 rounded-full bg-[#1C2D27] flex items-center justify-center text-amber-200 font-serif font-black text-2xl shadow-sm">
                    G
                </div>
                <div class="text-left">
                    <span class="text-2xl font-serif font-bold tracking-widest text-[#1C2D27] uppercase block">GIỎI GROUP</span>
                    <span class="text-[10px] font-semibold text-stone-500 tracking-[0.25em] uppercase">Administrator Portal</span>
                </div>
            </a>
        </div>

        <div class="bg-white rounded-2xl border border-stone-200 shadow-lg p-8">
            <div class="mb-6">
                <h1 class="text-2xl font-serif font-bold text-stone-900">Login Admin</h1>
                <p class="text-sm text-stone-500 mt-1">Masuk menggunakan akun administrator untuk mengelola konten website.</p>
            </div>

            @if(session('success'))
                <div class="mb-5 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-5 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-medium">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('login.submit') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">Email Administrator</label>
                    <input id="email"
                           name="email"
                           type="email"
                           value="{{ old('email') }}"
                           required
                           autofocus
                           placeholder="admin@gioigroup.com"
                           class="w-full px-4 py-3 rounded-xl border {{ $errors->has('email') ? 'border-rose-400 bg-rose-50/30' : 'border-stone-300' }} focus:outline-none focus:ring-2 focus:ring-[#1C2D27] text-sm">
                    @error('email')
                        <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs uppercase tracking-wider font-semibold text-stone-700 mb-2">Password</label>
                    <input id="password"
                           name="password"
                           type="password"
                           required
                           placeholder="••••••••"
                           class="w-full px-4 py-3 rounded-xl border {{ $errors->has('password') ? 'border-rose-400 bg-rose-50/30' : 'border-stone-300' }} focus:outline-none focus:ring-2 focus:ring-[#1C2D27] text-sm">
                    @error('password')
                        <p class="text-xs text-rose-600 mt-1.5 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                        style="background-color: #1C2D27; color: #fef3c7;"
                        class="w-full py-3.5 rounded-xl bg-[#1C2D27] hover:bg-stone-800 text-amber-100 font-semibold text-xs uppercase tracking-wider transition shadow-md cursor-pointer">
                    Masuk ke Dashboard &rarr;
                </button>
            </form>

            <div class="mt-6 pt-5 border-t border-stone-100 text-xs text-stone-500 space-y-1">
                <p class="font-semibold text-stone-700">Akun Demo Seeder:</p>
                <p>Email: <code class="bg-stone-100 px-1.5 py-0.5 rounded text-stone-800">admin@gioigroup.com</code></p>
                <p>Password: <code class="bg-stone-100 px-1.5 py-0.5 rounded text-stone-800">password123</code></p>
            </div>
        </div>

        <div class="text-center mt-6">
            <a href="{{ route('home') }}" class="text-xs font-medium text-stone-600 hover:text-[#1C2D27] transition">
                &larr; Kembali ke Website Utama
            </a>
        </div>
    </div>
</body>
</html>
