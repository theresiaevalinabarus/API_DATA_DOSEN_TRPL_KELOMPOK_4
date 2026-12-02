<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\DosenModel;

class Dosen extends BaseController
{
    protected $dosenModel;

    private array $allowedFields = [
        'kode_dosen',
        'nip',
        'nama',
        'id_jabatan',
        'id_status_prodi',
        'id_status_aktivitas',
        'id_pendidikan',
        'id_agama',
        'jabatan_fungsional',
        'status_prodi',
        'status_aktivitas',
        'pendidikan_terakhir',
        'agama',
        'tahun_lulus',
        'jenis_kelamin',
        'no_hp'
    ];

    private array $requiredFields = [
        'kode_dosen',
        'nip',
        'nama',
        'jabatan_fungsional',
        'status_prodi',
        'status_aktivitas',
        'pendidikan_terakhir',
        'jenis_kelamin'
    ];

    private array $enumRules = [
        'jabatan_fungsional' => [
            'Asisten Ahli',
            'Lektor',
            'Lektor Kepala'
        ],
        'status_prodi' => [
            'Dosen Tetap',
            'Tidak Tetap'
        ],
        'pendidikan_terakhir' => [
            'S2',
            'S3'
        ],
        'jenis_kelamin' => [
            'LAKI-LAKI',
            'PEREMPUAN'
        ]
    ];

    private array $foreignKeys = [
        'id_jabatan' => [
            'table'  => 'jabatan_fungsional',
            'column' => 'id_jabatan'
        ],
        'id_status_prodi' => [
            'table'  => 'status_prodi',
            'column' => 'id_status_prodi'
        ],
        'id_status_aktivitas' => [
            'table'  => 'status_aktivitas',
            'column' => 'id_status_aktivitas'
        ],
        'id_pendidikan' => [
            'table'  => 'pendidikan_terakhir',
            'column' => 'id_pendidikan'
        ],
        'id_agama' => [
            'table'  => 'agama',
            'column' => 'id_agama'
        ]
    ];

    public function __construct()
    {
        $this->dosenModel = new DosenModel();
    }

    // ==================================================
    // RESPONSE JSON SERAGAM
    // ==================================================

    private function success(
        string $message,
        $data = null,
        int $httpCode = 200,
        array $extra = []
    ) {
        $response = [
            'status'  => 'success',
            'message' => $message,
            'data'    => $data
        ];

        return $this->response
            ->setStatusCode($httpCode)
            ->setJSON(array_merge($response, $extra));
    }

    private function error(
        string $message,
        int $httpCode = 400,
        array $errors = []
    ) {
        $response = [
            'status'  => 'error',
            'message' => $message,
            'data'    => null
        ];

        if (!empty($errors)) {
            $response['errors'] = $errors;
        }

        return $this->response
            ->setStatusCode($httpCode)
            ->setJSON($response);
    }

    private function serverError(
        string $logMessage,
        string $publicMessage
    ) {
        // Detail teknis hanya dicatat di log server.
        log_message('error', $logMessage);

        return $this->error(
            $publicMessage,
            500
        );
    }

    // ==================================================
    // VALIDASI API KEY
    // ==================================================

    private function isKelompok4(): bool
    {
        $apiKey = trim((string) env('API_ADMIN_KEY', ''));

        $requestKey = trim(
            $this->request->getHeaderLine('X-API-KEY')
        );

        return $apiKey !== ''
            && $requestKey !== ''
            && hash_equals($apiKey, $requestKey);
    }

    private function validateOptionalApiKey()
    {
        $requestKey = trim(
            $this->request->getHeaderLine('X-API-KEY')
        );

        // Tanpa API Key tetap mendapat akses publik terbatas.
        if ($requestKey === '') {
            return null;
        }

        if (!$this->isKelompok4()) {
            return $this->error(
                'Akses ditolak. API Key tidak valid.',
                401
            );
        }

        return null;
    }

    // ==================================================
    // QUERY DATA BERDASARKAN HAK AKSES
    // ==================================================

    private function queryDosen()
    {
        $builder = $this->dosenModel->builder();

        if ($this->isKelompok4()) {
            return $builder;
        }

        return $builder->select([
            'id_dosen',
            'kode_dosen',
            'nama'
        ]);
    }

    // ==================================================
    // VALIDASI ID
    // ==================================================

