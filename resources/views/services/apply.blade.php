@extends('layouts.app')

@section('title', 'Ajukan ' . $service['name'] . ' - FAI UNWAHAS')

@section('content')
<div class="py-12 bg-slate-50 min-h-screen">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Back Link -->
        <div class="mb-6">
            <a href="{{ route('services.index', ['jenjang' => strtolower($service['jenjang'])]) }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-500 hover:text-emerald-700 transition">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                <span>Kembali ke Katalog Layanan {{ $service['jenjang'] }}</span>
            </a>
        </div>

        <!-- Service Header Banner -->
        <div class="bg-gradient-to-r from-emerald-800 to-teal-900 rounded-3xl p-8 text-white mb-8 shadow-xl shadow-emerald-950/10">
            <div class="flex items-center gap-2 mb-3">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-white/20 border border-white/20">
                    Jenjang {{ $service['jenjang'] }}
                </span>
                <span class="text-xs text-emerald-200 font-medium">{{ $service['prodi'] }}</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">{{ $service['name'] }}</h1>
            <p class="mt-2 text-xs sm:text-sm text-emerald-100/90 leading-relaxed">{{ $service['desc'] }}</p>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-3xl p-6 sm:p-10 border border-slate-200/90 shadow-sm">
            <form id="form-layanan" method="post" action="{{ route('services.store', $service['slug']) }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- SIKADU Verification Section -->
                <div class="p-5 rounded-2xl bg-emerald-50/60 border border-emerald-100">
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <div class="flex items-center gap-2">
                            <i data-lucide="shield-check" class="w-5 h-5 text-emerald-700"></i>
                            <h3 class="font-bold text-slate-900 text-sm">
                                @if(str_contains($service['slug'], 'keterangan-maba'))
                                    Verifikasi Mahasiswa Baru / Pendaftar
                                @else
                                    Verifikasi Mahasiswa (SIKADU UNWAHAS)
                                @endif
                            </h3>
                        </div>
                        <span class="text-[11px] font-semibold text-emerald-700 bg-emerald-100/60 px-2 py-0.5 rounded-md">Otomatisasi SIKADU</span>
                    </div>

                    <div>
                        <label for="nim" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                            @if(str_contains($service['slug'], 'keterangan-maba'))
                                Nomor Pendaftaran PMB / NIM Calon Mahasiswa <span class="text-rose-500">*</span>
                            @else
                                Nomor Induk Mahasiswa (NIM) <span class="text-rose-500">*</span>
                            @endif
                        </label>
                        <div class="relative">
                            <input type="text" id="nim" name="nim" value="{{ old('nim') }}" autocomplete="off"
                                placeholder="{{ str_contains($service['slug'], 'keterangan-maba') ? 'Ketik No Pendaftaran PMB / NIM (contoh: 211010123)' : 'Ketik NIM Anda (contoh: 211010123)' }}" required
                                class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 outline-none text-sm text-slate-900 font-medium">
                            <div id="nim-loader" class="hidden absolute right-3.5 top-3.5">
                                <i data-lucide="loader-2" class="w-5 h-5 text-emerald-700 animate-spin"></i>
                            </div>
                        </div>

                        <!-- Feedback Box -->
                        <div id="nim-feedback" class="mt-2.5 hidden text-xs sm:text-sm p-3 rounded-xl flex items-start gap-2.5"></div>
                    </div>
                </div>

                <!-- Identitas Mahasiswa -->
                <div class="space-y-4">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-emerald-800 flex items-center gap-1.5">
                        <i data-lucide="user" class="w-4 h-4"></i>
                        <span>Data Pemohon</span>
                    </h4>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="nama" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Nama Lengkap Mahasiswa <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required placeholder="Nama lengkap sesuai identitas resmi"
                                class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 outline-none text-sm text-slate-900 font-medium">
                        </div>

                        <div>
                            <label for="prodi" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Program Studi <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" id="prodi" name="prodi" value="{{ old('prodi', $service['prodi']) }}" required
                                class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 outline-none text-sm text-slate-900 font-medium bg-slate-50">
                        </div>

                        <div>
                            <label for="email" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Email Mahasiswa (Untuk Terima Berkas Selesai) <span class="text-rose-500">*</span>
                            </label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="email@unwahas.ac.id / akun aktif"
                                class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 outline-none text-sm text-slate-900 font-medium">
                            <span class="text-[11px] text-slate-400 mt-1 block">Surat & nomor SK resmi yang telah terbit akan dikirimkan langsung ke email ini.</span>
                        </div>

                        <div>
                            <label for="whatsapp" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Nomor WhatsApp / HP Aktif <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" id="whatsapp" name="whatsapp" value="{{ old('whatsapp') }}" required placeholder="08xxxxxxxxxx"
                                class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 outline-none text-sm text-slate-900 font-medium">
                            <span class="text-[11px] text-slate-400 mt-1 block">Untuk konfirmasi cepat jika ada berkas yang perlu revisi.</span>
                        </div>
                    </div>
                </div>

                <!-- Dynamic Form Section Sesuai Layanan -->
                <div class="border-t border-slate-200/80 pt-6 space-y-5">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-emerald-800 flex items-center gap-1.5">
                        <i data-lucide="file-text" class="w-4 h-4"></i>
                        <span>Informasi & Keterangan Khusus Layanan</span>
                    </h4>

                    {{-- 1. Semester & Tahun Akademik --}}
                    @if(in_array('semester', $service['fields']) || in_array('tahun_akademik', $service['fields']))
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @if(in_array('semester', $service['fields']))
                                <div>
                                    <label for="semester" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                        Semester yang Ditempuh <span class="text-rose-500">*</span>
                                    </label>
                                    <select name="semester" id="semester" required
                                        class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 outline-none text-sm text-slate-900 font-medium bg-white">
                                        <option value="">-- Pilih Semester --</option>
                                        @for($i = 1; $i <= 14; $i++)
                                            <option value="Semester {{ $i }}" @selected(old('semester') === "Semester $i")>Semester {{ $i }}</option>
                                        @endfor
                                    </select>
                                </div>
                            @endif

                            @if(in_array('tahun_akademik', $service['fields']))
                                <div>
                                    <label for="tahun_akademik" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                        Tahun Akademik <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="text" name="tahun_akademik" id="tahun_akademik" value="{{ old('tahun_akademik') }}" required placeholder="Contoh: Gasal 2026/2027 atau Genap 2026/2027"
                                        class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 outline-none text-sm text-slate-900 font-medium">
                                </div>
                            @endif
                        </div>
                    @endif

                    {{-- 2. Tempat & Tanggal Lahir --}}
                    @if(in_array('tempat_lahir', $service['fields']) || in_array('tanggal_lahir', $service['fields']))
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @if(in_array('tempat_lahir', $service['fields']))
                                <div>
                                    <label for="tempat_lahir" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                        Tempat Lahir <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="text" name="tempat_lahir" id="tempat_lahir" value="{{ old('tempat_lahir') }}" required placeholder="Contoh: Semarang"
                                        class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 outline-none text-sm text-slate-900 font-medium">
                                </div>
                            @endif

                            @if(in_array('tanggal_lahir', $service['fields']))
                                <div>
                                    <label for="tanggal_lahir" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                        Tanggal Lahir <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="date" name="tanggal_lahir" id="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required
                                        class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 outline-none text-sm text-slate-900 font-medium">
                                </div>
                            @endif
                        </div>
                    @endif

                    {{-- 3. Alamat Domisili --}}
                    @if(in_array('alamat', $service['fields']))
                        <div>
                            <label for="alamat" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Alamat Domisili / Tempat Tinggal Mahasiswa <span class="text-rose-500">*</span>
                            </label>
                            <textarea name="alamat" id="alamat" rows="2" required placeholder="Alamat lengkap (Jalan, RT/RW, Kelurahan, Kecamatan, Kota/Kabupaten)..."
                                class="w-full p-3.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 outline-none text-sm text-slate-900 font-medium">{{ old('alamat') }}</textarea>
                        </div>
                    @endif

                    {{-- 4. Keperluan Surat --}}
                    @if(in_array('keperluan', $service['fields']))
                        <div>
                            <label for="keperluan" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Keperluan / Kegunaan Surat <span class="text-rose-500">*</span>
                            </label>
                            <textarea name="keperluan" id="keperluan" rows="2" required placeholder="Contoh: Persyaratan Tunjangan Gaji Orang Tua, BPJS Kesehatan, Beasiswa, Rekrutmen Kerja..."
                                class="w-full p-3.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 outline-none text-sm text-slate-900 font-medium">{{ old('keperluan') }}</textarea>
                        </div>
                    @endif

                    {{-- 5. Judul Penelitian / Skripsi / Tesis / Disertasi --}}
                    @if(in_array('judul', $service['fields']))
                        <div>
                            <label for="judul" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                @if(str_contains($service['slug'], 'judul'))
                                    Usulan Judul Penelitian / Skripsi / Tesis <span class="text-rose-500">*</span>
                                @elseif($service['jenjang'] === 'S3')
                                    Judul Disertasi Doktoral <span class="text-rose-500">*</span>
                                @elseif($service['jenjang'] === 'S2')
                                    Judul Tesis Magister <span class="text-rose-500">*</span>
                                @else
                                    Judul Skripsi / Penelitian <span class="text-rose-500">*</span>
                                @endif
                            </label>
                            <textarea name="judul" id="judul" rows="3" required placeholder="Tuliskan judul lengkap..."
                                class="w-full p-3.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 outline-none text-sm text-slate-900 font-medium">{{ old('judul') }}</textarea>
                        </div>
                    @endif

                    {{-- 6. Latar Belakang Masalah --}}
                    @if(in_array('latar_belakang', $service['fields']))
                        <div>
                            <label for="latar_belakang" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Latar Belakang / Deskripsi Singkat Masalah <span class="text-rose-500">*</span>
                            </label>
                            <textarea name="latar_belakang" id="latar_belakang" rows="4" required placeholder="Uraikan fokus masalah, latar belakang, dan urgensi penelitian..."
                                class="w-full p-3.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 outline-none text-sm text-slate-900 font-medium">{{ old('latar_belakang') }}</textarea>
                        </div>
                    @endif

                    {{-- 7. Dosen Usulan --}}
                    @if(in_array('dosen_usulan', $service['fields']))
                        <div>
                            <label for="dosen_usulan" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Usulan Calon Dosen Pembimbing
                            </label>
                            <input type="text" name="dosen_usulan" id="dosen_usulan" value="{{ old('dosen_usulan') }}" placeholder="Tuliskan nama dosen beserta gelar akademik (jika ada)"
                                class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 outline-none text-sm text-slate-900 font-medium">
                        </div>
                    @endif

                    {{-- 8. Dosen Pembimbing 1 & 2 --}}
                    @if(in_array('dosen_pembimbing_1', $service['fields']) || in_array('dosen_pembimbing_2', $service['fields']))
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @if(in_array('dosen_pembimbing_1', $service['fields']))
                                <div>
                                    <label for="dosen_pembimbing_1" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                        Dosen Pembimbing 1 (Utama) <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="text" name="dosen_pembimbing_1" id="dosen_pembimbing_1" value="{{ old('dosen_pembimbing_1') }}" required placeholder="Nama Pembimbing 1 beserta gelar"
                                        class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 outline-none text-sm text-slate-900 font-medium">
                                </div>
                            @endif

                            @if(in_array('dosen_pembimbing_2', $service['fields']))
                                <div>
                                    <label for="dosen_pembimbing_2" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                        Dosen Pembimbing 2 (Pendamping) <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="text" name="dosen_pembimbing_2" id="dosen_pembimbing_2" value="{{ old('dosen_pembimbing_2') }}" required placeholder="Nama Pembimbing 2 beserta gelar"
                                        class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 outline-none text-sm text-slate-900 font-medium">
                                </div>
                            @endif
                        </div>
                    @endif

                    {{-- 9. Promotor 1 & 2 (Doktoral S3) --}}
                    @if(in_array('promotor_1', $service['fields']) || in_array('promotor_2', $service['fields']))
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @if(in_array('promotor_1', $service['fields']))
                                <div>
                                    <label for="promotor_1" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                        Promotor (Pembimbing Utama Disertasi) <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="text" name="promotor_1" id="promotor_1" value="{{ old('promotor_1') }}" required placeholder="Prof. Dr. ... beserta gelar lengkap"
                                        class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 outline-none text-sm text-slate-900 font-medium">
                                </div>
                            @endif

                            @if(in_array('promotor_2', $service['fields']))
                                <div>
                                    <label for="promotor_2" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                        Co-Promotor (Pembimbing Pendamping) <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="text" name="promotor_2" id="promotor_2" value="{{ old('promotor_2') }}" required placeholder="Prof. / Dr. ... beserta gelar lengkap"
                                        class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 outline-none text-sm text-slate-900 font-medium">
                                </div>
                            @endif
                        </div>
                    @endif

                    {{-- 10. Instansi Penelitian (Izin Penelitian) --}}
                    @if(in_array('pimpinan_instansi', $service['fields']))
                        <div>
                            <label for="pimpinan_instansi" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Nama Kepala / Ketua / Pimpinan Tertinggi Instansi yang Diteliti <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="pimpinan_instansi" id="pimpinan_instansi" value="{{ old('pimpinan_instansi') }}" required placeholder="Contoh: Kepala MAN 1 Kota Semarang ; Kepala Dinas Pendidikan Kota Semarang"
                                class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 outline-none text-sm text-slate-900 font-medium">
                        </div>
                    @endif

                    @if(in_array('alamat_instansi', $service['fields']))
                        <div>
                            <label for="alamat_instansi" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Alamat Lengkap Instansi yang Diteliti <span class="text-rose-500">*</span>
                            </label>
                            <textarea name="alamat_instansi" id="alamat_instansi" rows="2" required placeholder="Contoh: Jl. Brigjen Sudiarto No. 123, Kec. Pedurungan, Kota Semarang"
                                class="w-full p-3.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 outline-none text-sm text-slate-900 font-medium">{{ old('alamat_instansi') }}</textarea>
                        </div>
                    @endif

                    {{-- 11. Tanggal Mulai, Selesai, Sempro, Lulus --}}
                    @if(in_array('tanggal_mulai', $service['fields']) || in_array('tanggal_selesai', $service['fields']))
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @if(in_array('tanggal_mulai', $service['fields']))
                                <div>
                                    <label for="tanggal_mulai" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                        Tanggal Mulai Penelitian <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="date" name="tanggal_mulai" id="tanggal_mulai" value="{{ old('tanggal_mulai') }}" required
                                        class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 outline-none text-sm text-slate-900 font-medium">
                                </div>
                            @endif

                            @if(in_array('tanggal_selesai', $service['fields']))
                                <div>
                                    <label for="tanggal_selesai" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                        Tanggal Selesai Penelitian <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="date" name="tanggal_selesai" id="tanggal_selesai" value="{{ old('tanggal_selesai') }}" required
                                        class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 outline-none text-sm text-slate-900 font-medium">
                                </div>
                            @endif
                        </div>
                    @endif

                    @if(in_array('tanggal_sempro', $service['fields']))
                        <div>
                            <label for="tanggal_sempro" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Tanggal Pelaksanaan Ujian Proposal (Sempro) <span class="text-rose-500">*</span>
                            </label>
                            <input type="date" name="tanggal_sempro" id="tanggal_sempro" value="{{ old('tanggal_sempro') }}" required
                                class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 outline-none text-sm text-slate-900 font-medium">
                        </div>
                    @endif

                    @if(in_array('tanggal_lulus', $service['fields']))
                        <div>
                            <label for="tanggal_lulus" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                Tanggal Lulus Ujian Munaqosyah / Sidang <span class="text-rose-500">*</span>
                            </label>
                            <input type="date" name="tanggal_lulus" id="tanggal_lulus" value="{{ old('tanggal_lulus') }}" required
                                class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 outline-none text-sm text-slate-900 font-medium">
                        </div>
                    @endif

                    {{-- 12. Legalisir Dokumen --}}
                    @if(in_array('nomor_ijazah', $service['fields']) || in_array('tahun_lulus', $service['fields']) || in_array('jumlah_lembar', $service['fields']))
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            @if(in_array('nomor_ijazah', $service['fields']))
                                <div class="sm:col-span-1">
                                    <label for="nomor_ijazah" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                        Nomor Ijazah Asli <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="text" name="nomor_ijazah" id="nomor_ijazah" value="{{ old('nomor_ijazah') }}" required placeholder="Contoh: UNWAHAS-FAI-..."
                                        class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 outline-none text-sm text-slate-900 font-medium">
                                </div>
                            @endif

                            @if(in_array('tahun_lulus', $service['fields']))
                                <div>
                                    <label for="tahun_lulus" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                        Tahun Kelulusan <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="number" name="tahun_lulus" id="tahun_lulus" value="{{ old('tahun_lulus', date('Y')) }}" required min="1990" max="{{ date('Y') }}"
                                        class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 outline-none text-sm text-slate-900 font-medium">
                                </div>
                            @endif

                            @if(in_array('jumlah_lembar', $service['fields']))
                                <div>
                                    <label for="jumlah_lembar" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                        Jumlah Lembar <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="number" name="jumlah_lembar" id="jumlah_lembar" value="{{ old('jumlah_lembar', 5) }}" required min="1" max="25"
                                        class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 outline-none text-sm text-slate-900 font-medium">
                                </div>
                            @endif
                        </div>
                    @endif

                    {{-- 13. Mahasiswa Baru (MABA) --}}
                    @if(in_array('jalur_masuk', $service['fields']) || in_array('gelombang_pendaftaran', $service['fields']))
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @if(in_array('jalur_masuk', $service['fields']))
                                <div>
                                    <label for="jalur_masuk" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                        Jalur Masuk Pendaftaran <span class="text-rose-500">*</span>
                                    </label>
                                    <select name="jalur_masuk" id="jalur_masuk" required
                                        class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 outline-none text-sm text-slate-900 font-medium bg-white">
                                        <option value="">-- Pilih Jalur Masuk --</option>
                                        <option value="Reguler / Mandiri" @selected(old('jalur_masuk')==='Reguler / Mandiri')>Reguler / Mandiri</option>
                                        <option value="Beasiswa Prestasi / Tahfidz" @selected(old('jalur_masuk')==='Beasiswa Prestasi / Tahfidz')>Beasiswa Prestasi / Tahfidz</option>
                                        <option value="Beasiswa KIP Kuliah" @selected(old('jalur_masuk')==='Beasiswa KIP Kuliah')>Beasiswa KIP Kuliah</option>
                                        <option value="Pindahan / Alih Jenjang" @selected(old('jalur_masuk')==='Pindahan / Alih Jenjang')>Pindahan / Alih Jenjang</option>
                                        <option value="Kerjasama Institusi / Pesantren" @selected(old('jalur_masuk')==='Kerjasama Institusi / Pesantren')>Kerjasama Institusi / Pesantren</option>
                                    </select>
                                </div>
                            @endif

                            @if(in_array('gelombang_pendaftaran', $service['fields']))
                                <div>
                                    <label for="gelombang_pendaftaran" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                        Gelombang Pendaftaran <span class="text-rose-500">*</span>
                                    </label>
                                    <select name="gelombang_pendaftaran" id="gelombang_pendaftaran" required
                                        class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 outline-none text-sm text-slate-900 font-medium bg-white">
                                        <option value="">-- Pilih Gelombang --</option>
                                        <option value="Gelombang 1" @selected(old('gelombang_pendaftaran')==='Gelombang 1')>Gelombang 1</option>
                                        <option value="Gelombang 2" @selected(old('gelombang_pendaftaran')==='Gelombang 2')>Gelombang 2</option>
                                        <option value="Gelombang 3" @selected(old('gelombang_pendaftaran')==='Gelombang 3')>Gelombang 3</option>
                                        <option value="Gelombang Khusus" @selected(old('gelombang_pendaftaran')==='Gelombang Khusus')>Gelombang Khusus</option>
                                    </select>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>

                {{-- Dynamic Berkas Direct Upload Section --}}
                @php
                    $linkMeta = [
                        'link_proposal' => [
                            'label' => 'Unggah Draft Rancangan Proposal Penelitian',
                            'desc' => 'Dokumen proposal penelitian dalam format PDF atau Word.',
                            'accept' => '.pdf,.doc,.docx',
                            'required' => true,
                        ],
                        'link_acc_judul' => [
                            'label' => 'Unggah Bukti Penunjukan Pembimbing pada ACC Judul dari Prodi',
                            'desc' => 'Foto atau scan surat/lembar ACC judul & pembimbing dari Ketua Program Studi.',
                            'accept' => '.pdf,.jpg,.jpeg,.png',
                            'required' => true,
                        ],
                        'link_draft_proposal' => [
                            'label' => 'Unggah Naskah Proposal Lengkap Siap Ujian Sempro (PDF)',
                            'desc' => 'File PDF naskah proposal lengkap yang telah disetujui untuk diseminarkan.',
                            'accept' => '.pdf',
                            'required' => true,
                        ],
                        'link_persyaratan' => [
                            'label' => 'Unggah Berkas Syarat Ujian Proposal (KRS & Bebas Keuangan)',
                            'desc' => 'Dokumen PDF atau scan berkas syarat seminar proposal.',
                            'accept' => '.pdf,.jpg,.jpeg,.png',
                            'required' => true,
                        ],
                        'link_acc_proposal' => [
                            'label' => 'Unggah Bukti ACC Revisi Proposal Skripsi (Pasca Sempro)',
                            'desc' => 'Scan formulir pengesahan revisi proposal yang telah ditandatangani dewan penguji sempro.',
                            'accept' => '.pdf,.jpg,.jpeg,.png',
                            'required' => true,
                        ],
                        'link_naskah' => [
                            'label' => 'Unggah Naskah Skripsi / Tesis / Disertasi Lengkap Siap Sidang (PDF)',
                            'desc' => 'Naskah lengkap dari cover s.d. lampiran dalam 1 file format PDF.',
                            'accept' => '.pdf',
                            'required' => true,
                        ],
                        'link_bebas_keuangan' => [
                            'label' => 'Unggah Bukti Surat Bebas Administrasi Keuangan UNWAHAS',
                            'desc' => 'Scan atau foto surat bebas administrasi keuangan / slip validasi lunas.',
                            'accept' => '.pdf,.jpg,.jpeg,.png',
                            'required' => true,
                        ],
                        'link_bebas_perpus' => [
                            'label' => 'Unggah Surat Bebas Pustaka / Perpustakaan UNWAHAS',
                            'desc' => 'Scan surat bebas pinjaman buku dari Perpustakaan Pusat UNWAHAS.',
                            'accept' => '.pdf,.jpg,.jpeg,.png',
                            'required' => true,
                        ],
                        'link_pengesahan' => [
                            'label' => 'Unggah Lembar Pengesahan yang Sudah di-ACC & Ditandatangani',
                            'desc' => 'Scan lembar pengesahan dewan penguji dan pimpinan fakultas.',
                            'accept' => '.pdf,.jpg,.jpeg,.png',
                            'required' => true,
                        ],
                        'link_foto' => [
                            'label' => 'Unggah Foto Resmi Berwarna Ukuran 4x6 (JPG/PNG)',
                            'desc' => 'Pasfoto resmi berbusana jas almamater / formal, latar merah (atau biru sesuai prodi).',
                            'accept' => '.jpg,.jpeg,.png',
                            'required' => true,
                        ],
                        'link_ktp' => [
                            'label' => 'Unggah Scan / Foto E-KTP Asli Mahasiswa',
                            'desc' => 'Foto atau scan KTP asli terlihat jelas, tidak buram, dan tidak terpotong.',
                            'accept' => '.pdf,.jpg,.jpeg,.png',
                            'required' => true,
                        ],
                        'link_pembayaran' => [
                            'label' => 'Unggah Bukti Pelunasan Pembayaran Keuangan Semester Berjalan',
                            'desc' => 'Slip setoran bank, bukti transfer resmi, atau bukti validasi keuangan.',
                            'accept' => '.pdf,.jpg,.jpeg,.png',
                            'required' => true,
                        ],
                        'link_krs' => [
                            'label' => 'Unggah Scan / Dokumen KRS Semester yang Sedang Ditempuh',
                            'desc' => 'Kartu Rencana Studi (KRS) semester berjalan yang diunduh dari SIKADU.',
                            'accept' => '.pdf,.jpg,.jpeg,.png',
                            'required' => true,
                        ],
                        'link_scan_ijazah' => [
                            'label' => 'Unggah Scan Ijazah & Transkrip Asli untuk Legalisir',
                            'desc' => 'Scan berwarna dokumen asli (bukan fotokopi hitam putih) dengan resolusi jelas.',
                            'accept' => '.pdf,.jpg,.jpeg,.png',
                            'required' => true,
                        ],
                        'link_bukti_registrasi' => [
                            'label' => 'Unggah Tanda Bukti Kelulusan PMB / Registrasi MABA',
                            'desc' => 'Scan surat pengumuman kelulusan PMB atau bukti registrasi awal.',
                            'accept' => '.pdf,.jpg,.jpeg,.png',
                            'required' => true,
                        ],
                    ];

                    $activeLinks = array_filter($service['fields'], fn($f) => str_starts_with($f, 'link_'));
                @endphp

                @if(!empty($activeLinks))
                    <div class="border-t border-slate-200/80 pt-6 space-y-5">
                        <div class="flex items-center justify-between">
                            <h4 class="text-xs font-bold uppercase tracking-wider text-emerald-800 flex items-center gap-1.5">
                                <i data-lucide="upload-cloud" class="w-4 h-4"></i>
                                <span>Unggah Dokumen & Berkas Persyaratan</span>
                            </h4>
                        </div>

                        <div class="p-4 rounded-2xl bg-emerald-50/70 border border-emerald-200/80 text-xs text-emerald-950 flex items-start gap-3">
                            <i data-lucide="info" class="w-4 h-4 text-emerald-700 shrink-0 mt-0.5"></i>
                            <div class="space-y-1">
                                <span class="font-bold text-emerald-900">Ketentuan Unggah Berkas Langsung:</span>
                                <p class="text-emerald-800 leading-relaxed">
                                    Pilih file berkas langsung dari HP atau Laptop Anda. Format yang diterima: <strong>PDF, JPG, JPEG, PNG, atau DOCX</strong> dengan ukuran maksimal <strong>20 MB</strong> per file.
                                </p>
                            </div>
                        </div>

                        <div class="space-y-4">
                            @foreach($activeLinks as $fieldKey)
                                @php
                                    $meta = $linkMeta[$fieldKey] ?? [
                                        'label' => 'Unggah ' . ucwords(str_replace(['link_', '_'], ['', ' '], $fieldKey)),
                                        'desc' => 'Pilih file berkas persyaratan.',
                                        'accept' => '.pdf,.jpg,.jpeg,.png,.doc,.docx',
                                        'required' => true,
                                    ];
                                @endphp
                                <div class="p-4 rounded-2xl bg-slate-50/80 border border-slate-200/80 hover:border-emerald-300 transition-colors">
                                    <label for="{{ $fieldKey }}" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">
                                        {{ $meta['label'] }} @if($meta['required']) <span class="text-rose-500">*</span> @endif
                                    </label>
                                    <span class="text-[11px] text-slate-500 block mb-2">{{ $meta['desc'] }}</span>
                                    <input type="file" name="{{ $fieldKey }}" id="{{ $fieldKey }}"
                                        accept="{{ $meta['accept'] }}" @if($meta['required']) required @endif
                                        class="block w-full text-xs text-slate-600 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-700 file:text-white hover:file:bg-emerald-800 file:cursor-pointer border border-slate-300 rounded-xl p-2 bg-white cursor-pointer focus:outline-none focus:border-emerald-600">
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Catatan Tambahan (Opsional) -->
                <div class="border-t border-slate-200/80 pt-6">
                    <label for="catatan_pemohon" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                        Catatan / Keterangan Tambahan Pemohon (Opsional)
                    </label>
                    <textarea name="catatan_pemohon" id="catatan_pemohon" rows="2" placeholder="Tuliskan catatan khusus atau pesan untuk staf akademik jika diperlukan..."
                        class="w-full p-3.5 rounded-xl border border-slate-300 focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-600 outline-none text-sm text-slate-900 font-medium">{{ old('catatan_pemohon') }}</textarea>
                </div>

                <!-- Submit Button -->
                <div class="pt-4">
                    <button type="submit" id="btn-submit"
                        class="w-full py-4 px-6 rounded-2xl bg-gradient-to-r from-emerald-700 to-teal-800 hover:from-emerald-800 hover:to-teal-900 text-white font-bold text-base shadow-lg shadow-emerald-800/20 transition flex items-center justify-center gap-2 cursor-pointer">
                        <i data-lucide="send" class="w-5 h-5"></i>
                        <span>Kirim Permohonan Layanan</span>
                    </button>
                    <p class="text-center text-xs text-slate-400 mt-2">
                        Dengan menekan tombol di atas, Anda menyatakan bahwa data dan berkas yang dilampirkan adalah benar dan sah.
                    </p>
                </div>
            </form>
        </div>

    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const nimInput = document.getElementById('nim');
    const namaInput = document.getElementById('nama');
    const prodiInput = document.getElementById('prodi');
    const nimFeedback = document.getElementById('nim-feedback');
    const nimLoader = document.getElementById('nim-loader');
    const form = document.getElementById('form-layanan');
    const btnSubmit = document.getElementById('btn-submit');

    let isNimVerified = false;
    const isMaba = {{ str_contains($service['slug'], 'keterangan-maba') ? 'true' : 'false' }};

    if(nimInput.value.trim() !== '') {
        verifyNim(nimInput.value.trim());
    }

    nimInput.addEventListener('blur', () => {
        const val = nimInput.value.trim();
        if(val) verifyNim(val);
    });

    async function verifyNim(nim) {
        nimLoader.classList.remove('hidden');
        nimFeedback.classList.remove('hidden', 'bg-emerald-50', 'text-emerald-800', 'border-emerald-200', 'bg-rose-50', 'text-rose-800', 'border-rose-200');
        nimFeedback.classList.add('bg-slate-100', 'text-slate-600', 'border', 'border-slate-200');
        nimFeedback.innerHTML = `<i data-lucide="loader-2" class="w-4 h-4 animate-spin text-slate-500 shrink-0 mt-0.5"></i> <span>Memvalidasi identitas ke SIKADU UNWAHAS...</span>`;
        if (window.lucide) lucide.createIcons();

        try {
            const res = await fetch("{{ route('api.verify-nim') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': "{{ csrf_token() }}",
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ nim })
            });

            const data = await res.json();
            nimLoader.classList.add('hidden');

            if(data.valid) {
                isNimVerified = true;
                nimInput.classList.remove('border-rose-400');
                nimInput.classList.add('border-emerald-500');
                
                nimFeedback.className = "mt-2.5 text-xs p-3 rounded-xl flex items-start gap-2 bg-emerald-50 text-emerald-800 border border-emerald-200";
                nimFeedback.innerHTML = `
                    <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0 mt-0.5"></i>
                    <div>
                        <strong class="font-bold">NIM Terverifikasi Resmi SIKADU!</strong>
                        ${data.nama ? `<p class="text-xs text-emerald-700">Nama: <strong>${data.nama}</strong></p>` : ''}
                    </div>
                `;
                if(data.nama && !namaInput.value.trim()) namaInput.value = data.nama;
                if(data.prodi && !prodiInput.value.trim()) prodiInput.value = data.prodi;
            } else {
                if(isMaba) {
                    isNimVerified = true;
                    nimFeedback.className = "mt-2.5 text-xs p-3 rounded-xl flex items-start gap-2 bg-blue-50 text-blue-800 border border-blue-200";
                    nimFeedback.innerHTML = `
                        <i data-lucide="info" class="w-4 h-4 text-blue-600 shrink-0 mt-0.5"></i>
                        <span>Layanan Mahasiswa Baru: Nomor pendaftaran / NIM calon mahasiswa diterima untuk verifikasi berkas PMB.</span>
                    `;
                } else {
                    isNimVerified = false;
                    nimFeedback.className = "mt-2.5 text-xs p-3 rounded-xl flex items-start gap-2 bg-amber-50 text-amber-800 border border-amber-200";
                    nimFeedback.innerHTML = `
                        <i data-lucide="alert-triangle" class="w-4 h-4 text-amber-600 shrink-0 mt-0.5"></i>
                        <div>
                            <span>${data.message || 'NIM belum terdaftar di SIKADU.'}</span>
                            <p class="text-[11px] text-amber-700 mt-0.5">Jika Anda mahasiswa baru / angkatan mutasi, Anda tetap dapat mengisi data nama secara manual.</p>
                        </div>
                    `;
                }
            }
        } catch(e) {
            nimLoader.classList.add('hidden');
            nimFeedback.className = "mt-2.5 text-xs p-3 rounded-xl flex items-start gap-2 bg-amber-50 text-amber-800 border border-amber-200";
            nimFeedback.innerHTML = `
                <i data-lucide="alert-triangle" class="w-4 h-4 text-amber-600 shrink-0 mt-0.5"></i>
                <span>Koneksi SIKADU sedang sibuk. Anda tetap dapat melanjutkan pengisian formulir.</span>
            `;
        }
        if (window.lucide) lucide.createIcons();
    }

    form.addEventListener('submit', (e) => {
        // Show loading state on submit button
        btnSubmit.disabled = true;
        btnSubmit.classList.add('opacity-80', 'cursor-not-allowed');
        btnSubmit.innerHTML = `<i data-lucide="loader-2" class="w-5 h-5 animate-spin"></i> <span>Mengirim Permohonan...</span>`;
        if (window.lucide) lucide.createIcons();
    });
});
</script>
@endpush
@endsection
