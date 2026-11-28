@extends('layouts.app')

@section('title', 'Katalog Layanan Mahasiswa FAI - Universitas Wahid Hasyim')

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-b from-emerald-50/80 via-slate-50 to-slate-50 pt-14 pb-20 border-b border-slate-200/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        
        <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-emerald-100 text-emerald-900 text-xs font-bold mb-6 border border-emerald-200 shadow-sm">
            <i data-lucide="sparkles" class="w-3.5 h-3.5 text-emerald-700"></i>
            Pelayanan Akademik Digital FAI UNWAHAS
        </div>

        <h1 class="text-3xl sm:text-5xl font-extrabold text-slate-900 tracking-tight leading-tight max-w-4xl mx-auto">
            Portal Layanan Akademik Mahasiswa <br>
            <span class="bg-gradient-to-r from-emerald-700 via-teal-700 to-emerald-800 bg-clip-text text-transparent">Fakultas Agama Islam</span>
        </h1>

        <p class="mt-4 text-base sm:text-lg text-slate-600 max-w-2xl mx-auto leading-relaxed">
            Ajukan permohonan surat izin penelitian, pendaftaran ujian, SK pembimbing, SKL, dan legalisir secara online, cepat, dan terpantau secara transparan.
        </p>

        <!-- Search & Filter Bar -->
        <div class="mt-10 max-w-2xl mx-auto">
            <form method="get" action="{{ route('services.index') }}" class="flex flex-col sm:flex-row gap-2.5 bg-white p-2.5 rounded-2xl border border-slate-300 shadow-lg shadow-slate-200/50">
                <input type="hidden" name="jenjang" value="{{ $jenjang }}">
                <div class="relative flex-grow">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <i data-lucide="search" class="w-5 h-5"></i>
                    </div>
                    <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama layanan (misal: Izin Penelitian, Skripsi, SKL)..."
                        class="w-full pl-11 pr-4 py-3 rounded-xl outline-none text-sm text-slate-800 font-medium placeholder:text-slate-400">
                </div>
                <button type="submit" class="px-6 py-3 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-sm transition flex items-center justify-center gap-2 cursor-pointer shadow-sm">
                    <span>Cari</span>
                </button>
            </form>
        </div>

        <!-- Quick Track CTA -->
        <div class="mt-4 text-xs text-slate-500">
            Sudah pernah mengajukan? <a href="{{ route('services.tracking') }}" class="font-bold text-emerald-700 hover:underline">Lacak status permohonan dengan NIM atau Nomor Tiket &rarr;</a>
        </div>
    </div>
</section>

<!-- Services Catalog Section -->
<section class="py-14 bg-slate-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Jenjang Tabs Navigation -->
        <div class="flex items-center justify-center mb-10 overflow-x-auto pb-2">
            <div class="inline-flex p-1.5 rounded-2xl bg-slate-200/70 border border-slate-300/80 gap-1">
                <a href="{{ route('services.index', ['jenjang' => 'all', 'q' => $q]) }}"
                    class="px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition {{ $jenjang === 'all' ? 'bg-white text-emerald-800 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                    Semua Layanan ({{ count(App\Services\AcademicCatalog::all()) }})
                </a>
                <a href="{{ route('services.index', ['jenjang' => 's1', 'q' => $q]) }}"
                    class="px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition {{ $jenjang === 's1' ? 'bg-white text-emerald-800 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                    Program Sarjana (S1)
                </a>
                <a href="{{ route('services.index', ['jenjang' => 's2', 'q' => $q]) }}"
                    class="px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition {{ $jenjang === 's2' ? 'bg-white text-emerald-800 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                    Program Magister (S2)
                </a>
                <a href="{{ route('services.index', ['jenjang' => 's3', 'q' => $q]) }}"
                    class="px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold transition {{ $jenjang === 's3' ? 'bg-white text-emerald-800 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
                    Program Doktoral (S3)
                </a>
            </div>
        </div>

        <!-- Service Cards Grid -->
        @if(count($services) > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($services as $item)
                    <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm hover:shadow-md hover:border-emerald-300 transition-all flex flex-col justify-between group">
                        <div>
                            <!-- Header badge -->
                            <div class="flex items-center justify-between mb-4">
                                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center group-hover:bg-emerald-700 group-hover:text-white transition-colors duration-300">
                                    <i data-lucide="{{ $item['icon'] ?? 'file-text' }}" class="w-6 h-6"></i>
                                </div>
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold tracking-wide uppercase
                                    {{ $item['jenjang'] === 'S1' ? 'bg-emerald-100 text-emerald-800' : '' }}
                                    {{ $item['jenjang'] === 'S2' ? 'bg-sky-100 text-sky-800' : '' }}
                                    {{ $item['jenjang'] === 'S3' ? 'bg-purple-100 text-purple-800' : '' }}">
                                    {{ $item['jenjang'] }}
                                </span>
                            </div>

                            <h3 class="text-base font-bold text-slate-900 group-hover:text-emerald-700 transition line-clamp-2">
                                {{ $item['name'] }}
                            </h3>
                            
                            <p class="text-xs font-semibold text-emerald-800 mt-1">
                                {{ $item['prodi'] }}
                            </p>

                            <p class="text-xs text-slate-500 mt-2.5 line-clamp-3 leading-relaxed">
                                {{ $item['desc'] }}
                            </p>
                        </div>

                        <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-[11px] text-slate-400 font-medium">Online via FAI</span>
                            <a href="{{ route('services.apply', $item['slug']) }}"
                                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold shadow-sm transition">
                                <span>Ajukan</span>
                                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-3xl p-12 border border-slate-200 text-center max-w-md mx-auto">
                <i data-lucide="search-x" class="w-10 h-10 mx-auto text-slate-300 mb-3"></i>
                <h3 class="font-bold text-slate-800">Layanan Tidak Ditemukan</h3>
                <p class="text-xs text-slate-500 mt-1">Tidak ada layanan yang cocok dengan kata kunci "{{ $q }}".</p>
                <a href="{{ route('services.index') }}" class="mt-4 inline-block px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-semibold">
                    Reset Pencarian
                </a>
            </div>
        @endif

    </div>
</section>
@endsection