    private function isPositiveInteger($value): bool
    {
        if (
            !is_string($value)
            && !is_int($value)
        ) {
            return false;
        }

        $value = (string) $value;

        if (!ctype_digit($value)) {
            return false;
        }

        $number = filter_var(
            $value,
            FILTER_VALIDATE_INT
        );

        return $number !== false && $number > 0;
    }

    // ==================================================
    // MEMBACA BODY JSON
    // ==================================================

    private function getJsonBody(): ?array
    {
        $data = $this->request->getJSON(true);

        if (!is_array($data) || empty($data)) {
            return null;
        }

        return $data;
    }

    // ==================================================
    // VALIDASI INPUT DOSEN
    // ==================================================

    private function validateDosenData(
        array &$data,
        bool $isCreate,
        ?int $excludeId = null
    ): array {
        $errors = [];

        // 1. Tolak field yang tidak dikenal.
        $unknownFields = array_diff(
            array_keys($data),
            $this->allowedFields
        );

        foreach ($unknownFields as $field) {
            $errors[$field] = 'Field tidak diizinkan.';
        }

        if (!empty($unknownFields)) {
            return $errors;
        }

        // 2. Periksa field wajib saat menambahkan data.
        if ($isCreate) {
            foreach ($this->requiredFields as $field) {
                if (
                    !array_key_exists($field, $data)
                    || $data[$field] === null
                    || (
                        is_string($data[$field])
                        && trim($data[$field]) === ''
                    )
                ) {
                    $errors[$field] = ucfirst(str_replace(
                        '_',
                        ' ',
                        $field
                    )) . ' wajib diisi.';
                }
            }
        }

        // 3. Validasi semua field teks yang dikirim.
        $textFields = [
            'kode_dosen',
            'nip',
            'nama',
            'jabatan_fungsional',
            'status_prodi',
            'status_aktivitas',
            'pendidikan_terakhir',
            'agama',
            'jenis_kelamin',
            'no_hp'
        ];

        foreach ($textFields as $field) {
            if (!array_key_exists($field, $data)) {
                continue;
            }

            if ($data[$field] === null) {
                continue;
            }

            if (!is_string($data[$field])) {
                $errors[$field] = 'Harus berupa teks.';
                continue;
            }

            $data[$field] = trim($data[$field]);

            if ($data[$field] === '') {
                $errors[$field] = 'Tidak boleh kosong.';
            }
        }

        // 4. Validasi NIP: harus 18 digit angka.
        if (
            isset($data['nip'])
            && !isset($errors['nip'])
        ) {
            if (!preg_match('/^[0-9]{18}$/', $data['nip'])) {
                $errors['nip'] = 'NIP harus terdiri dari 18 digit angka.';
            }
        }

        // 5. Validasi nama.
        if (
            isset($data['nama'])
            && !isset($errors['nama'])
            && mb_strlen($data['nama']) < 2
        ) {
            $errors['nama'] = 'Nama minimal terdiri dari 2 karakter.';
        }

        // 6. Validasi kode dosen.
        if (
            isset($data['kode_dosen'])
            && !isset($errors['kode_dosen'])
            && $data['kode_dosen'] === ''
        ) {
            $errors['kode_dosen'] = 'Kode dosen wajib diisi.';
        }

        // 7. Validasi pilihan berdasarkan CHECK constraint database.
        foreach ($this->enumRules as $field => $allowedValues) {
            if (
                !array_key_exists($field, $data)
                || isset($errors[$field])
            ) {
                continue;
            }

            if ($field === 'jenis_kelamin') {
                $data[$field] = strtoupper($data[$field]);
            }

            if (!in_array($data[$field], $allowedValues, true)) {
                $errors[$field] = 'Nilai tidak sesuai. Pilihan yang diizinkan: '
                    . implode(', ', $allowedValues) . '.';
            }
        }

        // 8. Validasi tahun lulus (kolom PostgreSQL SMALLINT).
        if (
            array_key_exists('tahun_lulus', $data)
            && $data['tahun_lulus'] !== null
            && $data['tahun_lulus'] !== ''
        ) {
            $tahun = filter_var(
                $data['tahun_lulus'],
                FILTER_VALIDATE_INT
            );

            if (
                $tahun === false
                || $tahun < 1
                || $tahun > 32767
            ) {
                $errors['tahun_lulus'] =
                    'Tahun lulus harus berupa bilangan bulat positif yang valid.';
            } else {
                $data['tahun_lulus'] = $tahun;
            }
        }

        // 9. Validasi Foreign Key.
        foreach ($this->foreignKeys as $field => $reference) {
            if (!array_key_exists($field, $data)) {
                continue;
            }

            if (
                $data[$field] === null
                || $data[$field] === ''
            ) {
                $data[$field] = null;
                continue;
            }

            if (!$this->isPositiveInteger($data[$field])) {
                $errors[$field] = 'Harus berupa ID angka positif.';
                continue;
            }

            $exists = $this->db()
                ->table($reference['table'])
                ->where($reference['column'], (int) $data[$field])
                ->countAllResults();

            if ($exists === 0) {
                $errors[$field] = 'Data referensi tidak ditemukan.';
            } else {
                $data[$field] = (int) $data[$field];
            }
        }

        // 10. Validasi NIP unik.
        if (
            isset($data['nip'])
            && !isset($errors['nip'])
        ) {
            $builder = $this->db()
                ->table('dosen')
                ->where('nip', $data['nip']);

            if ($excludeId !== null) {
                $builder->where('id_dosen !=', $excludeId);
            }

            if ($builder->countAllResults() > 0) {
                $errors['nip'] = 'NIP sudah terdaftar.';
            }
        }

        // 11. Validasi kode dosen unik.
        if (
            isset($data['kode_dosen'])
            && !isset($errors['kode_dosen'])
        ) {
            $builder = $this->db()
                ->table('dosen')
                ->where('kode_dosen', $data['kode_dosen']);

            if ($excludeId !== null) {
                $builder->where('id_dosen !=', $excludeId);
            }

            if ($builder->countAllResults() > 0) {
                $errors['kode_dosen'] = 'Kode dosen sudah terdaftar.';
            }
        }

        return $errors;
    }

