<?php

namespace App\Controllers;

use App\Models\DosenModel;
use App\Libraries\MatkulApiClient;
use App\Libraries\JadwalApiClient;
use Throwable;

class Integrasi extends BaseController
{
    protected DosenModel $dosenModel;
    protected MatkulApiClient $matkulApiClient;
    protected JadwalApiClient $jadwalApiClient;

    public function __construct()
    {
        $this->dosenModel = new DosenModel();
        $this->matkulApiClient = new MatkulApiClient();
        $this->jadwalApiClient = new JadwalApiClient();
    }

    /**
     * Halaman utama integrasi.
     */
    public function index()
    {
        try {
            $data = $this->buildIntegrasiData();

            return view('integrasi/index', $data);

        } catch (Throwable $e) {
            log_message(
                'error',
                'Gagal memuat halaman integrasi: ' . $e->getMessage()
            );

            return view('errors/html/error_exception', [
                'title' => 'Kesalahan Integrasi',
                'message' => 'Terjadi kesalahan saat mengambil data integrasi.',
                'exception' => $e,
            ]);
        }
    }

    /**
     * Endpoint HTML untuk pembaruan otomatis halaman Integrasi.
     * Dipanggil oleh JavaScript setiap 15 detik.
     */
    public function refresh()
    {
        try {
            $data = $this->buildIntegrasiData();

            // Periksa status seluruh sumber data.
            $statusApi = $data['status_api'];

            $semuaSumberBerhasil =
                !empty($statusApi['dosen_lokal'])
                && !empty($statusApi['matkul'])
                && !empty($statusApi['dosen_api'])
                && !empty($statusApi['pengampu'])
                && !empty($statusApi['jadwal']);

            // Jika salah satu API gagal, jangan mengganti data
            // yang sedang ditampilkan dengan data yang tidak lengkap.
            if (!$semuaSumberBerhasil) {
                log_message(
                    'warning',
                    'Refresh integrasi gagal: sebagian sumber API tidak tersedia.'
                );

                return $this->response
                    ->setStatusCode(503)
                    ->setBody(
                        'Sebagian sumber data sedang tidak tersedia. '
                        . 'Data sebelumnya tetap ditampilkan.'
                    );
            }

            // Kembalikan HTML agar bisa dibaca oleh DOMParser.
            return $this->response
                ->setContentType('text/html')
                ->setBody(view('integrasi/index', $data));

        } catch (Throwable $e) {
            log_message(
                'error',
                'Gagal refresh integrasi: ' . $e->getMessage()
            );

            return $this->response
                ->setStatusCode(500)
                ->setBody('Gagal memperbarui data integrasi.');
        }
    }

