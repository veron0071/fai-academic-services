<?php

namespace App\Services;

class AcademicCatalog
{
    public static function all(): array
    {
        return [
            // ==========================================
            // PROGRAM SARJANA (S1)
            // ==========================================
            's1-judul-pai' => [
                'slug' => 's1-judul-pai',
                'name' => 'Pengajuan Judul Skripsi (Prodi PAI)',
                'jenjang' => 'S1',
                'prodi' => 'Pendidikan Agama Islam (PAI)',
                'icon' => 'book-open',
                'desc' => 'Pengajuan judul dan rancangan proposal skripsi bagi mahasiswa S1 Pendidikan Agama Islam.',
                'fields' => ['judul', 'latar_belakang', 'dosen_usulan', 'link_proposal'],
            ],
            's1-judul-pgmi' => [
                'slug' => 's1-judul-pgmi',
                'name' => 'Pengajuan Judul Skripsi (Prodi PGMI)',
                'jenjang' => 'S1',
                'prodi' => 'Pendidikan Guru Madrasah Ibtidaiyah (PGMI)',
                'icon' => 'book-open',
                'desc' => 'Pengajuan usulan judul skripsi bagi mahasiswa S1 Pendidikan Guru Madrasah Ibtidaiyah.',
                'fields' => ['judul', 'latar_belakang', 'dosen_usulan', 'link_proposal'],
            ],
            's1-judul-hes' => [
                'slug' => 's1-judul-hes',
                'name' => 'Pengajuan Judul Skripsi (Prodi HES)',
                'jenjang' => 'S1',
                'prodi' => 'Hukum Ekonomi Syariah (HES)',
                'icon' => 'book-open',
                'desc' => 'Pengajuan judul dan fokus penelitian skripsi mahasiswa S1 Hukum Ekonomi Syariah.',
                'fields' => ['judul', 'latar_belakang', 'dosen_usulan', 'link_proposal'],
            ],
            's1-sk-pembimbing' => [
                'slug' => 's1-sk-pembimbing',
                'name' => 'Permohonan SK Pembimbing Skripsi',
                'jenjang' => 'S1',
                'prodi' => 'Semua Prodi S1',
                'icon' => 'file-text',
                'desc' => 'Penerbitan SK Dekan tentang penetapan Dosen Pembimbing 1 dan Pembimbing 2 Skripsi.',
                'fields' => ['judul', 'dosen_pembimbing_1', 'dosen_pembimbing_2', 'link_acc_judul'],
            ],
            's1-ujian-proposal' => [
                'slug' => 's1-ujian-proposal',
                'name' => 'Pendaftaran Ujian Proposal Skripsi (Sempro)',
                'jenjang' => 'S1',
                'prodi' => 'Semua Prodi S1',
                'icon' => 'calendar-check',
                'desc' => 'Pendaftaran seminar / ujian proposal skripsi bagi mahasiswa yang telah di-ACC pembimbing.',
                'fields' => ['judul', 'dosen_pembimbing_1', 'dosen_pembimbing_2', 'link_draft_proposal', 'link_persyaratan'],
            ],
            's1-ujian-skripsi' => [
                'slug' => 's1-ujian-skripsi',
                'name' => 'Pendaftaran Ujian Munaqosyah Skripsi',
                'jenjang' => 'S1',
                'prodi' => 'Semua Prodi S1',
                'icon' => 'award',
                'desc' => 'Pendaftaran sidang munaqosyah tugas akhir skripsi jenjang sarjana.',
                'fields' => ['judul', 'dosen_pembimbing_1', 'dosen_pembimbing_2', 'link_naskah', 'link_bebas_keuangan', 'link_bebas_perpus'],
            ],
            's1-izin-penelitian' => [
                'slug' => 's1-izin-penelitian',
                'name' => 'Surat Permohonan Izin Penelitian (S1)',
                'jenjang' => 'S1',
                'prodi' => 'Semua Prodi S1',
                'icon' => 'compass',
                'desc' => 'Surat pengantar izin riset ke sekolah, madrasah, instansi pemerintah, atau swasta.',
                'fields' => ['semester', 'judul', 'pimpinan_instansi', 'alamat_instansi', 'tanggal_mulai', 'tanggal_selesai', 'tanggal_sempro', 'link_acc_proposal'],
            ],
            's1-skl' => [
                'slug' => 's1-skl',
                'name' => 'Surat Keterangan Lulus (SKL) Sarjana',
                'jenjang' => 'S1',
                'prodi' => 'Semua Prodi S1',
                'icon' => 'graduation-cap',
                'desc' => 'Penerbitan SKL resmi pasca lulus munaqosyah sebelum ijazah asli diterbitkan.',
                'fields' => ['tanggal_lulus', 'link_pengesahan', 'link_foto', 'link_ktp'],
            ],
            's1-aktif-kuliah' => [
                'slug' => 's1-aktif-kuliah',
                'name' => 'Surat Keterangan Aktif Kuliah (S1)',
                'jenjang' => 'S1',
                'prodi' => 'Semua Prodi S1',
                'icon' => 'user-check',
                'desc' => 'Surat aktif studi untuk keperluan tunjangan gaji orang tua, BPJS, beasiswa, dan KPR.',
                'fields' => ['semester', 'tahun_akademik', 'tempat_lahir', 'tanggal_lahir', 'alamat', 'keperluan', 'link_ktp', 'link_pembayaran', 'link_krs'],
            ],
            's1-legalisir' => [
                'slug' => 's1-legalisir',
                'name' => 'Layanan Legalisir Ijazah & Transkrip (S1)',
                'jenjang' => 'S1',
                'prodi' => 'Semua Prodi S1',
                'icon' => 'stamp',
                'desc' => 'Pengesahan fotokopi ijazah dan transkrip nilai akademik bagi alumni sarjana.',
                'fields' => ['nomor_ijazah', 'tahun_lulus', 'jumlah_lembar', 'link_scan_ijazah'],
            ],
            's1-keterangan-maba' => [
                'slug' => 's1-keterangan-maba',
                'name' => 'Surat Keterangan Diterima Mahasiswa Baru (S1)',
                'jenjang' => 'S1',
                'prodi' => 'Semua Prodi S1 FAI',
                'icon' => 'user-plus',
                'desc' => 'Surat keterangan resmi penerimaan calon mahasiswa baru jenjang S1.',
                'fields' => ['jalur_masuk', 'gelombang_pendaftaran', 'keperluan', 'link_bukti_registrasi'],
            ],

            // ==========================================
            // PROGRAM MAGISTER (S2)
            // ==========================================
            's2-aktif-kuliah' => [
                'slug' => 's2-aktif-kuliah',
                'name' => 'Surat Keterangan Aktif Kuliah (Magister)',
                'jenjang' => 'S2',
                'prodi' => 'Magister PAI / HES',
                'icon' => 'user-check',
                'desc' => 'Surat keterangan aktif studi mahasiswa pascasarjana magister.',
                'fields' => ['semester', 'tahun_akademik', 'tempat_lahir', 'tanggal_lahir', 'alamat', 'keperluan', 'link_ktp', 'link_pembayaran', 'link_krs'],
            ],
            's2-sk-pembimbing' => [
                'slug' => 's2-sk-pembimbing',
                'name' => 'Permohonan SK Pembimbing Tesis (S2)',
                'jenjang' => 'S2',
                'prodi' => 'Magister PAI / HES',
                'icon' => 'file-text',
                'desc' => 'Penerbitan SK pembimbing tesis magister.',
                'fields' => ['judul', 'dosen_pembimbing_1', 'dosen_pembimbing_2', 'link_acc_judul'],
            ],
            's2-judul-pai' => [
                'slug' => 's2-judul-pai',
                'name' => 'Pengajuan Judul Tesis (Magister PAI)',
                'jenjang' => 'S2',
                'prodi' => 'Magister Pendidikan Agama Islam',
                'icon' => 'book-open',
                'desc' => 'Pengajuan usulan judul penelitian tesis Magister PAI.',
                'fields' => ['judul', 'latar_belakang', 'dosen_usulan', 'link_proposal'],
            ],
            's2-judul-hes' => [
                'slug' => 's2-judul-hes',
                'name' => 'Pengajuan Judul Tesis (Magister HES)',
                'jenjang' => 'S2',
                'prodi' => 'Magister Hukum Ekonomi Syariah',
                'icon' => 'book-open',
                'desc' => 'Pengajuan usulan judul penelitian tesis Magister HES.',
                'fields' => ['judul', 'latar_belakang', 'dosen_usulan', 'link_proposal'],
            ],
            's2-izin-penelitian' => [
                'slug' => 's2-izin-penelitian',
                'name' => 'Permohonan Izin Penelitian Tesis (S2)',
                'jenjang' => 'S2',
                'prodi' => 'Semua Prodi S2',
                'icon' => 'compass',
                'desc' => 'Surat pengantar riset tesis pascasarjana magister ke lembaga terkait.',
                'fields' => ['semester', 'judul', 'pimpinan_instansi', 'alamat_instansi', 'tanggal_mulai', 'tanggal_selesai', 'tanggal_sempro', 'link_acc_proposal'],
            ],
            's2-ujian-proposal' => [
                'slug' => 's2-ujian-proposal',
                'name' => 'Pendaftaran Ujian Proposal Tesis (S2)',
                'jenjang' => 'S2',
                'prodi' => 'Semua Prodi S2',
                'icon' => 'calendar-check',
                'desc' => 'Pendaftaran ujian proposal tesis program magister.',
                'fields' => ['judul', 'dosen_pembimbing_1', 'dosen_pembimbing_2', 'link_draft_proposal', 'link_persyaratan'],
            ],
            's2-ujian-tesis' => [
                'slug' => 's2-ujian-tesis',
                'name' => 'Pendaftaran Ujian Sidang Tesis (S2)',
                'jenjang' => 'S2',
                'prodi' => 'Semua Prodi S2',
                'icon' => 'award',
                'desc' => 'Pendaftaran sidang munaqosyah tesis pascasarjana magister.',
                'fields' => ['judul', 'dosen_pembimbing_1', 'dosen_pembimbing_2', 'link_naskah', 'link_bebas_keuangan', 'link_bebas_perpus'],
            ],
            's2-skl' => [
                'slug' => 's2-skl',
                'name' => 'Surat Keterangan Lulus (SKL) Magister',
                'jenjang' => 'S2',
                'prodi' => 'Semua Prodi S2',
                'icon' => 'graduation-cap',
                'desc' => 'Penerbitan SKL bagi alumni program pascasarjana magister.',
                'fields' => ['tanggal_lulus', 'link_pengesahan', 'link_foto', 'link_ktp'],
            ],
            's2-legalisir' => [
                'slug' => 's2-legalisir',
                'name' => 'Legalisir Ijazah & Transkrip (S2)',
                'jenjang' => 'S2',
                'prodi' => 'Semua Prodi S2',
                'icon' => 'stamp',
                'desc' => 'Layanan pengesahan dokumen alumni magister.',
                'fields' => ['nomor_ijazah', 'tahun_lulus', 'jumlah_lembar', 'link_scan_ijazah'],
            ],
            's2-keterangan-maba' => [
                'slug' => 's2-keterangan-maba',
                'name' => 'Surat Keterangan Diterima Mahasiswa Baru (S2)',
                'jenjang' => 'S2',
                'prodi' => 'Magister PAI / HES',
                'icon' => 'user-plus',
                'desc' => 'Surat keterangan penerimaan mahasiswa baru program pascasarjana magister.',
                'fields' => ['jalur_masuk', 'gelombang_pendaftaran', 'keperluan', 'link_bukti_registrasi'],
            ],

            // ==========================================
            // PROGRAM DOKTORAL (S3)
            // ==========================================
            's3-izin-penelitian' => [
                'slug' => 's3-izin-penelitian',
                'name' => 'Permohonan Izin Penelitian Disertasi (S3)',
                'jenjang' => 'S3',
                'prodi' => 'Doktoral PAI',
                'icon' => 'compass',
                'desc' => 'Surat pengantar izin penelitian disertasi program doktoral.',
                'fields' => ['semester', 'judul', 'pimpinan_instansi', 'alamat_instansi', 'tanggal_mulai', 'tanggal_selesai', 'tanggal_sempro', 'link_acc_proposal'],
            ],
            's3-ujian-proposal' => [
                'slug' => 's3-ujian-proposal',
                'name' => 'Pendaftaran Ujian Proposal Disertasi (S3)',
                'jenjang' => 'S3',
                'prodi' => 'Doktoral PAI',
                'icon' => 'calendar-check',
                'desc' => 'Pendaftaran ujian kelayakan proposal disertasi doktoral.',
                'fields' => ['judul', 'promotor_1', 'promotor_2', 'link_draft_proposal', 'link_persyaratan'],
            ],
            's3-ujian-tertutup' => [
                'slug' => 's3-ujian-tertutup',
                'name' => 'Pendaftaran Ujian Tertutup Disertasi (S3)',
                'jenjang' => 'S3',
                'prodi' => 'Doktoral PAI',
                'icon' => 'lock',
                'desc' => 'Pendaftaran sidang ujian tertutup program doktor.',
                'fields' => ['judul', 'promotor_1', 'promotor_2', 'link_naskah', 'link_bebas_keuangan'],
            ],
            's3-ujian-terbuka' => [
                'slug' => 's3-ujian-terbuka',
                'name' => 'Pendaftaran Ujian Terbuka / Promosi Doktor',
                'jenjang' => 'S3',
                'prodi' => 'Doktoral PAI',
                'icon' => 'award',
                'desc' => 'Pendaftaran promosi doktor dan sidang terbuka disertasi.',
                'fields' => ['judul', 'promotor_1', 'promotor_2', 'link_naskah', 'link_bebas_keuangan'],
            ],
            's3-skl' => [
                'slug' => 's3-skl',
                'name' => 'Surat Keterangan Lulus (SKL) Doktoral',
                'jenjang' => 'S3',
                'prodi' => 'Doktoral PAI',
                'icon' => 'graduation-cap',
                'desc' => 'Penerbitan SKL bagi lulusan program doktoral.',
                'fields' => ['tanggal_lulus', 'link_pengesahan', 'link_foto', 'link_ktp'],
            ],
            's3-aktif-kuliah' => [
                'slug' => 's3-aktif-kuliah',
                'name' => 'Surat Keterangan Mahasiswa Aktif (Doktoral)',
                'jenjang' => 'S3',
                'prodi' => 'Doktoral PAI',
                'icon' => 'user-check',
                'desc' => 'Surat keterangan aktif studi mahasiswa program doktoral.',
                'fields' => ['semester', 'tahun_akademik', 'tempat_lahir', 'tanggal_lahir', 'alamat', 'keperluan', 'link_ktp', 'link_pembayaran', 'link_krs'],
            ],
            's3-legalisir' => [
                'slug' => 's3-legalisir',
                'name' => 'Legalisir Ijazah & Transkrip (S3)',
                'jenjang' => 'S3',
                'prodi' => 'Doktoral PAI',
                'icon' => 'stamp',
                'desc' => 'Pengesahan ijazah & transkrip alumni program doktoral.',
                'fields' => ['nomor_ijazah', 'tahun_lulus', 'jumlah_lembar', 'link_scan_ijazah'],
            ],
            's3-keterangan-maba' => [
                'slug' => 's3-keterangan-maba',
                'name' => 'Surat Keterangan Diterima Mahasiswa Baru (S3)',
                'jenjang' => 'S3',
                'prodi' => 'Doktoral PAI',
                'icon' => 'user-plus',
                'desc' => 'Surat keterangan penerimaan mahasiswa baru program doktoral (S3).',
                'fields' => ['jalur_masuk', 'gelombang_pendaftaran', 'keperluan', 'link_bukti_registrasi'],
            ],
        ];
    }

    public static function find(string $slug): ?array
    {
        return self::all()[$slug] ?? null;
    }
}
