<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class RateLimitFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Konfigurasi batas request
        $maxAttempts = isset($arguments[0]) ? (int) $arguments[0] : 5;
        $windowSeconds = isset($arguments[1]) ? (int) $arguments[1] : 60;

        $maxAttempts = max(1, $maxAttempts);
        $windowSeconds = max(1, $windowSeconds);

        // Log untuk diagnosis
        log_message('debug', 'RateLimitFilter dijalankan.');

        // Ambil layanan cache
        $cache = service('cache');

        // Identifikasi pengguna berdasarkan IP
        $ip = $request->getIPAddress();
        $key = 'rate_limit_login_' . hash('sha256', $ip);

        $now = time();

        // Ambil data percobaan sebelumnya
        $attempts = $cache->get($key);

        if (!is_array($attempts)) {
            $attempts = [];
        }

        // Hanya pertahankan percobaan dalam jangka waktu yang ditentukan
        $attempts = array_filter(
            $attempts,
            static function ($timestamp) use ($now, $windowSeconds) {
                return is_numeric($timestamp)
                    && $timestamp > ($now - $windowSeconds);
            }
        );

        // Periksa apakah batas request telah tercapai
        if (count($attempts) >= $maxAttempts) {
            log_message(
                'warning',
                'Rate limit login tercapai untuk IP hash: ' . hash('sha256', $ip)
            );

            return service('response')
                ->setStatusCode(429)
                ->setJSON([
                    'status'  => false,
                    'message' => 'Terlalu banyak percobaan login. Silakan coba kembali nanti.'
                ]);
        }

        // Catat request saat ini
        $attempts[] = $now;

        // Simpan hitungan request ke cache
        $saved = $cache->save($key, array_values($attempts), $windowSeconds);

        // Log diagnosis
        log_message(
            'debug',
            'Rate limit request tercatat: ' . count($attempts)
        );

        if ($saved === false) {
            log_message('error', 'Gagal menyimpan data rate limit ke cache.');
        }

        return null;
    }

    public function after(
        RequestInterface $request,
        ResponseInterface $response,
        $arguments = null
    ) {
        return $response;
    }
}
