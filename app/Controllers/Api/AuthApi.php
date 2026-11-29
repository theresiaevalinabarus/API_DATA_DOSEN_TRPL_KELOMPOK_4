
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
     * Login API Admin
     */
    public function login()
    {
        // Ambil data dari form
        $data = $this->request->getPost();

        // Jika form tidak terbaca, coba JSON
        if (empty($data)) {
            $data = $this->request->getJSON(true) ?? [];
        }

        // Ambil username/email dan password
        $identifier = trim((string) ($data['username'] ?? $data['email'] ?? ''));
        $password   = (string) ($data['password'] ?? '');

        // Validasi input
        if ($identifier === '' || $password === '') {
            return $this->response
                ->setStatusCode(400)
                ->setJSON([
                    'status'  => false,
                    'message' => 'Username/email dan password wajib diisi.'
                ]);
        }

        // Cari admin berdasarkan username atau email
        $admin = $this->db->table('admin')
            ->groupStart()
                ->where('username', $identifier)
                ->orWhere('email', $identifier)
            ->groupEnd()
            ->get()
            ->getRowArray();

        // Validasi akun
        if (
            !$admin ||
            !isset($admin['is_active']) ||
            !$admin['is_active'] ||
            !password_verify($password, $admin['password'])
        ) {
            return $this->response
                ->setStatusCode(401)
                ->setJSON([
                    'status'  => false,
                    'message' => 'Username/email atau password tidak sesuai.'
                ]);
        }

        // Generate token acak
        $token = bin2hex(random_bytes(32));

        // Hash token sebelum disimpan
        $tokenHash = hash('sha256', $token);

        // Token berlaku 24 jam
        $expiresAt = date('Y-m-d H:i:s', time() + (24 * 60 * 60));

        // Simpan token ke database
        $saved = $this->db->table('api_tokens')->insert([
            'id_admin'   => $admin['id_admin'],
            'token_hash' => $tokenHash,
            'token_name' => 'API Login',
            'expires_at' => $expiresAt
        ]);

        // Jika penyimpanan token gagal
        if (!$saved) {
            log_message('error', 'Gagal menyimpan token API Admin.');

            return $this->response
                ->setStatusCode(500)
                ->setJSON([
                    'status'  => false,
                    'message' => 'Gagal membuat token autentikasi.'
                ]);
        }

        // Respons login berhasil
        return $this->response
            ->setStatusCode(200)
            ->setJSON([
                'status'     => true,
                'message'    => 'Login API berhasil.',
                'token'      => $token,
                'token_type' => 'Bearer',
                'expires_at' => $expiresAt,
                'user'        => [
                    'id_admin'   => $admin['id_admin'],
                    'nama_admin' => $admin['nama_admin'],
                    'username'   => $admin['username'],
                    'email'      => $admin['email'],
                    'role'       => $admin['role']
                ]
            ]);
    }

    /**
     * Verifikasi Token
     * Route ini dilindungi ApiTokenFilter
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
