<?php

namespace Database\Seeders;

use App\Models\AcademicServiceRequest;
use Illuminate\Database\Seeder;

class AcademicServiceRequestSeeder extends Seeder
{
    public function run(): void
    {
        AcademicServiceRequest::firstOrCreate(
            ['ticket_number' => 'FAI-2026-0001-A1B2'],
            [
                'nim' => '211010001',
                'nama' => 'Ahmad Fauzi',
                'email' => 'ahmad.fauzi@unwahas.ac.id',
                'whatsapp' => '081234567890',
                'jenjang' => 'S1',
                'prodi' => 'Pendidikan Agama Islam (PAI)',
                'service_slug' => 's1-izin-penelitian',
                'service_name' => 'Surat Permohonan Izin Penelitian (S1)',
                'form_data' => [
                    'nama_instansi' => 'MAN 1 Kota Semarang',
                    'tujuan_surat' => 'Kepala Madrasah',
                    'judul' => 'Implementasi Metode Pembelajaran Fiqih Berbasis Digital',
                    'tanggal_mulai' => '2026-12-01',
                    'tanggal_selesai' => '2026-12-31',
                    'link_berkas' => 'https://drive.google.com/sample-proposal',
                ],
                'status' => 'selesai',
                'nomor_surat' => '045/FAI-UNWAHAS/B/XI/2026',
                'link_surat' => 'https://dev2.unwahas.ac.id/sample-surat-izin.pdf',
                'catatan_admin' => 'Surat permohonan izin penelitian telah selesai ditandatangani Dekan FAI. Silakan unduh berkas PDF resmi di bawah ini atau bawa berkas ini ke instansi tujuan.',
            ]
        );

        AcademicServiceRequest::firstOrCreate(
            ['ticket_number' => 'FAI-2026-0002-C3D4'],
            [
                'nim' => '222020015',
                'nama' => 'Siti Nurhaliza',
                'email' => 'siti.nurhaliza@unwahas.ac.id',
                'whatsapp' => '085712345678',
                'jenjang' => 'S2',
                'prodi' => 'Magister Pendidikan Agama Islam',
                'service_slug' => 's2-judul-pai',
                'service_name' => 'Pengajuan Judul Tesis (Magister PAI)',
                'form_data' => [
                    'judul' => 'Model Manajemen Mutu Kurikulum Pendidikan Agama Islam di Era Transformasi Digital',
                    'latar_belakang' => 'Kajian mendalam tentang adaptasi kurikulum PAI pada madrasah unggulan di Jawa Tengah.',
                    'link_berkas' => 'https://drive.google.com/sample-tesis',
                ],
                'status' => 'pending',
            ]
        );
    }
}
