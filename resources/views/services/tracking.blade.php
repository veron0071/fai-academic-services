@extends('layouts.app')

@section('title', 'Lacak Status Permohonan - FAI UNWAHAS')

@section('content')
<div class="py-12 bg-slate-50">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-xl mx-auto mb-8">
            <span class="text-xs font-bold uppercase tracking-wider text-emerald-800">Pelacakan Real-Time</span>
            <h1 class="text-3xl font-extrabold text-slate-900 mt-1">Lacak Status Layanan Akademik</h1>
            <p class="mt-2 text-slate-600 text-sm">
                Ketikkan Nomor Tiket (misal: FAI-2026-...) atau NIM Anda untuk melihat perkembangan permohonan surat / berkas.
            </p>
        </div>

        <!-- Search Box -->
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm mb-8">
            <form method="get" class="flex flex-col sm:flex-row gap-3">
                <div class="relative flex-grow">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i data-lucide="search" class="w-5 h-5"></i>
                    </div>
                    <input type="text" name="keyword" value="{{ request('keyword') }}" placeholder="Nomor Tiket (FAI-...) atau NIM Mahasiswa..." required
                        class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 outline-none text-sm text-slate-900 font-medium">
                </div>
                <button type="submit"
                    class="px-6 py-3 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-sm shadow-md transition flex items-center justify-center gap-2 cursor-pointer">
                    <span>Lacak Status</span>
                </button>
            </form>
        </div>

        @if($found)
            <!-- Result Card -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm mb-8 space-y-6">
                
                <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-6 border-b border-slate-100 gap-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Nomor Tiket</span>
                            <span class="font-mono text-emerald-800 font-bold text-sm">{{ $found->ticket_number }}</span>
                        </div>
                        <h2 class="text-xl font-bold text-slate-900 mt-1">{{ $found->service_name }}</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Pemohon: <strong>{{ $found->nama }}</strong> &bull; NIM: {{ $found->nim }}</p>
                    </div>

                    <div>
                        @php
                            $statusStyles = [
                                'pending' => 'bg-amber-50 text-amber-700 border-amber-200',
                                'diproses' => 'bg-blue-50 text-blue-700 border-blue-200',
                                'selesai' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'ditolak' => 'bg-rose-50 text-rose-700 border-rose-200',
                            ];
                            $style = $statusStyles[$found->status] ?? 'bg-slate-100 text-slate-700 border-slate-200';
                        @endphp
                        <span class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-xs font-bold border {{ $style }}">
                            <span class="w-2 h-2 rounded-full bg-current"></span>
                            Status: {{ ucfirst($found->status) }}
                        </span>
                    </div>
                </div>

                <!-- Timeline Progres -->
                <div>
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-4">Tahapan Permohonan</h4>
                    @php
                        $stepMap = ['pending' => 1, 'diproses' => 2, 'selesai' => 3];
                        $curr = $stepMap[$found->status] ?? 1;
                    @endphp
                    <div class="grid grid-cols-3 gap-2 text-center text-xs">
                        <div class="space-y-2">
                            <div class="h-2 rounded-full {{ $curr >= 1 ? 'bg-emerald-500' : 'bg-slate-200' }}"></div>
                            <span class="font-semibold {{ $curr >= 1 ? 'text-emerald-800' : 'text-slate-400' }}">1. Diajukan</span>
                        </div>
                        <div class="space-y-2">
                            <div class="h-2 rounded-full {{ $curr >= 2 ? 'bg-emerald-500' : 'bg-slate-200' }}"></div>
                            <span class="font-semibold {{ $curr >= 2 ? 'text-emerald-800' : 'text-slate-400' }}">2. Diproses FAI</span>
                        </div>
                        <div class="space-y-2">
                            <div class="h-2 rounded-full {{ $curr >= 3 ? 'bg-emerald-500' : 'bg-slate-200' }}"></div>
                            <span class="font-semibold {{ $curr >= 3 ? 'text-emerald-800' : 'text-slate-400' }}">3. Surat Terbit</span>
                        </div>
                    </div>
                </div>

                <!-- Info Rincian -->
                <div class="pt-4 border-t border-slate-100 space-y-4">
                    @if($found->nomor_surat)
                        <div class="p-4 rounded-2xl bg-emerald-50/80 border border-emerald-200 text-xs text-emerald-950">
                            <span class="font-bold text-emerald-900 block text-xs uppercase tracking-wider mb-1">Nomor Surat / SK Resmi:</span>
                            <span class="text-sm font-bold font-mono">{{ $found->nomor_surat }}</span>
                        </div>
                    @endif

                    @if($found->link_surat)
                        <div class="p-5 rounded-2xl bg-gradient-to-r from-emerald-600 to-teal-700 text-white shadow-md flex flex-col sm:flex-row items-center justify-between gap-4">
                            <div>
                                <span class="text-xs uppercase font-bold text-emerald-200 block">Dokumen Resmi Selesai</span>
                                <h3 class="text-base font-bold">Surat / SK Siap Diunduh</h3>
                                <p class="text-xs text-emerald-100 mt-0.5">Silakan unduh dokumen resmi bertandatangan Anda.</p>
                            </div>
                            <a href="{{ $found->link_surat }}" target="_blank"
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-white text-emerald-800 hover:bg-emerald-50 font-bold text-xs shadow-md transition">
                                <i data-lucide="download" class="w-4 h-4 text-emerald-700"></i>
                                <span>Unduh Surat Resmi (PDF)</span>
                            </a>
                        </div>
                    @endif

                    @if($found->catatan_admin)
                        <div class="p-4 rounded-2xl bg-blue-50/80 border border-blue-200 text-xs text-blue-950">
                            <span class="font-bold text-blue-900 block text-xs uppercase tracking-wider mb-1">Catatan / Instruksi dari Bagian Akademik FAI:</span>
                            <p class="leading-relaxed whitespace-pre-line">{{ $found->catatan_admin }}</p>
                        </div>
                    @endif

                    @if(!empty($found->form_data))
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200/90 text-xs">
                            <span class="font-bold text-slate-800 block text-xs uppercase tracking-wider mb-3 flex items-center gap-1.5">
                                <i data-lucide="file-check-2" class="w-4 h-4 text-emerald-700"></i>
                                <span>Rincian Data & Berkas yang Diajukan</span>
                            </span>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                @foreach($found->form_data as $key => $val)
                                    @if($val && !empty(trim((string)$val)))
                                        <div class="p-2.5 rounded-xl bg-white border border-slate-200/80">
                                            <span class="text-slate-400 uppercase font-semibold text-[10px] block mb-0.5">
                                                {{ ucwords(str_replace(['link_', '_'], ['', ' '], $key)) }}
                                            </span>
                                            @if(filter_var($val, FILTER_VALIDATE_URL) || str_starts_with((string)$val, '/storage/'))
                                                <a href="{{ $val }}" target="_blank" class="inline-flex items-center gap-1.5 text-emerald-700 font-bold hover:underline">
                                                    <i data-lucide="file-down" class="w-3.5 h-3.5 text-emerald-600"></i>
                                                    <span>Unduh / Buka Berkas</span>
                                                </a>
                                            @else
                                                <span class="text-slate-800 font-medium">{{ $val }}</span>
                                            @endif
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="text-xs text-slate-500 space-y-1 pt-2">
                        <p>Diajukan pada: {{ $found->created_at ? $found->created_at->format('d M Y, H:i') : '-' }} WIB</p>
                        <p>Pembaruan terakhir: {{ $found->updated_at ? $found->updated_at->format('d M Y, H:i') : '-' }} WIB</p>
                    </div>
                </div>

            </div>
        @elseif(request()->filled('keyword'))
            <div class="bg-white rounded-3xl p-10 border border-slate-200/90 shadow-sm text-center">
                <i data-lucide="search-x" class="w-10 h-10 mx-auto text-slate-300 mb-3"></i>
                <h3 class="font-bold text-slate-800">Data Permohonan Tidak Ditemukan</h3>
                <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">
                    Tidak ditemukan pengajuan dengan kata kunci "{{ request('keyword') }}". Pastikan nomor tiket atau NIM sudah benar.
                </p>
            </div>
        @endif

    </div>
</div>
@endsection
