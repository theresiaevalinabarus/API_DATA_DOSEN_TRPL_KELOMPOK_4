<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Database;

class ApiTokenFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Izinkan CORS preflight.
        if (strtoupper($request->getMethod()) === 'OPTIONS') {
            return service('response')->setStatusCode(204);
        }

        // Ambil Authorization Header.
        $authHeader = $request->getHeaderLine('Authorization');

        // Pastikan menggunakan Bearer Token.
        if (!preg_match('/^Bearer\s+(.+)$/i', $authHeader, $matches)) {
            return service('response')
                ->setStatusCode(401)
                ->setJSON([
                    'status'  => false,
                    'message' => 'Token Bearer tidak ditemukan.'
                ]);
        }

        $token = trim($matches[1]);

        if ($token === '') {
            return service('response')
                ->setStatusCode(401)
                ->setJSON([
                    'status'  => false,
                    'message' => 'Token tidak valid.'
                ]);
        }

        // Hash token untuk dicocokkan dengan database.
        $tokenHash = hash('sha256', $token);

        $db = Database::connect();

        // Periksa token, status pencabutan, dan akun admin.
        $builder = $db->table('api_tokens')
            ->select(
                'api_tokens.id_token,
                 api_tokens.id_admin,
                 api_tokens.expires_at,
                 admin.role,
                 admin.is_active'
            )
            ->join(
                'admin',
                'admin.id_admin = api_tokens.id_admin'
            )
            ->where('api_tokens.token_hash', $tokenHash)
            ->where('api_tokens.revoked_at', null)
            ->where('admin.is_active', 1);

        // NULL berarti token permanen.
        // Jika expires_at memiliki tanggal, periksa masa berlakunya.
        $builder->groupStart()
            ->where('api_tokens.expires_at', null)
            ->orWhere(
                'api_tokens.expires_at >',
                date('Y-m-d H:i:s')
            )
            ->groupEnd();

        $data = $builder->get()->getRowArray();

        // Token tidak ditemukan atau tidak memenuhi syarat.
        if (!$data) {
            return service('response')
                ->setStatusCode(401)
                ->setJSON([
                    'status'  => false,
                    'message' => 'Token tidak valid, kedaluwarsa, atau telah dicabut.'
                ]);
        }

        // Pemeriksaan role jika route menentukan role tertentu.
        if (!empty($arguments)) {
            if (!in_array($data['role'], $arguments, true)) {
                return service('response')
                    ->setStatusCode(403)
                    ->setJSON([
                        'status'  => false,
                        'message' => 'Anda tidak memiliki hak akses.'
                    ]);
            }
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
