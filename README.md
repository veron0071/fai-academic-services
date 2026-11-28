# FAI UNWAHAS Academic Services Portal

Sistem Portal Pelayanan Akademik Terpadu Fakultas Agama Islam (FAI) Universitas Wahid Hasyim Semarang.

## Fitur Utama
- **Katalog Layanan Terpadu (S1, S2, & S3):** 28 jenis layanan akademik lengkap (Pengajuan Judul, SK Pembimbing, Ujian Proposal/Sempro, Munaqosyah/Sidang, Izin Penelitian, SKL, Keterangan Aktif Kuliah, Legalisir, Keterangan MABA).
- **Integrasi SIKADU API UNWAHAS:** Validasi otomatis NIM mahasiswa untuk mengambil Nama Lengkap & Program Studi secara real-time.
- **Direct File Upload:** Mahasiswa dapat mengunggah dokumen persyaratan (PDF, JPG, PNG, DOCX) langsung dari perangkat tanpa repot setting izin Google Drive.
- **Sistem Pelacakan Tiket (Real-time Tracking):** Mahasiswa dapat memantau status permohonan secara mandiri menggunakan nomor tiket atau NIM.
- **Panel Staf / Admin FAI:** Verifikasi berkas, perubahan status permohonan, input nomor surat resmi, dan pengunggahan berkas hasil layanan.
- **Notifikasi Email:** Notifikasi otomatis ke email mahasiswa saat surat atau SK resmi telah selesai diterbitkan.

## Persyaratan Sistem
- PHP >= 8.2
- Composer
- SQLite / MySQL
- Laragon / Nginx / Apache

## Instalasi & Setup Lokal
```bash
# 1. Clone repository
git clone <repository_url>
cd fai-academic-services

# 2. Install dependensi
composer install

# 3. Salin file environment
cp .env.example .env

# 4. Generate Application Key
php artisan key:generate

# 5. Link storage untuk berkas upload
php artisan storage:link

# 6. Jalankan migrasi dan seeder
php artisan migrate --seed

# 7. Jalankan server lokal
php artisan serve --port=8020
```

## Akun Default Admin Staf FAI
- **URL Admin:** `http://localhost:8020/admin`
- **Email:** `admin@fai.unwahas.ac.id`
- **Password:** `admin123`
