@extends('layouts.app')

@section('title', 'Panel Staf Pelayanan FAI - Universitas Wahid Hasyim')

@section('content')
<div class="py-10 bg-slate-50 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-100 text-emerald-900 text-xs font-bold mb-2">
                    <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                    Panel Staf Akademik FAI
                </div>
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Kelola Permohonan Layanan Mahasiswa</h1>
                <p class="text-sm text-slate-500 mt-1">Verifikasi berkas, tindak lanjuti pengajuan S1, S2, & S3, serta terbitkan nomor surat / SK resmi.</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('services.index') }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold border border-slate-200 shadow-sm transition">
                    <i data-lucide="external-link" class="w-4 h-4 text-slate-400"></i>
                    <span>Portal Mahasiswa</span>
                </a>
            </div>
        </div>

        @if(session('ok'))
            <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm flex items-center justify-between shadow-sm">
                <div class="flex items-center gap-3">
                    <i data-lucide="check-circle-2" class="w-5 h-5 text-emerald-600 shrink-0"></i>
                    <span class="font-bold">{{ session('ok') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-900">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
        @endif

        <!-- Stats Overview Cards -->
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 mb-8">
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
                <div class="flex items-center justify-between text-slate-400 mb-2">
                    <span class="text-xs font-bold uppercase tracking-wider">Total Masuk</span>
                    <i data-lucide="inbox" class="w-4 h-4"></i>
                </div>
                <div class="text-2xl font-black text-slate-900 font-mono">{{ $stats['total'] }}</div>
                <span class="text-[11px] text-slate-400 mt-1 block">Semua permohonan</span>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-amber-100 shadow-sm">
                <div class="flex items-center justify-between text-amber-500 mb-2">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Pending</span>
                    <i data-lucide="clock" class="w-4 h-4"></i>
                </div>
                <div class="text-2xl font-black text-amber-700 font-mono">{{ $stats['pending'] }}</div>
                <span class="text-[11px] text-amber-600 mt-1 block">Menunggu verifikasi</span>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-blue-100 shadow-sm">
                <div class="flex items-center justify-between text-blue-500 mb-2">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Diproses</span>
                    <i data-lucide="loader" class="w-4 h-4"></i>
                </div>
                <div class="text-2xl font-black text-blue-700 font-mono">{{ $stats['diproses'] }}</div>
                <span class="text-[11px] text-blue-600 mt-1 block">Dalam penanganan</span>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-emerald-100 shadow-sm">
                <div class="flex items-center justify-between text-emerald-500 mb-2">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Selesai</span>
                    <i data-lucide="check-circle" class="w-4 h-4"></i>
                </div>
                <div class="text-2xl font-black text-emerald-700 font-mono">{{ $stats['selesai'] }}</div>
                <span class="text-[11px] text-emerald-600 mt-1 block">Surat / SK terbit</span>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-rose-100 shadow-sm col-span-2 sm:col-span-1">
                <div class="flex items-center justify-between text-rose-500 mb-2">
                    <span class="text-xs font-bold uppercase tracking-wider text-slate-500">Ditolak / Revisi</span>
                    <i data-lucide="x-circle" class="w-4 h-4"></i>
                </div>
                <div class="text-2xl font-black text-rose-700 font-mono">{{ $stats['ditolak'] }}</div>
                <span class="text-[11px] text-rose-600 mt-1 block">Perlu perbaikan</span>
            </div>
        </div>

        <!-- Filter Card -->
        <div class="bg-white rounded-3xl p-6 border border-slate-200/80 shadow-sm mb-6">
            <form method="get" class="flex flex-col sm:flex-row items-center gap-3">
                <div class="relative flex-grow w-full">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i data-lucide="search" class="w-4 h-4"></i>
                    </div>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama pemohon, NIM, nomor tiket, atau layanan..."
                        class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 outline-none text-xs sm:text-sm text-slate-800 font-medium">
                </div>

                <div class="w-full sm:w-44">
                    <select name="jenjang" class="w-full px-3 py-2.5 rounded-xl border border-slate-300 outline-none text-xs sm:text-sm text-slate-800 bg-white">
                        <option value="">Semua Jenjang</option>
                        <option value="S1" @selected(request('jenjang')==='S1')>Sarjana (S1)</option>
                        <option value="S2" @selected(request('jenjang')==='S2')>Magister (S2)</option>
                        <option value="S3" @selected(request('jenjang')==='S3')>Doktoral (S3)</option>
                    </select>
                </div>

                <div class="w-full sm:w-44">
                    <select name="status" class="w-full px-3 py-2.5 rounded-xl border border-slate-300 outline-none text-xs sm:text-sm text-slate-800 bg-white">
                        <option value="">Semua Status</option>
                        <option value="pending" @selected(request('status')==='pending')>Pending</option>
                        <option value="diproses" @selected(request('status')==='diproses')>Diproses</option>
                        <option value="selesai" @selected(request('status')==='selesai')>Selesai</option>
                        <option value="ditolak" @selected(request('status')==='ditolak')>Ditolak</option>
                    </select>
                </div>

                <div class="flex items-center gap-2 w-full sm:w-auto">
                    <button type="submit" class="w-full sm:w-auto px-5 py-2.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs sm:text-sm transition flex items-center justify-center gap-1.5 cursor-pointer">
                        <i data-lucide="filter" class="w-4 h-4"></i>
                        <span>Filter</span>
                    </button>
                    @if(request('q') || request('status') || request('jenjang'))
                        <a href="{{ route('admin.index') }}" class="px-3.5 py-2.5 rounded-xl bg-slate-100 text-slate-600 text-xs font-bold hover:bg-slate-200 transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Table Card -->
        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50/80 text-[11px] uppercase font-bold text-slate-500 border-b border-slate-200 tracking-wider">
                        <tr>
                            <th class="py-4 px-6 w-32">Tiket & Tanggal</th>
                            <th class="py-4 px-6">Mahasiswa</th>
                            <th class="py-4 px-6">Layanan & Jenjang</th>
                            <th class="py-4 px-6 min-w-[260px]">Rincian & Berkas</th>
                            <th class="py-4 px-6 min-w-[170px]">Status</th>
                            <th class="py-4 px-6 min-w-[280px]">Nomor Surat & Tindak Lanjut</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($requests as $item)
                            <tr class="hover:bg-slate-50/60 transition-colors">
                                <td class="py-4 px-6 align-top">
                                    <span class="font-mono font-bold text-emerald-800 block">{{ $item->ticket_number }}</span>
                                    <span class="text-[10px] text-slate-400 mt-1 block">{{ $item->created_at ? $item->created_at->format('d M Y, H:i') : '-' }}</span>
                                </td>

                                <td class="py-4 px-6 align-top">
                                    <div class="font-bold text-slate-900 text-xs">{{ $item->nama }}</div>
                                    <div class="text-[11px] text-slate-500 font-mono mt-0.5">NIM: {{ $item->nim }}</div>
                                    <div class="text-[10px] text-slate-400 mt-0.5">{{ $item->prodi }}</div>
                                    @if($item->whatsapp)
                                        <div class="mt-1">
                                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $item->whatsapp) }}" target="_blank" class="inline-flex items-center gap-1 text-[11px] text-emerald-700 font-bold hover:underline">
                                                <i data-lucide="phone" class="w-3 h-3"></i>
                                                <span>{{ $item->whatsapp }}</span>
                                            </a>
                                        </div>
                                    @endif
                                </td>

                                <td class="py-4 px-6 align-top">
                                    <div class="font-bold text-slate-800">{{ $item->service_name }}</div>
                                    <span class="inline-block px-2 py-0.5 rounded-full text-[10px] font-extrabold uppercase mt-1
                                        {{ $item->jenjang === 'S1' ? 'bg-emerald-100 text-emerald-800' : '' }}
                                        {{ $item->jenjang === 'S2' ? 'bg-sky-100 text-sky-800' : '' }}
                                        {{ $item->jenjang === 'S3' ? 'bg-purple-100 text-purple-800' : '' }}">
                                        Jenjang {{ $item->jenjang }}
                                    </span>
                                </td>

                                <td class="py-4 px-6 align-top space-y-1">
                                    @if($item->form_data)
                                        @foreach($item->form_data as $key => $val)
                                            @if($val && !empty(trim((string)$val)))
                                                <div class="p-1.5 rounded-lg bg-slate-50 border border-slate-100 text-[11px]">
                                                    <span class="text-slate-400 uppercase font-semibold text-[9px] block">{{ str_replace('_', ' ', $key) }}:</span>
                                                    @if(filter_var($val, FILTER_VALIDATE_URL) || str_starts_with((string)$val, '/storage/'))
                                                        <a href="{{ $val }}" target="_blank" class="text-emerald-700 font-bold underline flex items-center gap-1 mt-0.5">
                                                            <i data-lucide="file-down" class="w-3.5 h-3.5 text-emerald-600"></i> Unduh / Buka Berkas
                                                        </a>
                                                    @else
                                                        <span class="text-slate-700">{{ $val }}</span>
                                                    @endif
                                                </div>
                                            @endif
                                        @endforeach
                                    @else
                                        <span class="text-slate-400 italic">Tidak ada data khusus.</span>
                                    @endif
                                </td>

                                <td class="py-4 px-6 align-top">
                                    <form method="post" action="{{ route('admin.update', $item->id) }}">
                                        @csrf
                                        <select name="status" onchange="this.form.submit()"
                                            class="w-full text-xs font-bold py-2 px-2.5 rounded-xl border border-slate-300 outline-none cursor-pointer
                                            {{ $item->status === 'pending' ? 'bg-amber-50 text-amber-800 border-amber-200' : '' }}
                                            {{ $item->status === 'diproses' ? 'bg-blue-50 text-blue-800 border-blue-200' : '' }}
                                            {{ $item->status === 'selesai' ? 'bg-emerald-50 text-emerald-800 border-emerald-200' : '' }}
                                            {{ $item->status === 'ditolak' ? 'bg-rose-50 text-rose-800 border-rose-200' : '' }}">
                                            <option value="pending" @selected($item->status==='pending')>Pending</option>
                                            <option value="diproses" @selected($item->status==='diproses')>Diproses</option>
                                            <option value="selesai" @selected($item->status==='selesai')>Selesai</option>
                                            <option value="ditolak" @selected($item->status==='ditolak')>Ditolak / Revisi</option>
                                        </select>
                                    </form>
                                </td>

                                <td class="py-4 px-6 align-top">
                                    <form method="post" action="{{ route('admin.update', $item->id) }}" class="space-y-2">
                                        @csrf
                                        <input type="hidden" name="status" value="{{ $item->status }}">
                                        <input type="text" name="nomor_surat" value="{{ $item->nomor_surat }}" placeholder="Nomor Surat / SK resmi..."
                                            class="w-full p-2 text-xs rounded-xl border border-slate-300 outline-none">
                                        <input type="url" name="link_surat" value="{{ $item->link_surat }}" placeholder="Tautan Unduh Surat (Google Drive / PDF)..."
                                            class="w-full p-2 text-xs rounded-xl border border-slate-300 outline-none">
                                        <textarea name="catatan_admin" rows="2" placeholder="Catatan untuk mahasiswa (misal: ambil di TU atau unduh link)..."
                                            class="w-full p-2 text-xs rounded-xl border border-slate-300 outline-none">{{ $item->catatan_admin }}</textarea>
                                        <div class="flex justify-end">
                                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-[11px] flex items-center gap-1 cursor-pointer transition">
                                                <i data-lucide="check" class="w-3 h-3"></i>
                                                <span>Simpan & Terbitkan</span>
                                            </button>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-12 text-slate-400">
                                    <i data-lucide="inbox" class="w-8 h-8 mx-auto mb-2 text-slate-300"></i>
                                    <p class="font-medium text-slate-500 text-xs">Belum ada permohonan layanan yang sesuai kriteria.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($requests->hasPages())
                <div class="p-4 border-t border-slate-100 bg-slate-50/50">
                    {{ $requests->links() }}
                </div>
            @endif
        </div>

    </div>
</div>
@endsection
