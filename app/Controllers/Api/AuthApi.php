<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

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

        // 4. DIAGNOSIS SEMENTARA
        // Tidak menampilkan nilai password maupun token.
        return $this->response->setJSON([
            'debug_content_type' => $this->request->getHeaderLine('Content-Type'),
            'debug_post_keys' => array_keys($this->request->getPost() ?? []),
            'debug_json_keys' => array_keys($this->request->getJSON(true) ?? []),
            'debug_body_length' => strlen($this->request->getBody()),
            'debug_data_keys' => array_keys(is_array($data) ? $data : [])
        ])->setStatusCode(200);

        /*
         * LOGIN NORMAL AKAN DILANJUTKAN SETELAH DIAGNOSIS.
         * Bagian di bawah ini sengaja belum dijalankan sementara.
         */

        $identifier = trim((string) ($data['username'] ?? $data['email'] ?? ''));
        $password = (string) ($data['password'] ?? '');

        if ($identifier === '' || $password === '') {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Username/email dan password wajib diisi.'
            ])->setStatusCode(400);
        }

        $db = \Config\Database::connect();

        $admin = $db->table('admin')
            ->groupStart()
                ->where('username', $identifier)
                ->orWhere('email', $identifier)
            ->groupEnd()
            ->get()
            ->getRowArray();

        if (!$admin || !password_verify($password, $admin['password'])) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Username/email atau password salah.'
            ])->setStatusCode(401);
        }

        // Generate token
        $token = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $token);

        $expiresAt = date('Y-m-d H:i:s', time() + 86400);

        $db->table('api_tokens')->insert([
            'id_admin'   => $admin['id_admin'],
            'token_hash' => $tokenHash,
            'token_name' => 'API Login',
            'expires_at' => $expiresAt
        ]);

        return $this->response->setJSON([
            'status'     => true,
            'message'    => 'Login berhasil.',
            'token'      => $token,
            'token_type'  => 'Bearer',
            'expires_at'  => $expiresAt,
            'user'       => [
                'id_admin'   => $admin['id_admin'],
                'nama_admin' => $admin['nama_admin'],
                'username'   => $admin['username'],
                'email'      => $admin['email'],
                'role'       => $admin['role']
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
