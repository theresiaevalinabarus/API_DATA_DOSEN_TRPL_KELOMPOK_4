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
        // Ambil header Authorization
        $authHeader = $request->getHeaderLine('Authorization');

        // Pastikan format Bearer Token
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

        // Hash token untuk pencarian database
        $tokenHash = hash('sha256', $token);

        $db = Database::connect();

        // Validasi token, masa berlaku, status pencabutan,
        // dan status admin
        $data = $db->table('api_tokens')
            ->select('api_tokens.id_token, api_tokens.id_admin, api_tokens.expires_at, admin.role, admin.is_active')
            ->join('admin', 'admin.id_admin = api_tokens.id_admin')
            ->where('api_tokens.token_hash', $tokenHash)
            ->where('api_tokens.revoked_at', null)
            ->where('api_tokens.expires_at >', date('Y-m-d H:i:s'))
            ->get()
            ->getRowArray();

        if (!$data || !$data['is_active']) {
            return service('response')
                ->setStatusCode(401)
                ->setJSON([
                    'status'  => false,
                    'message' => 'Token tidak valid, kedaluwarsa, atau telah dicabut.'
                ]);
        }

        // Pemeriksaan role apabila role diwajibkan oleh route
        if ($arguments !== null && !empty($arguments)) {
            if (!in_array($data['role'], $arguments, true)) {
                return service('response')
                    ->setStatusCode(403)
                    ->setJSON([
                        'status'  => false,
                        'message' => 'Anda tidak memiliki hak akses.'
                    ]);
            }
        }

        // Token valid dan role memenuhi persyaratan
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