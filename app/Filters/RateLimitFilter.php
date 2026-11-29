<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class RateLimitFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // LOG untuk memastikan filter benar-benar dijalankan
        log_message('error', 'RATE LIMIT FILTER AKTIF');

        // Batas percobaan dan waktu
        $maxAttempts = isset($arguments[0]) ? (int) $arguments[0] : 5;
        $windowSeconds = isset($arguments[1]) ? (int) $arguments[1] : 60;

        $maxAttempts = max(1, $maxAttempts);
        $windowSeconds = max(1, $windowSeconds);

        // Menggunakan cache CI4
        $cache = service('cache');

        // Mengambil IP pengguna
        $ip = $request->getIPAddress();

        // Key cache berdasarkan IP
        $key = 'rate_limit_login_' . hash('sha256', $ip);

        $now = time();

        // Mengambil data percobaan sebelumnya
        $attempts = $cache->get($key);

        if (!is_array($attempts)) {
            $attempts = [];
        }

        // Hapus percobaan yang sudah melewati jendela waktu
        $attempts = array_filter(
            $attempts,
            static fn ($timestamp) => $timestamp > ($now - $windowSeconds)
        );

        // Jika batas percobaan sudah tercapai
        if (count($attempts) >= $maxAttempts) {
            log_message('error', 'RATE LIMIT TERCAPAI');

            return service('response')
                ->setStatusCode(429)
                ->setJSON([
                    'status'  => false,
                    'message' => 'Terlalu banyak percobaan login. Silakan coba kembali nanti.'
                ]);
        }

        // Catat percobaan request
        $attempts[] = $now;

        // Simpan ke cache
        $cache->save($key, $attempts, $windowSeconds);

        log_message('error', 'RATE LIMIT: PERCOBAAN TERCATAT = ' . count($attempts));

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
