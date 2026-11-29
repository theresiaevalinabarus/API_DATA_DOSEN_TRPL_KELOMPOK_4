<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;

class AuthApi extends BaseController
{
    public function login()
    {
        // 1. Ambil data dari form POST
        $data = $this->request->getPost() ?? [];

        // 2. Jika kosong, coba baca JSON
        if (empty($data)) {
            $json = $this->request->getJSON(true);

            if (is_array($json)) {
                $data = $json;
            }
        }

        // 3. Jika masih kosong, baca raw body
        if (empty($data)) {
            $body = $this->request->getBody();

            if (!empty($body)) {
                parse_str($body, $parsedData);

                if (is_array($parsedData)) {
                    $data = $parsedData;
                }
            }
        }

        // 4. Ambil username/email dan password
        $identifier = trim((string) ($data['username'] ?? $data['email'] ?? ''));
        $password   = (string) ($data['password'] ?? '');

        // 5. Validasi input
        if ($identifier === '' || $password === '') {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Username/email dan password wajib diisi.'
            ])->setStatusCode(400);
        }

        // 6. Koneksi database
        $db = \Config\Database::connect();

        // 7. Cari admin berdasarkan username atau email
        $admin = $db->table('admin')
            ->groupStart()
                ->where('username', $identifier)
                ->orWhere('email', $identifier)
            ->groupEnd()
            ->get()
            ->getRowArray();

        // 8. Validasi akun dan password
        if (!$admin || !password_verify($password, $admin['password'])) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Username/email atau password salah.'
            ])->setStatusCode(401);
        }

        // 9. Validasi status akun
        if (isset($admin['status']) && $admin['status'] !== 'aktif') {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Akun tidak aktif.'
            ])->setStatusCode(403);
        }

        // 10. Generate token
        $token      = bin2hex(random_bytes(32));
        $tokenHash  = hash('sha256', $token);
        $expiresAt  = date('Y-m-d H:i:s', time() + 86400);

        // 11. Simpan hash token ke database
        $insert = $db->table('api_tokens')->insert([
            'id_admin'   => $admin['id_admin'],
            'token_hash' => $tokenHash,
            'token_name' => 'API Login',
            'expires_at' => $expiresAt
        ]);

        // 12. Periksa apakah token berhasil disimpan
        if (!$insert) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Gagal menyimpan token.'
            ])->setStatusCode(500);
        }

        // 13. Login berhasil
        return $this->response->setJSON([
            'status'     => true,
            'message'    => 'Login berhasil.',
            'token'      => $token,
            'token_type' => 'Bearer',
            'expires_at' => $expiresAt,
            'user'       => [
                'id_admin'   => $admin['id_admin'],
                'nama_admin' => $admin['nama_admin'],
                'username'   => $admin['username'],
                'email'      => $admin['email'],
                'role'       => $admin['role'] ?? 'admin'
            ]
        ])->setStatusCode(200);
    }

    public function verify()
    {
        return $this->response->setJSON([
            'status'  => true,
            'message' => 'Token valid.'
        ])->setStatusCode(200);
    }
}
