<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;
use Config\Database;

class ApiTokenFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // Izinkan preflight CORS.
        if (strtoupper($request->getMethod()) === 'OPTIONS') {
            return service('response')->setStatusCode(204);
        }

        // Ambil Authorization Header.
        $authHeader = $request->getHeaderLine('Authorization');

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

        try {
            // Hash token untuk pencarian database.
            $tokenHash = hash('sha256', $token);

            $db = Database::connect();

            // Token permanen (NULL) atau belum kedaluwarsa.
            $builder = $db->table('api_tokens')
                ->select([
                    'api_tokens.id_token',
                    'api_tokens.id_admin',
                    'api_tokens.expires_at',
                    'admin.role',
                    'admin.is_active'
                ])
                ->join(
                    'admin',
                    'admin.id_admin = api_tokens.id_admin'
                )
                ->where('api_tokens.token_hash', $tokenHash)
                ->where('api_tokens.revoked_at', null)
                ->groupStart()
                    ->where('api_tokens.expires_at', null)
                    ->orWhere(
                        'api_tokens.expires_at >',
                        date('Y-m-d H:i:s')
                    )
                ->groupEnd();

            $data = $builder->get()->getRowArray();

            // Periksa status aktif admin.
            $isActive = $data['is_active'] ?? false;

            $activeValues = [true, 1, '1', 't', 'true'];

            if (
                !$data ||
                !in_array($isActive, $activeValues, true)
            ) {
                return service('response')
                    ->setStatusCode(401)
                    ->setJSON([
                        'status'  => false,
                        'message' => 'Token tidak valid, kedaluwarsa, atau telah dicabut.'
                    ]);
            }

            // Periksa role jika diwajibkan route.
            if (
                $arguments !== null &&
                !empty($arguments) &&
                !in_array($data['role'], $arguments, true)
            ) {
                return service('response')
                    ->setStatusCode(403)
                    ->setJSON([
                        'status'  => false,
                        'message' => 'Anda tidak memiliki hak akses.'
                    ]);
            }

            return null;

        } catch (\Throwable $e) {

            log_message(
                'error',
                'ApiTokenFilter Error: ' . $e->getMessage()
            );

            return service('response')
                ->setStatusCode(500)
                ->setJSON([
                    'status'  => false,
                    'message' => 'Terjadi kesalahan saat memvalidasi token.'
                ]);
        }
    }

    public function after(
        RequestInterface $request,
        ResponseInterface $response,
        $arguments = null
    ) {
        return $response;
    }
}
