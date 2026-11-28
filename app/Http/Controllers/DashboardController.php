<?php

namespace App\Http\Controllers;

use App\Models\AcademicServiceRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $requests = $user->requests()->latest()->take(5)->get();

        return view('dashboard', [
            'user' => $user,
            'requests' => $requests,
            'services' => [
                ['name' => 'Surat Keterangan Aktif Kuliah', 'icon' => 'fa-user', 'route' => 'services'],
                ['name' => 'Surat Izin Penelitian', 'icon' => 'fa-pen', 'route' => 'izin-penelitian'],
                ['name' => 'SK Pembimbing', 'icon' => 'fa-book', 'route' => 'services'],
                ['name' => 'SKL (Lulus)', 'icon' => 'fa-graduation-cap', 'route' => 'services'],
                ['name' => 'Legalisir Ijazah', 'icon' => 'fa-file-contract', 'route' => 'services'],
            ],
        ]);
    }

    public function services()
    {
        $user = Auth::user();
        $requests = $user->requests()->latest()->take(5)->get();

        return view('services.index', [
            'user' => $user,
            'requests' => $requests,
            'services' => [
                ['name' => 'Surat Keterangan Aktif Kuliah', 'icon' => 'fa-user', 'route' => 'services'],
                ['name' => 'Surat Izin Penelitian', 'icon' => 'fa-pen', 'route' => 'izin-penelitian'],
                ['name' => 'SK Pembimbing', 'icon' => 'fa-book', 'route' => 'services'],
                ['name' => 'SKL (Lulus)', 'icon' => 'fa-graduation-cap', 'route' => 'services'],
                ['name' => 'Legalisir Ijazah', 'icon' => 'fa-file-contract', 'route' => 'services'],
            ],
        ]);
    }

    public function status()
    {
        $user = Auth::user();
        $requests = $user->requests()->latest()->get();

        return view('status.index', compact('user', 'requests'));
    }

    public function izinPenelitian()
    {
        return view('services.izin-penelitian');
    }

    public function submitIzinPenelitian(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required',
            'nim' => 'required',
            'prodi' => 'required',
            'tahun_ajaran' => 'required',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date',
            'tujuan_penelitian' => 'required',
        ]);

        $user = Auth::user();

        AcademicServiceRequest::create([
            'user_id' => $user->id,
            'service_type' => 'izin_penelitian',
            'form_data' => $request->only([
                'nama_lengkap',
                'nim',
                'prodi',
                'tahun_ajaran',
                'tanggal_mulai',
                'tanggal_selesai',
                'tujuan_penelitian',
            ]),
            'status' => 'pending',
        ]);

        return redirect()->route('status-layanan')->with('success', 'Permohonan izin penelitian berhasil diajukan!');
    }
}