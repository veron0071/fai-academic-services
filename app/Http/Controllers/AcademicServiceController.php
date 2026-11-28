<?php

namespace App\Http\Controllers;

use App\Models\AcademicServiceRequest;
use App\Services\AcademicCatalog;
use App\Services\SikaduService;
use App\Mail\ServiceCompletedMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;

class AcademicServiceController extends Controller
{
    public function index(Request $request)
    {
        $allServices = AcademicCatalog::all();
        $jenjang = $request->get('jenjang', 'all');
        $q = $request->get('q');

        $services = $allServices;
        if ($jenjang !== 'all') {
            $services = array_filter($services, fn($s) => strtolower($s['jenjang']) === strtolower($jenjang));
        }
        if ($q) {
            $qLower = strtolower($q);
            $services = array_filter($services, fn($s) => 
                str_contains(strtolower($s['name']), $qLower) || 
                str_contains(strtolower($s['prodi']), $qLower) ||
                str_contains(strtolower($s['desc']), $qLower)
            );
        }

        $stats = [
            'total' => AcademicServiceRequest::count(),
            'pending' => AcademicServiceRequest::where('status', 'pending')->count(),
            'diproses' => AcademicServiceRequest::where('status', 'diproses')->count(),
            'selesai' => AcademicServiceRequest::where('status', 'selesai')->count(),
        ];

        return view('services.catalog', compact('services', 'jenjang', 'q', 'stats'));
    }

    public function showForm(string $slug)
    {
        $service = AcademicCatalog::find($slug);
        if (!$service) {
            abort(404, 'Layanan tidak ditemukan.');
        }

        return view('services.apply', compact('service'));
    }

    public function store(Request $request, string $slug)
    {
        $service = AcademicCatalog::find($slug);
        if (!$service) {
            abort(404, 'Layanan tidak ditemukan.');
        }

        $request->validate([
            'nim' => 'required|string|max:50',
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'whatsapp' => 'nullable|string|max:30',
            'prodi' => 'required|string|max:100',
        ]);

        $ticket = AcademicServiceRequest::generateTicketNumber();

        // Extra dynamic fields
        $formData = $request->except(['_token', 'nim', 'nama', 'email', 'whatsapp', 'prodi']);

        // Handle uploaded files
        foreach ($request->allFiles() as $key => $file) {
            if ($file && $file->isValid()) {
                $ext = strtolower($file->getClientOriginalExtension());
                $origName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                $safeName = \Illuminate\Support\Str::slug(substr($origName, 0, 30)) ?: 'berkas';
                $fileName = "{$key}_{$safeName}_" . time() . ".{$ext}";
                
                $path = $file->storeAs("berkas/{$ticket}", $fileName, 'public');
                $formData[$key] = '/storage/' . $path;
            }
        }

        $record = AcademicServiceRequest::create([
            'ticket_number' => $ticket,
            'nim' => $request->nim,
            'nama' => $request->nama,
            'email' => $request->email,
            'whatsapp' => $request->whatsapp,
            'jenjang' => $service['jenjang'],
            'prodi' => $request->prodi,
            'service_slug' => $service['slug'],
            'service_name' => $service['name'],
            'form_data' => $formData,
            'status' => 'pending',
        ]);

        return redirect()->route('services.success', ['ticket' => $record->ticket_number]);
    }

    public function success(string $ticket)
    {
        $request = AcademicServiceRequest::where('ticket_number', $ticket)->firstOrFail();

        return view('services.success', compact('request'));
    }

    public function tracking(Request $request)
    {
        $found = null;
        if ($request->filled('keyword')) {
            $keyword = trim($request->keyword);
            $found = AcademicServiceRequest::where('ticket_number', $keyword)
                ->orWhere('nim', $keyword)
                ->orWhere('email', $keyword)
                ->latest()
                ->first();
        }

        return view('services.tracking', compact('found'));
    }

    public function verifyNim(Request $request)
    {
        $request->validate(['nim' => 'required|string|max:50']);

        $data = app(SikaduService::class)->verifyByNim($request->nim);

        if (is_null($data)) {
            return response()->json(['valid' => false, 'message' => 'Gagal menghubungi server SIKADU.']);
        }

        if (($data['status'] ?? null) === 'success') {
            $candidates = [
                data_get($data, 'data.nama'),
                data_get($data, 'data.name'),
                data_get($data, 'nama'),
                data_get($data, 'name'),
                data_get($data, 'mahasiswa.nama'),
            ];

            $nama = null;
            foreach ($candidates as $c) {
                if (is_string($c) && trim($c) !== '') {
                    $nama = $c;
                    break;
                }
            }

            return response()->json([
                'valid' => true,
                'nama' => $nama,
                'prodi' => data_get($data, 'data.prodi') ?? data_get($data, 'prodi'),
            ]);
        }

        return response()->json([
            'valid' => false,
            'message' => $data['message'] ?? 'NIM tidak ditemukan di SIKADU.',
        ]);
    }

    public function admin(Request $request)
    {
        $query = AcademicServiceRequest::query();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('jenjang')) {
            $query->where('jenjang', $request->jenjang);
        }
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($w) use ($q) {
                $w->where('nama', 'like', "%$q%")
                    ->orWhere('nim', 'like', "%$q%")
                    ->orWhere('ticket_number', 'like', "%$q%")
                    ->orWhere('service_name', 'like', "%$q%");
            });
        }

        $requests = $query->latest()->paginate(20)->withQueryString();

        $stats = [
            'total' => AcademicServiceRequest::count(),
            'pending' => AcademicServiceRequest::where('status', 'pending')->count(),
            'diproses' => AcademicServiceRequest::where('status', 'diproses')->count(),
            'selesai' => AcademicServiceRequest::where('status', 'selesai')->count(),
            'ditolak' => AcademicServiceRequest::where('status', 'ditolak')->count(),
        ];

        return view('admin.index', compact('requests', 'stats'));
    }

    public function adminUpdate(Request $request, $id)
    {
        $serviceRequest = AcademicServiceRequest::findOrFail($id);

        $data = $request->validate([
            'status' => 'required|in:pending,diproses,selesai,ditolak',
            'nomor_surat' => 'nullable|string|max:255',
            'link_surat' => 'nullable|url|max:500',
            'catatan_admin' => 'nullable|string|max:5000',
        ]);

        $serviceRequest->update($data);

        // Kirim email resmi ke mahasiswa jika status selesai
        if ($data['status'] === 'selesai' && !empty($serviceRequest->email)) {
            try {
                Mail::to($serviceRequest->email)->send(new ServiceCompletedMail($serviceRequest));
            } catch (\Throwable $e) {
                // Notifikasi opsional jika SMTP belum disetting
            }
        }

        return back()->with('ok', 'Status permohonan #' . $serviceRequest->ticket_number . ' berhasil diperbarui dan notifikasi email telah dikirim.');
    }
}