    // ==================================================
    // DATABASE CONNECTION
    // ==================================================

    private function db()
    {
        return \Config\Database::connect();
    }

    // ==================================================
    // GET: SEMUA DATA DOSEN
    // ==================================================

    public function index()
    {
        $validation = $this->validateOptionalApiKey();

        if ($validation !== null) {
            return $validation;
        }

        try {
            $pageInput = $this->request->getGet('page');
            $limitInput = $this->request->getGet('limit');

            $usePagination = (
                $pageInput !== null
                || $limitInput !== null
            );

            if (!$usePagination) {
                $data = $this->queryDosen()
                    ->orderBy('id_dosen', 'ASC')
                    ->get()
                    ->getResultArray();

                return $this->success(
                    'Data dosen berhasil diambil',
                    $data,
                    200,
                    [
                        'akses' => $this->isKelompok4()
                            ? 'Kelompok 4 - Akses Lengkap'
                            : 'Publik - Akses Terbatas',
                        'jumlah_data' => count($data)
                    ]
                );
            }

            $pageInput = $pageInput ?? '1';
            $limitInput = $limitInput ?? '10';

            if (
                !$this->isPositiveInteger((string) $pageInput)
                || !$this->isPositiveInteger((string) $limitInput)
            ) {
                return $this->error(
                    'Parameter page dan limit harus berupa angka positif.',
                    400
                );
            }

            $page = (int) $pageInput;
            $limit = (int) $limitInput;

            if ($limit > 100) {
                return $this->error(
                    'Limit maksimal adalah 100.',
                    400
                );
            }

            $totalData = (clone $this->queryDosen())
                ->countAllResults();

            $totalPages = (int) ceil($totalData / $limit);

            $offset = ($page - 1) * $limit;

            $data = $this->queryDosen()
                ->orderBy('id_dosen', 'ASC')
                ->limit($limit, $offset)
                ->get()
                ->getResultArray();

            return $this->success(
                'Data dosen berhasil diambil',
                $data,
                200,
                [
                    'akses' => $this->isKelompok4()
                        ? 'Kelompok 4 - Akses Lengkap'
                        : 'Publik - Akses Terbatas',
                    'jumlah_data' => count($data),
                    'pagination' => [
                        'current_page' => $page,
                        'per_page' => $limit,
                        'total_data' => $totalData,
                        'total_pages' => $totalPages,
                        'has_next' => $page < $totalPages,
                        'has_previous' => $page > 1
                    ]
                ]
            );

        } catch (\Throwable $e) {
            return $this->serverError(
                'GET semua dosen: ' . $e->getMessage(),
                'Gagal mengambil data dosen.'
            );
        }
    }