    /**
     * Mengambil dan mengolah seluruh data integrasi.
     */
    private function buildIntegrasiData(): array
    {
        // 1. Ambil data dosen lokal.
        $dosenLokal = $this->dosenModel
            ->orderBy('nama', 'ASC')
            ->findAll();

        // 2. Ambil data dari API.
        $matkulResponse = $this->matkulApiClient->getMataKuliah();
        $dosenApiResponse = $this->jadwalApiClient->getDosen();
        $pengampuResponse = $this->jadwalApiClient->getPengampu();
        $jadwalResponse = $this->jadwalApiClient->getJadwal();

        // 3. Ambil data respons API.
        $matkulData = $matkulResponse['data'] ?? [];
        $dosenApiData = $dosenApiResponse['data'] ?? [];
        $pengampuData = $pengampuResponse['data'] ?? [];
        $jadwalData = $jadwalResponse['data'] ?? [];

        $matkulData = is_array($matkulData) ? $matkulData : [];
        $dosenApiData = is_array($dosenApiData) ? $dosenApiData : [];
        $pengampuData = is_array($pengampuData) ? $pengampuData : [];
        $jadwalData = is_array($jadwalData) ? $jadwalData : [];

        // 4. Buat indeks mata kuliah.
        $indeksMatkulId = [];
        $indeksMatkulKode = [];
        $indeksMatkulNama = [];

        foreach ($matkulData as $matkul) {
            if (!is_array($matkul)) {
                continue;
            }

            $idMatkul = trim((string) ($matkul['id'] ?? ''));

            $kodeMatkul = strtoupper(trim((string) (
                $matkul['kode_matkul']
                ?? $matkul['kode']
                ?? ''
            )));

            $namaMatkul = $this->normalisasiNama(
                (string) (
                    $matkul['nama_matkul']
                    ?? $matkul['nama']
                    ?? $matkul['mata_kuliah']
                    ?? ''
                )
            );

            if ($idMatkul !== '') {
                $indeksMatkulId[$idMatkul] = $matkul;
            }

            if ($kodeMatkul !== '') {
                $indeksMatkulKode[$kodeMatkul] = $matkul;
            }

            if ($namaMatkul !== '') {
                $indeksMatkulNama[$namaMatkul] = $matkul;
            }
        }

        // 5. Buat indeks jadwal berdasarkan id_pengampu.
        $indeksJadwal = [];

        foreach ($jadwalData as $jadwal) {
            if (!is_array($jadwal)) {
                continue;
            }

            $idPengampu = $jadwal['id_pengampu'] ?? null;

            if ($idPengampu !== null && $idPengampu !== '') {
                $indeksJadwal[(string) $idPengampu][] = $jadwal;
            }
        }

        // 6. Gabungkan data dosen lokal dengan API.
        $hasilIntegrasi = [];

        foreach ($dosenLokal as $dosen) {
            $kodeDosen = strtoupper(trim(
                (string) ($dosen['kode_dosen'] ?? '')
            ));

            $pengampuDosen = [];

            foreach ($pengampuData as $pengampu) {
                if (!is_array($pengampu)) {
                    continue;
                }

                $kodePengampu = strtoupper(trim(
                    (string) ($pengampu['kode_dosen'] ?? '')
                ));

                if (
                    $kodeDosen !== ''
                    && $kodeDosen === $kodePengampu
                ) {
                    $pengampuDosen[] = $pengampu;
                }
            }

            $daftarMatkul = [];
            $daftarJadwal = [];

            // 7. Proses mata kuliah yang diampu dosen.
            foreach ($pengampuDosen as $pengampu) {
                $idPengampu = $pengampu['id_pengampu'] ?? null;

                $idMatkulPengampu = trim((string) (
                    $pengampu['id_matkul'] ?? ''
                ));

                $namaMatkulAsli = $pengampu['nama_matkul']
                    ?? $pengampu['nama']
                    ?? '';

                $kodeMatkulAsli = strtoupper(trim((string) (
                    $pengampu['kode_matkul']
                    ?? $pengampu['kode']
                    ?? ''
                )));

                // Cocokkan berdasarkan ID.
                $dataMatkul = null;

                if (
                    $idMatkulPengampu !== ''
                    && isset($indeksMatkulId[$idMatkulPengampu])
                ) {
                    $dataMatkul = $indeksMatkulId[$idMatkulPengampu];
                }

                // Jika ID tidak cocok, gunakan kode.
                if (
                    $dataMatkul === null
                    && $kodeMatkulAsli !== ''
                ) {
                    $dataMatkul = $indeksMatkulKode[
                        $kodeMatkulAsli
                    ] ?? null;
                }

                // Jika kode tidak cocok, gunakan nama.
                if ($dataMatkul === null) {
                    $namaMatkulNormal = $this->normalisasiNama(
                        (string) $namaMatkulAsli
                    );

                    if ($namaMatkulNormal !== '') {
                        $dataMatkul = $indeksMatkulNama[
                            $namaMatkulNormal
                        ] ?? null;
                    }
                }

                $namaMatkulTampil = (
                    $dataMatkul['nama_matkul']
                    ?? $dataMatkul['nama']
                    ?? $dataMatkul['mata_kuliah']
                    ?? $namaMatkulAsli
                ) ?: '-';

                $kodeMatkulTampil = (
                    $dataMatkul['kode_matkul']
                    ?? $dataMatkul['kode']
                    ?? $kodeMatkulAsli
                ) ?: '-';

                // 8. Ambil jadwal berdasarkan id_pengampu.
                $jadwalPengampu = [];

                if ($idPengampu !== null && $idPengampu !== '') {
                    $jadwalPengampu = $indeksJadwal[
                        (string) $idPengampu
                    ] ?? [];
                }

                $daftarMatkul[] = [
                    'id_pengampu' => $idPengampu,
                    'nama_matkul' => $namaMatkulTampil,
                    'kode_matkul' => $kodeMatkulTampil,
                    'status_matkul' => $dataMatkul !== null,
                    'nama_kelas' => $pengampu['nama_kelas'] ?? '-',
                    'semester' => $pengampu['semester_kuliah']
                        ?? $pengampu['semester']
                        ?? '-',
                    'jumlah_jadwal' => count($jadwalPengampu),
                ];

                // 9. Gabungkan data jadwal.
                foreach ($jadwalPengampu as $jadwal) {
                    $idMatkulJadwal = trim((string) (
                        $jadwal['id_matkul']
                        ?? $idMatkulPengampu
                    ));

                    $dataMatkulJadwal = null;

                    if (
                        $idMatkulJadwal !== ''
                        && isset($indeksMatkulId[$idMatkulJadwal])
                    ) {
                        $dataMatkulJadwal = $indeksMatkulId[
                            $idMatkulJadwal
                        ];
                    } else {
                        $dataMatkulJadwal = $dataMatkul;
                    }

                    $namaMatkulJadwal = (
                        $dataMatkulJadwal['nama_matkul']
                        ?? $dataMatkulJadwal['nama']
                        ?? $dataMatkulJadwal['mata_kuliah']
                        ?? $jadwal['nama_matkul']
                        ?? $namaMatkulTampil
                    ) ?: '-';

                    $kodeMatkulJadwal = (
                        $dataMatkulJadwal['kode_matkul']
                        ?? $dataMatkulJadwal['kode']
                        ?? $jadwal['kode_matkul']
                        ?? $kodeMatkulTampil
                    ) ?: '-';

                    $daftarJadwal[] = [
                        'nama_matkul' => $namaMatkulJadwal,
                        'kode_matkul' => $kodeMatkulJadwal,
                        'nama_kelas' => $jadwal['nama_kelas']
                            ?? $pengampu['nama_kelas']
                            ?? '-',
                        'semester' => $jadwal['semester_kuliah']
                            ?? $pengampu['semester_kuliah']
                            ?? $pengampu['semester']
                            ?? '-',
                        'hari' => $jadwal['hari'] ?? '-',
                        'jam_mulai' => $jadwal['jam_mulai'] ?? '-',
                        'jam_selesai' => $jadwal['jam_selesai'] ?? '-',
                        'ruangan' => $jadwal['kode_ruang']
                            ?? $jadwal['nama_ruang']
                            ?? '-',
                        'status_jadwal' => $jadwal['status_jadwal'] ?? '-',
                    ];
                }
            }

            // 10. Simpan hasil integrasi dosen.
            $hasilIntegrasi[] = [
                'id_dosen' => $dosen['id_dosen'] ?? null,
                'kode_dosen' => $kodeDosen ?: '-',
                'nama' => $dosen['nama'] ?? '-',
                'nip' => $dosen['nip'] ?? '-',
                'jumlah_matkul' => count($daftarMatkul),
                'jumlah_jadwal' => count($daftarJadwal),
                'mata_kuliah' => $daftarMatkul,
                'jadwal' => $daftarJadwal,
                'status' => count($daftarMatkul) > 0
                    ? 'Ditemukan'
                    : 'Belum ditemukan',
            ];
        }

        // 11. Hitung statistik.
        $totalDosen = count($hasilIntegrasi);
        $dosenDitemukan = 0;
        $totalPengajaran = 0;
        $totalJadwal = 0;

        foreach ($hasilIntegrasi as $item) {
            if ($item['jumlah_matkul'] > 0) {
                $dosenDitemukan++;
            }

            $totalPengajaran += $item['jumlah_matkul'];
            $totalJadwal += $item['jumlah_jadwal'];
        }

        // 12. Status koneksi API.
        $statusApi = [
            'dosen_lokal' => true,
            'matkul' => !empty($matkulResponse['status']),
            'dosen_api' => !empty($dosenApiResponse['status']),
            'pengampu' => !empty($pengampuResponse['status']),
            'jadwal' => !empty($jadwalResponse['status']),
        ];

        // 13. Data yang dikirim ke view.
        return [
            'title' => 'Integrasi API',
            'hasil_integrasi' => $hasilIntegrasi,
            'total_dosen' => $totalDosen,
            'dosen_ditemukan' => $dosenDitemukan,
            'dosen_belum_ditemukan' => $totalDosen - $dosenDitemukan,
            'total_pengajaran' => $totalPengajaran,
            'total_jadwal' => $totalJadwal,

            'total_matkul_api' => $matkulResponse['total']
                ?? count($matkulData),

            'total_dosen_api' => $dosenApiResponse['total']
                ?? count($dosenApiData),

            'total_pengampu_api' => $pengampuResponse['total']
                ?? count($pengampuData),

            'total_jadwal_api' => $jadwalResponse['total']
                ?? count($jadwalData),

            'status_api' => $statusApi,

            'diagnostik' => [
                'matkul' => $matkulResponse['message'] ?? '-',
                'dosen' => $dosenApiResponse['message'] ?? '-',
                'pengampu' => $pengampuResponse['message'] ?? '-',
                'jadwal' => $jadwalResponse['message'] ?? '-',
            ],
        ];
    }

    /**
     * Normalisasi nama mata kuliah.
     */
    private function normalisasiNama(string $nama): string
    {
        $nama = trim($nama);
        $nama = preg_replace('/\s+/', ' ', $nama);

        return mb_strtolower($nama);
    }
}
