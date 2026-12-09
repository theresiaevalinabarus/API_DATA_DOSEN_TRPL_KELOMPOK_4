<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use Config\Database;
use Throwable;

class AuthApi extends BaseController
{
    /**
     * Response JSON seragam.
     */
    private function jsonResponse(
        bool $status,
        string $message,
        int $httpCode = 200,
        array $extra = []
    ) {
        return $this->response
            ->setStatusCode($httpCode)
            ->setJSON(array_merge([
                'status'  => $status,
                'message' => $message
            ], $extra));
    }

    /**
     * LOGIN API
     * POST /api/auth/login
     */
    public function login()
    {
        try {
            // 1. Ambil data form.
            $data = $this->request->getPost() ?? [];

            // 2. Jika kosong, baca JSON.
            if (empty($data)) {
                $json = $this->request->getJSON(true);

                if (is_array($json)) {
                    $data = $json;
                }
            }

            // 3. Jika masih kosong, baca raw body.
            if (empty($data)) {
                $body = $this->request->getBody();

                if (!empty($body)) {
                    parse_str($body, $parsedData);

                    if (is_array($parsedData)) {
                        $data = $parsedData;
                    }
                }
            }

            // 4. Ambil username/email dan password.
            $identifier = trim((string) (
                $data['username'] ?? $data['email'] ?? ''
            ));

            $password = (string) ($data['password'] ?? '');

            // 5. Validasi input.
            if ($identifier === '' || $password === '') {
                return $this->jsonResponse(
                    false,
                    'Username/email dan password wajib diisi.',
                    400
                );
            }

            // 6. Koneksi database.
            $db = Database::connect();

            // 7. Cari admin.
            $admin = $db->table('admin')
                ->groupStart()
                    ->where('username', $identifier)
                    ->orWhere('email', $identifier)
                ->groupEnd()
                ->get()
                ->getRowArray();

            // 8. Validasi akun dan password.
            if (
                !$admin ||
                !isset($admin['password']) ||
                !password_verify($password, $admin['password'])
            ) {
                return $this->jsonResponse(
                    false,
                    'Username/email atau password salah.',
                    401
                );
            }

            // 9. Validasi status akun.
            if (
                isset($admin['status']) &&
                strtolower(trim((string) $admin['status'])) !== 'aktif'
            ) {
                return $this->jsonResponse(
                    false,
                    'Akun tidak aktif.',
                    403
                );
            }

            // 10. Buat token acak permanen.
            $token = bin2hex(random_bytes(32));

            // Simpan hash, bukan token asli.
            $tokenHash = hash('sha256', $token);

            // 11. Simpan token ke database.
            // NULL berarti tidak memiliki tanggal kedaluwarsa.
            $insert = $db->table('api_tokens')->insert([
                'id_admin'   => $admin['id_admin'],
                'token_hash' => $tokenHash,
                'token_name' => 'API Login',
                'expires_at' => null
            ]);

            if (!$insert) {
                log_message(
                    'error',
                    'AuthApi: Gagal menyimpan token API.'
                );

                return $this->jsonResponse(
                    false,
                    'Gagal menyimpan token ke database.',
                    500
                );
            }

            // 12. Login berhasil.
            return $this->jsonResponse(
                true,
                'Login berhasil. Token berlaku sampai dicabut admin.',
                200,
                [
                    'token'      => $token,
                    'token_type' => 'Bearer',
                    'expires_at' => null,
                    'user'       => [
                        'id_admin'   => $admin['id_admin'],
                        'nama_admin' => $admin['nama_admin'] ?? null,
                        'username'   => $admin['username'] ?? null,
                        'email'      => $admin['email'] ?? null,
                        'role'       => $admin['role'] ?? 'admin'
                    ]
                ]
            );

        } catch (Throwable $e) {

            // Detail teknis hanya masuk log server.
            log_message(
                'error',
                'AuthApi Login Error: {message} pada {file}:{line}',
                [
                    'message' => $e->getMessage(),
                    'file'    => $e->getFile(),
                    'line'    => $e->getLine()
                ]
            );

            return $this->jsonResponse(
                false,
                'Terjadi kesalahan pada proses login. Periksa log server.',
                500
            );
        }
    }

    /**
     * VERIFIKASI TOKEN
     * GET /api/auth/verify
     *
     * Token diperiksa oleh ApiTokenFilter.
     */
    public function verify()
    {
        return $this->jsonResponse(
            true,
            'Token valid dan masih aktif.',
            200
        );
    }
}