    // ==================================================
    // GET: DETAIL DOSEN
    // ==================================================

    public function show($id)
    {
        $validation = $this->validateOptionalApiKey();

        if ($validation !== null) {
            return $validation;
        }

        if (!$this->isPositiveInteger((string) $id)) {
            return $this->error(
                'ID dosen harus berupa angka positif.',
                400
            );
        }

        try {
            $data = $this->queryDosen()
                ->where('id_dosen', (int) $id)
                ->get()
                ->getRowArray();

            if (!$data) {
                return $this->error(
                    'Data dosen tidak ditemukan.',
                    404
                );
            }

            return $this->success(
                'Detail dosen berhasil diambil',
                $data
            );

        } catch (\Throwable $e) {
            return $this->serverError(
                'GET detail dosen: ' . $e->getMessage(),
                'Gagal mengambil detail dosen.'
            );
        }
    }

    // ==================================================
    // GET: PENCARIAN DOSEN
    // ==================================================

    public function search()
    {
        $validation = $this->validateOptionalApiKey();

        if ($validation !== null) {
            return $validation;
        }

        $nama = trim((string) $this->request->getGet('nama'));

        if ($nama === '') {
            return $this->error(
                'Parameter nama wajib diisi.',
                400
            );
        }

        if (mb_strlen($nama) > 100) {
            return $this->error(
                'Parameter nama maksimal 100 karakter.',
                400
            );
        }

        try {
            $data = $this->queryDosen()
                ->like('nama', $nama)
                ->orderBy('nama', 'ASC')
                ->get()
                ->getResultArray();

            return $this->success(
                'Pencarian dosen berhasil',
                $data,
                200,
                [
                    'jumlah_data' => count($data)
                ]
            );

        } catch (\Throwable $e) {
            return $this->serverError(
                'Pencarian dosen: ' . $e->getMessage(),
                'Gagal mencari data dosen.'
            );
        }
    }

    // ==================================================
    // GET: FILTER DOSEN
    // ==================================================

    public function filter()
    {
        $validation = $this->validateOptionalApiKey();

        if ($validation !== null) {
            return $validation;
        }

        $status = trim((string) $this->request->getGet('status'));
        $jabatan = trim((string) $this->request->getGet('jabatan'));

        if ($status === '') {
            return $this->error(
                'Parameter status wajib diisi.',
                400
            );
        }

        try {
            // Pastikan status benar-benar digunakan
            // pada data referensi dosen yang tersedia.
            $statusExists = $this->db()
                ->table('dosen')
                ->where('status_aktivitas', $status)
                ->countAllResults();

            if ($statusExists === 0) {
                return $this->error(
                    'Nilai status tidak valid atau belum tersedia.',
                    422
                );
            }

            if ($jabatan !== '') {
                $jabatanValid = [
                    'Asisten Ahli',
                    'Lektor',
                    'Lektor Kepala'
                ];

                if (!in_array($jabatan, $jabatanValid, true)) {
                    return $this->error(
                        'Nilai jabatan tidak valid.',
                        422
                    );
                }
            }

            $builder = $this->queryDosen()
                ->where('status_aktivitas', $status);

            if ($jabatan !== '') {
                $builder->where(
                    'jabatan_fungsional',
                    $jabatan
                );
            }

            $data = $builder
                ->orderBy('nama', 'ASC')
                ->get()
                ->getResultArray();

            return $this->success(
                'Filter dosen berhasil',
                $data,
                200,
                [
                    'jumlah_data' => count($data)
                ]
            );

        } catch (\Throwable $e) {
            return $this->serverError(
                'Filter dosen: ' . $e->getMessage(),
                'Gagal memfilter data dosen.'
            );
        }
    }

    // ==================================================
    // OPTIONS: HTTP METHOD
    // ==================================================

    public function options()
    {
        return $this->response
            ->setHeader(
                'Allow',
                'GET, POST, PUT, PATCH, DELETE, HEAD, OPTIONS'
            )
            ->setStatusCode(204);
    }

    // ==================================================
    // GET: CEK KONEKSI DATABASE
    // ==================================================

