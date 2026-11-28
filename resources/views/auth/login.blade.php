@extends('layouts.app')

@section('title', 'Login Staf Pelayanan - FAI UNWAHAS')

@section('content')
<div class="py-16 bg-slate-50 min-h-[calc(100vh-140px)] flex items-center justify-center">
    <div class="max-w-md w-full mx-4">
        
        <!-- Header Card -->
        <div class="text-center mb-8">
            <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-emerald-700 to-teal-800 text-white flex items-center justify-center mx-auto mb-4 shadow-lg shadow-emerald-800/20">
                <i data-lucide="shield-check" class="w-8 h-8"></i>
            </div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Login Staf FAI UNWAHAS</h1>
            <p class="text-xs text-slate-500 mt-1">Masuk untuk mengelola permohonan layanan akademik mahasiswa.</p>
        </div>

        <!-- Login Card -->
        <div class="bg-white rounded-3xl p-8 border border-slate-200/90 shadow-sm space-y-6">
            
            @if(session('status'))
                <div class="p-3.5 rounded-xl bg-blue-50 border border-blue-200 text-xs text-blue-800 flex items-center gap-2">
                    <i data-lucide="info" class="w-4 h-4 text-blue-600 shrink-0"></i>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            <form method="post" action="{{ route('login.post') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Email Staf / Akun
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="mail" class="w-4 h-4"></i>
                        </div>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus placeholder="admin@fai.unwahas.ac.id"
                            class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 outline-none text-sm text-slate-900 font-medium">
                    </div>
                    @error('email')
                        <p class="mt-1 text-xs text-rose-600 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Kata Sandi
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="lock" class="w-4 h-4"></i>
                        </div>
                        <input type="password" id="password" name="password" required placeholder="••••••••"
                            class="w-full pl-10 pr-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 outline-none text-sm text-slate-900 font-medium">
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs pt-1">
                    <label class="flex items-center gap-2 cursor-pointer text-slate-600">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                        <span>Ingat saya</span>
                    </label>
                </div>

                <div class="pt-2">
                    <button type="submit"
                        class="w-full py-3.5 px-6 rounded-2xl bg-gradient-to-r from-emerald-700 to-teal-800 hover:from-emerald-800 hover:to-teal-900 text-white font-bold text-sm shadow-md shadow-emerald-800/20 transition flex items-center justify-center gap-2 cursor-pointer">
                        <i data-lucide="log-in" class="w-4 h-4"></i>
                        <span>Masuk ke Panel Staf</span>
                    </button>
                </div>
            </form>

            <!-- Demo Credentials Helper -->
            <div class="p-3.5 rounded-2xl bg-emerald-50/80 border border-emerald-100 text-[11px] text-emerald-950 space-y-1">
                <span class="font-bold flex items-center gap-1 text-emerald-900">
                    <i data-lucide="key" class="w-3.5 h-3.5"></i>
                    Akun Staf Default untuk Pengujian:
                </span>
                <p>Email: <code class="font-mono bg-white px-1.5 py-0.5 rounded border border-emerald-200">admin@fai.unwahas.ac.id</code></p>
                <p>Password: <code class="font-mono bg-white px-1.5 py-0.5 rounded border border-emerald-200">admin123</code></p>
            </div>

        </div>

        <div class="mt-6 text-center">
            <a href="{{ route('services.index') }}" class="text-xs text-slate-500 hover:text-emerald-800 transition font-medium">
                &larr; Kembali ke Katalog Layanan Publik
            </a>
        </div>

    </div>
</div>
@endsection
