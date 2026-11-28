<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcademicServiceRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_number',
        'nim',
        'nama',
        'email',
        'whatsapp',
        'jenjang',
        'prodi',
        'service_slug',
        'service_name',
        'form_data',
        'status',
        'nomor_surat',
        'link_surat',
        'catatan_admin',
    ];

    protected $casts = [
        'form_data' => 'array',
    ];

    public static function generateTicketNumber(): string
    {
        $year = date('Y');
        $random = strtoupper(bin2hex(random_bytes(2)));
        $count = self::whereYear('created_at', $year)->count() + 1;
        
        return sprintf("FAI-%s-%04d-%s", $year, $count, $random);
    }
}
