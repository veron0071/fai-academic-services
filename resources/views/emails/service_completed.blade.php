<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Layanan Akademik FAI UNWAHAS</title>
</head>
<body style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #f8fafc; color: #1e293b; margin: 0; padding: 24px 16px;">
    
    <table align="center" border="0" cellpadding="0" cellspacing="0" width="100%" style="max-width: 600px; background-color: #ffffff; border-radius: 16px; overflow: hidden; border: 1px solid #e2e8f0; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
        
        <!-- Header -->
        <tr>
            <td style="background: linear-gradient(135deg, #15803d, #115e59); padding: 32px 24px; text-align: center; color: #ffffff;">
                <h2 style="margin: 0; font-size: 20px; font-weight: 800; letter-spacing: -0.5px;">Fakultas Agama Islam UNWAHAS</h2>
                <p style="margin: 6px 0 0; font-size: 13px; color: #dcfce7; font-weight: 500;">Sistem Pelayanan Akademik Mandiri Mahasiswa</p>
            </td>
        </tr>

        <!-- Main Body -->
        <tr>
            <td style="padding: 32px 24px;">
                <p style="margin: 0 0 16px; font-size: 15px; color: #334155;">
                    Assalamu’alaikum Wr. Wb.,
                </p>
                <p style="margin: 0 0 20px; font-size: 15px; line-height: 1.6; color: #334155;">
                    Halo Sdr/i <strong>{{ $serviceRequest->nama }}</strong> (NIM: {{ $serviceRequest->nim }}),<br>
                    Permohonan layanan akademik Anda telah <strong style="color: #15803d;">SELESAI DIPROSES</strong> oleh bagian administrasi akademik Fakultas Agama Islam UNWAHAS.
                </p>

                <!-- Information Table -->
                <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f8fafc; border-radius: 12px; border: 1px solid #e2e8f0; margin-bottom: 24px;">
                    <tr>
                        <td style="padding: 12px 16px; border-bottom: 1px solid #e2e8f0; font-size: 13px; color: #64748b; width: 38%;">Nomor Tiket</td>
                        <td style="padding: 12px 16px; border-bottom: 1px solid #e2e8f0; font-size: 13px; font-weight: 700; font-family: monospace; color: #15803d;">{{ $serviceRequest->ticket_number }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 12px 16px; border-bottom: 1px solid #e2e8f0; font-size: 13px; color: #64748b;">Jenis Layanan</td>
                        <td style="padding: 12px 16px; border-bottom: 1px solid #e2e8f0; font-size: 13px; font-weight: 700; color: #1e293b;">{{ $serviceRequest->service_name }}</td>
                    </tr>
                    <tr>
                        <td style="padding: 12px 16px; border-bottom: 1px solid #e2e8f0; font-size: 13px; color: #64748b;">Program Studi</td>
                        <td style="padding: 12px 16px; border-bottom: 1px solid #e2e8f0; font-size: 13px; font-weight: 600; color: #1e293b;">{{ $serviceRequest->jenjang }} &bull; {{ $serviceRequest->prodi }}</td>
                    </tr>
                    @if($serviceRequest->nomor_surat)
                    <tr>
                        <td style="padding: 12px 16px; font-size: 13px; color: #64748b;">Nomor Surat Resmi</td>
                        <td style="padding: 12px 16px; font-size: 13px; font-weight: 700; font-family: monospace; color: #0f172a;">{{ $serviceRequest->nomor_surat }}</td>
                    </tr>
                    @endif
                </table>

                <!-- Catatan Admin -->
                @if($serviceRequest->catatan_admin)
                <div style="background-color: #eff6ff; border-left: 4px solid #3b82f6; padding: 14px 16px; border-radius: 8px; margin-bottom: 24px;">
                    <strong style="display: block; font-size: 12px; text-transform: uppercase; color: #1e40af; margin-bottom: 4px;">Pesan / Catatan Staf FAI:</strong>
                    <p style="margin: 0; font-size: 13px; line-height: 1.5; color: #1e3a8a; white-space: pre-line;">{{ $serviceRequest->catatan_admin }}</p>
                </div>
                @endif

                <!-- Call to Action Button -->
                @if($serviceRequest->link_surat)
                <div style="text-align: center; margin: 30px 0 24px;">
                    <a href="{{ $serviceRequest->link_surat }}" target="_blank" style="display: inline-block; background-color: #15803d; color: #ffffff; font-weight: 700; font-size: 14px; text-decoration: none; padding: 14px 28px; border-radius: 12px; box-shadow: 0 4px 10px rgba(21, 128, 61, 0.3);">
                        &darr; Unduh Berkas / Surat Resmi (PDF)
                    </a>
                </div>
                @else
                <div style="text-align: center; margin: 24px 0;">
                    <a href="{{ url('/lacak?keyword=' . urlencode($serviceRequest->ticket_number)) }}" target="_blank" style="display: inline-block; background-color: #15803d; color: #ffffff; font-weight: 700; font-size: 14px; text-decoration: none; padding: 12px 24px; border-radius: 10px;">
                        Lihat Status di Portal FAI
                    </a>
                </div>
                @endif

                <p style="margin: 24px 0 0; font-size: 13px; line-height: 1.5; color: #64748b;">
                    Simpan email ini sebagai bukti pengajuan Anda. Apabila dokumen memerlukan stempel fisik atau cap basah asli, silakan tunjukkan nomor tiket ini ke Bagian Tata Usaha (TU) FAI UNWAHAS.
                </p>
                <p style="margin: 16px 0 0; font-size: 13px; color: #334155;">
                    Wassalamu’alaikum Wr. Wb.,<br>
                    <strong>Bagian Administrasi Akademik FAI UNWAHAS</strong>
                </p>
            </td>
        </tr>

        <!-- Footer -->
        <tr>
            <td style="background-color: #f1f5f9; padding: 20px 24px; text-align: center; font-size: 11px; color: #64748b; border-top: 1px solid #e2e8f0;">
                <p style="margin: 0 0 4px;">Fakultas Agama Islam &bull; Universitas Wahid Hasyim Semarang</p>
                <p style="margin: 0;">Jl. Menoreh Tengah X No. 22 Sampangan, Gajahmungkur, Semarang</p>
            </td>
        </tr>

    </table>

</body>
</html>
