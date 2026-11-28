@extends('layouts.app')

@section('title', 'Permohonan Berhasil Diajukan - FAI UNWAHAS')

@section('content')
<div class="py-16 bg-slate-50">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        
        <div class="w-20 h-20 rounded-3xl bg-emerald-100 text-emerald-700 flex items-center justify-center mx-auto mb-6 shadow-lg shadow-emerald-600/10 border border-emerald-200">
            <i data-lucide="check-check" class="w-10 h-10"></i>
        </div>

        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-xs font-bold mb-3">
            <i data-lucide="sparkles" class="w-3.5 h-3.5"></i> Berhasil Diajukan
        </span>

        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Permohonan Layanan Diterima!</h1>
        <p class="mt-2 text-slate-600 text-sm max-w-md mx-auto leading-relaxed">
            Permohonan layanan akademik Anda telah tersimpan di sistem FAI UNWAHAS dan siap diverifikasi oleh staf fakultas.
        </p>

        <!-- Ticket Card -->
        <div class="mt-8 bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm text-left">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div>
                    <span class="text-xs uppercase font-bold tracking-wider text-slate-400">Nomor Tiket Permohonan</span>
                    <div class="text-2xl font-black text-emerald-800 font-mono mt-0.5 tracking-wide">
                        {{ $request->ticket_number }}
                    </div>
                </div>
                <button type="button" onclick="navigator.clipboard.writeText('{{ $request->ticket_number }}'); alert('Nomor tiket berhasil disalin!');"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-emerald-50 hover:text-emerald-800 text-slate-600 text-xs font-bold transition border border-slate-200 cursor-pointer">
                    <i data-lucide="copy" class="w-3.5 h-3.5"></i>
                    <span>Salin Tiket</span>
                </button>
            </div>

            <div class="mt-4 space-y-2.5 text-xs sm:text-sm text-slate-600">
                <div class="flex justify-between py-1 border-b border-slate-50">
                    <span class="text-slate-400 font-medium">Jenis Layanan:</span>
                    <span class="font-bold text-slate-800">{{ $request->service_name }}</span>
                </div>
                <div class="flex justify-between py-1 border-b border-slate-50">
                    <span class="text-slate-400 font-medium">Pemohon:</span>
                    <span class="font-semibold text-slate-800">{{ $request->nama }} ({{ $request->nim }})</span>
                </div>
                <div class="flex justify-between py-1 border-b border-slate-50">
                    <span class="text-slate-400 font-medium">Jenjang & Prodi:</span>
                    <span class="font-semibold text-slate-800">{{ $request->jenjang }} &bull; {{ $request->prodi }}</span>
                </div>
                <div class="flex justify-between py-1">
                    <span class="text-slate-400 font-medium">Status Awal:</span>
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                        Menunggu Verifikasi Staf
                    </span>
                </div>
            </div>
        </div>

        <div class="mt-8 flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="{{ route('services.tracking', ['keyword' => $request->ticket_number]) }}"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-2xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-sm shadow-md transition">
                <i data-lucide="search" class="w-4 h-4"></i>
                <span>Pantau Status Tiket Ini</span>
            </a>
            <a href="{{ route('services.index') }}"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-2xl bg-white hover:bg-slate-50 text-slate-700 font-semibold text-sm border border-slate-300 transition">
                <i data-lucide="home" class="w-4 h-4 text-slate-400"></i>
                <span>Kembali ke Beranda</span>
            </a>
        </div>

    </div>
</div>
@endsection
