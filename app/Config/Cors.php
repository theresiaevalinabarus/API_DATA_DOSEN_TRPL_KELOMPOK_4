<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Cors extends BaseConfig
{
    public array $default = [

        // Origin website yang diizinkan
        'allowedOrigins' => [
            'http://siakad-matkul.rf.gd',
        ],

        'allowedOriginsPatterns' => [],

        // Tidak menggunakan cookie lintas origin
        'supportsCredentials' => false,

        // Header yang diizinkan
        'allowedHeaders' => [
            'content-type',
            'authorization',
            'x-api-key',
            'accept',
        ],

        'exposedHeaders' => [],

        // Metode HTTP yang diizinkan
        'allowedMethods' => [
            'GET',
            'POST',
            'PUT',
            'PATCH',
            'DELETE',
            'OPTIONS',
        ],

        // Cache preflight selama 2 jam
        'maxAge' => 7200,
    ];
}