    public function cekKoneksi()
    {
        try {
            $result = $this->db()
                ->query('SELECT 1 AS koneksi')
                ->getRowArray();

            return $this->success(
                'API dan database berhasil terhubung',
                $result
            );

        } catch (\Throwable $e) {
            return $this->serverError(
                'Cek koneksi API: ' . $e->getMessage(),
                'Koneksi database gagal.'
            );
        }
    }

    // ==================================================
    // POST: TAMBAH DATA DOSEN
    // ==================================================

    public function store()
    {
        $data = $this->getJsonBody();

        if ($data === null) {
            return $this->error(
                'Body JSON wajib diisi dengan objek yang valid.',
                400
            );
        }

        // ID dibuat otomatis oleh database.
        if (array_key_exists('id_dosen', $data)) {
            return $this->error(
                'Field id_dosen tidak boleh dikirim karena dibuat otomatis.',
                422,
                [
                    'id_dosen' => 'Hapus field id_dosen dari request.'
                ]
            );
        }

        try {
            $errors = $this->validateDosenData(
                $data,
                true
            );

            if (!empty($errors)) {
                return $this->error(
                    'Validasi input gagal.',
                    422,
                    $errors
                );
            }

            $id = $this->dosenModel->insert($data);

            if ($id === false) {
                return $this->error(
                    'Data dosen gagal ditambahkan.',
                    422,
                    $this->dosenModel->errors()
                );
            }

            $newData = $this->dosenModel->find($id);

            return $this->success(
                'Data dosen berhasil ditambahkan.',
                $newData,
                201
            );

        } catch (\Throwable $e) {
            return $this->serverError(
                'POST dosen: ' . $e->getMessage(),
                'Terjadi kesalahan saat menambahkan data dosen.'
            );
        }
    }

    // ==================================================
    // PUT / PATCH: PERBARUI DATA DOSEN
    // ==================================================

    public function update($id)
    {
        if (!$this->isPositiveInteger((string) $id)) {
            return $this->error(
                'ID dosen harus berupa angka positif.',
                400
            );
        }

        $data = $this->getJsonBody();

        if ($data === null) {
            return $this->error(
                'Body JSON wajib diisi dengan objek yang valid.',
                400
            );
        }

        if (array_key_exists('id_dosen', $data)) {
            return $this->error(
                'Field id_dosen tidak boleh diubah.',
                422,
                [
                    'id_dosen' => 'ID dosen tidak dapat diubah melalui request.'
                ]
            );
        }

        try {
            $dosen = $this->dosenModel->find((int) $id);

            if (!$dosen) {
                return $this->error(
                    'Data dosen tidak ditemukan.',
                    404
                );
            }

            $errors = $this->validateDosenData(
                $data,
                false,
                (int) $id
            );

            if (!empty($errors)) {
                return $this->error(
                    'Validasi input gagal.',
                    422,
                    $errors
                );
            }

            $berhasil = $this->dosenModel->update(
                (int) $id,
                $data
            );

            if (!$berhasil) {
                return $this->error(
                    'Data dosen gagal diperbarui.',
                    422,
                    $this->dosenModel->errors()
                );
            }

            $updatedData = $this->dosenModel->find((int) $id);

            return $this->success(
                'Data dosen berhasil diperbarui.',
                $updatedData
            );

        } catch (\Throwable $e) {
            return $this->serverError(
                'PUT/PATCH dosen: ' . $e->getMessage(),
                'Terjadi kesalahan saat memperbarui data dosen.'
            );
        }
    }

    // ==================================================
    // DELETE: HAPUS DATA DOSEN
    // ==================================================

    public function delete($id)
    {
        if (!$this->isPositiveInteger((string) $id)) {
            return $this->error(
                'ID dosen harus berupa angka positif.',
                400
            );
        }

        try {
            $dosen = $this->dosenModel->find((int) $id);

            if (!$dosen) {
                return $this->error(
                    'Data dosen tidak ditemukan.',
                    404
                );
            }

            $berhasil = $this->dosenModel->delete((int) $id);

            if (!$berhasil) {
                return $this->error(
                    'Data dosen gagal dihapus.',
                    422
                );
            }

            return $this->success(
                'Data dosen berhasil dihapus.',
                [
                    'id_dosen' => (int) $id
                ]
            );

        } catch (\Throwable $e) {
            return $this->serverError(
                'DELETE dosen: ' . $e->getMessage(),
                'Terjadi kesalahan saat menghapus data dosen.'
            );
        }
    }
}
