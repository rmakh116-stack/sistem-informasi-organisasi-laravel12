<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FonnteService
{
    /**
     * Kirim Pesan WhatsApp via Fonnte API.
     */
    public static function send($target, $message)
    {
        try {
            $token = config('services.fonnte.token');

            if (empty($token)) {
                Log::error('Fonnte Token kosong. Pastikan FONNTE_TOKEN diset di .env.');
                return ['status' => false, 'reason' => 'Token Fonnte belum diseting.'];
            }

            $response = Http::withHeaders([
                'Authorization' => $token,
            ])
            ->withOptions(self::curlOptions())
            ->post('https://api.fonnte.com/send', [
                'target' => $target,
                'message' => $message,
                'countryCode' => '62',
            ]);

            Log::info('Fonnte Send Response: ' . $response->body());

            return $response->json();
        } catch (\Exception $e) {
            Log::error('Fonnte Service Error: ' . $e->getMessage());
            return ['status' => false, 'reason' => $e->getMessage()];
        }
    }

    /**
     * Ambil Daftar Grup WhatsApp.
     */
    public static function fetchGroups()
    {
        try {
            $token = config('services.fonnte.token');

            if (empty($token)) {
                Log::error('Fonnte Token kosong untuk fetch groups.');
                return ['status' => false, 'reason' => 'Token Fonnte belum diseting.'];
            }

            $response = Http::withHeaders([
                'Authorization' => $token,
            ])
            ->withOptions(self::curlOptions())
            ->post('https://api.fonnte.com/fetch-group');

            Log::info('Fonnte Group Response: ' . $response->body());

            return $response->json();
        } catch (\Exception $e) {
            Log::error('Fonnte Group Error: ' . $e->getMessage());
            return ['status' => false, 'reason' => $e->getMessage()];
        }
    }

    /**
     * Resolve cURL SSL options.
     * Pada Windows/XAMPP, sering terjadi error SSL karena cacert tidak ditemukan.
     * Method ini mencari file CA bundle yang tersedia.
     */
    private static function curlOptions(): array
    {
        // Cari CA bundle dari beberapa lokasi umum
        $caBundlePaths = [
            ini_get('curl.cainfo'),
            ini_get('openssl.cafile'),
            'C:\\xampp\\apache\\bin\\curl-ca-bundle.crt',
            'C:\\xampp\\php\\extras\\ssl\\cacert.pem',
            'C:\\xampp\\phpMyAdmin\\vendor\\composer\\ca-bundle\\res\\cacert.pem',
            'C:\\xampp\\perl\\vendor\\lib\\Mozilla\\CA\\cacert.pem',
        ];

        foreach ($caBundlePaths as $path) {
            if (!empty($path) && file_exists($path)) {
                return ['verify' => $path];
            }
        }

        // Jika tidak ada CA bundle ditemukan sama sekali, log warning
        // dan tetap coba tanpa custom verify (gunakan default sistem)
        Log::warning('FonnteService: Tidak ditemukan CA bundle. Menggunakan default sistem.');
        return [];
    }
}
