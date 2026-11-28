<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class SikaduService
{
    protected string $baseUrl;
    protected string $apiKey;

    public function __construct()
    {
        $this->baseUrl = rtrim((string) env('SIKADU_BASE_URL', 'https://sikadu2.unwahas.ac.id'), '/');
        $this->apiKey = (string) env('SIKADU_API_KEY', '');
    }

    public function verifyByNim(string $nim): ?array
    {
        $cacheKey = 'sikadu:nim:' . md5($nim);

        return Cache::remember($cacheKey, 600, function () use ($nim) {
            try {
                $response = Http::timeout(8)
                    ->withHeader('X-API-Key', $this->apiKey)
                    ->get("{$this->baseUrl}/api/mahasiswa/nim/" . urlencode($nim));

                return $response->json();
            } catch (\Throwable $e) {
                return null;
            }
        });
    }
}
