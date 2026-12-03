<?php

namespace App\Libraries;

class MatkulApiClient
{
    /**
     * Base URL API Mata Kuliah Kelompok 3.
     */
    private string $baseUrl = 'https://api-matkul-trpl.rakashahdy.workers.dev/api/';

    /**
     * Mengambil seluruh data mata kuliah dari API Kelompok 3.
     */
    public function getMataKuliah(): array
    {
        $url = $this->baseUrl . 'matkul';

        // Inisialisasi cURL
        $ch = curl_init($url);

        // Pengaturan request API
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPGET => true,

            CURLOPT_HTTPHEADER => [
                'Accept: application/json',
                'User-Agent: TRPL-API-Explorer/1.0'
            ],

            CURLOPT_CONNECTTIMEOUT => 12,
            CURLOPT_TIMEOUT => 30,

            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS => 3,

            // Verifikasi SSL tetap aktif
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2,

            CURLOPT_FAILONERROR => false
        ]);

        // Eksekusi request
        $res = curl_exec($ch);

        // Mengambil informasi request
        $curlError = curl_error($ch);
        $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);

        curl_close($ch);

        // Jika koneksi gagal
        if ($res === false) {
            return [
                'status' => false,
                'total' => 0,
                'data' => [],
                'message' => 'Gagal menghubungi API Mata Kuliah: ' . $curlError,
                'http_status' => $httpCode ?: 502
            ];
        }

        // Mengubah respons JSON menjadi array
        $data = json_decode($res, true);

        // Jika respons bukan JSON valid
        if (!is_array($data)) {
            return [
                'status' => false,
                'total' => 0,
                'data' => [],
                'message' => 'Respons API Mata Kuliah bukan JSON yang valid',
                'http_status' => $httpCode
            ];
        }

        // Menyeragamkan struktur respons API
        return [
            'status' => $data['status'] ?? false,
            'total' => $data['total'] ?? count($data['data'] ?? []),
            'data' => $data['data'] ?? [],
            'message' => $data['message'] ?? 'Respons API diterima',
            'http_status' => $httpCode
        ];
    }
}
