<?php

namespace App\Controllers\Api;

use CodeIgniter\Controller;

class AuthApi extends Controller
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    /**
     * LOGIN API ADMIN
     */
    public function login()
    {
        // =========================================
        // 1. AMBIL DATA POST FORM
        // =========================================
        $data = $this->request->getPost();

        // =========================================
        // 2. FALLBACK: BACA JSON
        // =========================================
        if (empty($data)) {
            $data = $this->request->getJSON(true) ?? [];
        }

        // =========================================
        // 3. FALLBACK: BACA RAW BODY FORM
        // =========================================
        if (empty($data)) {
            $rawBody = $this->request->getBody();

            if (!empty($rawBody)) {
                parse_str($rawBody, $data);
            }
        }

        // Pastikan data berbentuk array
        if (!is_array($data)) {
            $data = [];
        }

        // =========================================
        // 4. AMBIL USERNAME/EMAIL DAN PASSWORD
        // =========================================
        $identifier = trim((string) ($data['username'] ?? $data['email'] ?? ''));
        $password   = (string) ($data['password'] ?? '');

        // =========================================
        // 5. VALIDASI INPUT
        // =========================================
        if ($identifier === '' || $password === '') {
            return $this->response
                ->setStatusCode(400)
                ->setJSON([
                    'status'  => false,
                    'message' => 'Username/email dan password wajib diisi.'
                ]);
        }

        // =========================================
        // 6. CARI ADMIN BERDASARKAN USERNAME/EMAIL
        // =========================================
        try {
            $admin = $this->db->table('admin')
                ->groupStart()
                    ->where('username', $identifier)
                    ->orWhere('email', $identifier)
                ->groupEnd()
                ->get()
                ->getRowArray();
        } catch (\Throwable $e) {
            log_message('error', 'Kesalahan query login API: ' . $e->getMessage());

            return $this->response
                ->setStatusCode(500)
                ->setJSON([
                    'status'  => false,
                    'message' => 'Terjadi kesalahan pada server.'
                ]);
        }

        // =========================================
        // 7. VALIDASI AKUN DAN PASSWORD
        // =========================================
        if (
            !$admin ||
            !isset($admin['is_active']) ||
            !$admin['is_active'] ||
            !isset($admin['password']) ||
            !password_verify($password, $admin['password'])
        ) {
            return $this->response
                ->setStatusCode(401)
                ->setJSON([
                    'status'  => false,
                    'message' => 'Username/email atau password tidak sesuai.'
                ]);
        }

        // =========================================
        // 8. GENERATE TOKEN ACAK
        // =========================================
        try {
            $token = bin2hex(random_bytes(32));
        } catch (\Throwable $e) {
            log_message('error', 'Gagal menghasilkan token API: ' . $e->getMessage());

            return $this->response
                ->setStatusCode(500)
                ->setJSON([
                    'status'  => false,
                    'message' => 'Gagal menghasilkan token autentikasi.'
                ]);
        }

        // =========================================
        // 9. HASH TOKEN
        // =========================================
        $tokenHash = hash('sha256', $token);

        // =========================================
        // 10. MASA BERLAKU TOKEN 24 JAM
        // =========================================
        $expiresAt = date('Y-m-d H:i:s', time() + (24 * 60 * 60));

        // =========================================
        // 11. SIMPAN TOKEN KE DATABASE
        // =========================================
        try {
            $saved = $this->db->table('api_tokens')->insert([
                'id_admin'   => $admin['id_admin'],
                'token_hash' => $tokenHash,
                'token_name' => 'API Login',
                'expires_at' => $expiresAt
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Gagal menyimpan token API: ' . $e->getMessage());

            return $this->response
                ->setStatusCode(500)
                ->setJSON([
                    'status'  => false,
                    'message' => 'Gagal menyimpan token autentikasi.'
                ]);
        }

        // =========================================
        // 12. VALIDASI PENYIMPANAN TOKEN
        // =========================================
        if (!$saved) {
            return $this->response
                ->setStatusCode(500)
                ->setJSON([
                    'status'  => false,
                    'message' => 'Gagal membuat token autentikasi.'
                ]);
        }

        // =========================================
        // 13. LOGIN BERHASIL
        // =========================================
        return $this->response
            ->setStatusCode(200)
            ->setJSON([
                'status'     => true,
                'message'    => 'Login API berhasil.',
                'token'      => $token,
                'token_type' => 'Bearer',
                'expires_at' => $expiresAt,
                'user'       => [
                    'id_admin'   => $admin['id_admin'],
                    'nama_admin' => $admin['nama_admin'],
                    'username'   => $admin['username'],
                    'email'      => $admin['email'],
                    'role'       => $admin['role']
                ]
            ]);
    }

    /**
     * VERIFIKASI TOKEN
     * Dilindungi filter apiToken
     */
    public function verify()
    {
        return $this->response
            ->setStatusCode(200)
            ->setJSON([
                'status'  => true,
                'message' => 'Token valid. Anda berhasil mengakses API yang dilindungi.'
            ]);
    }
}