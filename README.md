# API DATA DOSEN TRPL KELOMPOK 4

<p align="center">
  <strong>REST API Pengelolaan Data Dosen</strong><br>
  Program Studi Teknologi Rekayasa Perangkat Lunak<br>
  Politeknik Negeri Medan
</p>

---

## 📌 Deskripsi Proyek

API Data Dosen TRPL Kelompok 4 merupakan sistem backend berbasis REST API yang dikembangkan untuk mengelola data dosen pada Program Studi Teknologi Rekayasa Perangkat Lunak (TRPL), Politeknik Negeri Medan.

Proyek ini dibuat untuk memenuhi tugas akhir mata kuliah **Manajemen Database Client Server (PLMKB502)**.

Sistem menggunakan arsitektur Client-Server yang menghubungkan dua aplikasi client, yaitu Web Admin dan aplikasi Mobile berbasis Flutter, melalui satu layanan REST API yang dikembangkan menggunakan CodeIgniter 4.

Database menggunakan PostgreSQL yang dikelola melalui Supabase sebagai database server online.

Kedua aplikasi menggunakan sumber data yang sama melalui REST API sehingga perubahan data yang dilakukan melalui Web Admin dapat diakses melalui aplikasi Flutter, begitu juga sebaliknya.

## 🎯 Tujuan Proyek

1. Membangun layanan REST API untuk pengelolaan data dosen.
2. Mengintegrasikan aplikasi Web Admin dan Flutter melalui REST API.
3. Mengimplementasikan database server PostgreSQL secara online.
4. Menerapkan operasi CRUD (Create, Read, Update, Delete).
5. Menjaga konsistensi data antara kedua aplikasi client.
6. Mengimplementasikan autentikasi dan keamanan API.
7. Menyediakan layanan integrasi data dosen, mata kuliah, dan jadwal.

## 🛠️ Teknologi yang Digunakan

| Teknologi | Keterangan |
|---|---|
| PHP | Bahasa pemrograman backend |
| CodeIgniter 4 | Framework backend REST API |
| PostgreSQL | Database Management System |
| Supabase | Platform database online |
| Hostless | Hosting backend API |
| Flutter | Framework aplikasi mobile |
| Web Admin | Aplikasi client berbasis web |
| Composer | Dependency manager PHP |
| Git | Version control |
| GitHub | Repository source code |

## 🏗️ Arsitektur Sistem

Proyek ini menggunakan arsitektur Client-Server yang terdiri dari dua aplikasi client, satu backend REST API, dan satu database server.

### Diagram Arsitektur

```text
             WEB ADMIN             FLUTTER
                 |                    |
                 |                    |
                 +---------+----------+
                           |
                           v
                    REST API SERVER
                     CODEIGNITER 4
                        HOSTLESS
                           |
                           |
                           v
                    DATABASE SERVER
                       SUPABASE
                      POSTGRESQL
```

### Penjelasan Arsitektur

1. Web Admin mengirimkan request melalui REST API.
2. Aplikasi Flutter mengirimkan request melalui REST API yang sama.
3. Backend CodeIgniter 4 menerima dan memproses request dari kedua aplikasi.
4. Backend berkomunikasi dengan database PostgreSQL yang dikelola melalui Supabase.
5. Data yang tersimpan dapat diakses oleh kedua aplikasi melalui REST API.

## 🌐 URL API

**Base URL:**

```text
https://api-data-dosen-trpl-kelompok-4.hostless.app
```

**Endpoint utama data dosen:**

```text
https://api-data-dosen-trpl-kelompok-4.hostless.app/api/dosen
```

## 📡 Daftar Endpoint API

API menyediakan layanan autentikasi, pengelolaan data dosen, pemeriksaan koneksi, serta integrasi data.

Terdapat dua prefix API yang terdaftar pada konfigurasi Routes, yaitu `/api` dan `/api/v1`.

### 1. Endpoint Autentikasi

| Method | Endpoint | Fungsi |
|---|---|---|
| POST | `/api/auth/login` | Login pengguna API |
| GET | `/api/auth/verify` | Verifikasi token pengguna |
| POST | `/api/v1/auth/login` | Login pengguna API versi 1 |
| GET | `/api/v1/auth/verify` | Verifikasi token pengguna versi 1 |

### 2. Endpoint Data Dosen

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/cek-koneksi` | Memeriksa koneksi API |
| GET | `/api/dosen` | Menampilkan seluruh data dosen |
| GET | `/api/dosen/search` | Melakukan pencarian data dosen |
| GET | `/api/dosen/filter` | Memfilter data dosen |
| GET | `/api/dosen/{id}` | Menampilkan detail dosen |
| POST | `/api/dosen` | Menambahkan data dosen |
| PUT | `/api/dosen/{id}` | Memperbarui data dosen |
| PATCH | `/api/dosen/{id}` | Memperbarui sebagian data dosen |
| DELETE | `/api/dosen/{id}` | Menghapus data dosen |

### 3. Endpoint Integrasi

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/integrasi` | Menampilkan data integrasi dosen dan mata kuliah |
| GET | `/api/integrasi/dosen/{id}` | Menampilkan detail integrasi berdasarkan ID dosen |
| GET | `/api/integrasi/cek-jadwal` | Memeriksa integrasi jadwal |

### 4. Endpoint API Versi 1 (v1)

API juga menyediakan prefix `/api/v1` dengan layanan data dosen dan integrasi.

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/v1/cek-koneksi` | Memeriksa koneksi API |
| GET | `/api/v1/dosen` | Menampilkan seluruh data dosen |
| GET | `/api/v1/dosen/search` | Melakukan pencarian data dosen |
| GET | `/api/v1/dosen/filter` | Memfilter data dosen |
| GET | `/api/v1/dosen/{id}` | Menampilkan detail dosen |
| POST | `/api/v1/dosen` | Menambahkan data dosen |
| PUT | `/api/v1/dosen/{id}` | Memperbarui data dosen |
| PATCH | `/api/v1/dosen/{id}` | Memperbarui sebagian data dosen |
| DELETE | `/api/v1/dosen/{id}` | Menghapus data dosen |
| GET | `/api/v1/integrasi` | Menampilkan data integrasi |
| GET | `/api/v1/integrasi/dosen/{id}` | Menampilkan detail integrasi dosen |
| GET | `/api/v1/integrasi/cek-jadwal` | Memeriksa integrasi jadwal |

### 5. Autentikasi dan Hak Akses Endpoint

Berdasarkan konfigurasi Routes, mekanisme pengamanan endpoint meliputi:

- Login API melalui endpoint autentikasi.
- Verifikasi token menggunakan filter `apiToken:admin`.
- Operasi POST, PUT, PATCH, dan DELETE data dosen menggunakan filter `apiKey`.
- Pembatasan percobaan login menggunakan rate limit `5,60`.
- Dukungan CORS preflight melalui metode OPTIONS pada endpoint data dosen.

**Catatan:** Detail autentikasi dan validasi hak akses mengikuti implementasi masing-masing filter pada backend.

## ⚙️ Fitur Utama Sistem

### Pengelolaan Data Dosen

- Menampilkan data dosen.
- Menambahkan data dosen.
- Mengubah data dosen.
- Menghapus data dosen.
- Melakukan pencarian data dosen.
- Melakukan filter data dosen.
- Menampilkan detail informasi dosen.

### Autentikasi dan Keamanan

- Login pengguna.
- Verifikasi token API.
- API Key Filter.
- API Token Filter.
- Authentication Filter.
- Rate Limit Filter.

### Integrasi Data

- Integrasi data dosen.
- Integrasi data mata kuliah.
- Integrasi informasi jadwal.
- Pemeriksaan koneksi API.

## 📂 Struktur Repository

Struktur utama repository backend CodeIgniter 4:

```text
backend/
│
├── app/
│   │
│   ├── Config/
│   │   ├── App.php
│   │   ├── Database.php
│   │   ├── Filters.php
│   │   ├── Routes.php
│   │   └── ...
│   │
│   ├── Controllers/
│   │   ├── Api/
│   │   │   ├── ApiTokenFilter.php
│   │   │   ├── AuthApi.php
│   │   │   ├── Dosen.php
│   │   │   └── IntegrasiApi.php
│   │   │
│   │   ├── Auth.php
│   │   ├── BaseController.php
│   │   ├── Dashboard.php
│   │   ├── DosenWeb.php
│   │   ├── Home.php
│   │   └── Integrasi.php
│   │
│   ├── Database/
│   │   ├── Migrations/
│   │   └── Seeds/
│   │
│   ├── Filters/
│   │   ├── ApiKeyFilter.php
│   │   ├── ApiTokenFilter.php
│   │   ├── AuthFilter.php
│   │   └── RateLimitFilter.php
│   │
│   ├── Libraries/
│   │   ├── JadwalApiClient.php
│   │   └── MatkulApiClient.php
│   │
│   ├── Models/
│   │   └── DosenModel.php
│   │
│   └── Views/
│       ├── auth/
│       ├── dosen/
│       ├── errors/
│       ├── integrasi/
│       ├── layouts/
│       └── Dashboard.php
│
├── public/
├── tests/
├── writable/
│
├── .dockerignore
├── .gitignore
├── Dockerfile
├── composer.json
├── composer.lock
├── LICENSE
├── preload.php
├── spark
└── README.md
```

## 🗄️ Database Server

Database proyek menggunakan PostgreSQL yang dikelola melalui Supabase.

Supabase berfungsi sebagai database server online yang menjadi pusat penyimpanan data proyek.

Web Admin dan aplikasi Flutter menggunakan sumber data yang sama melalui REST API CodeIgniter 4.

## 🚀 Instalasi dan Konfigurasi

### 1. Persyaratan Sistem

Pastikan perangkat telah memiliki:

- PHP sesuai versi yang didukung proyek.
- Composer.
- Git.
- Koneksi internet.

### 2. Clone Repository

Jalankan perintah berikut pada terminal:

```bash
git clone https://github.com/theresiaevelinabarus/API_DATA_DOSEN_TRPL_KELOMPOK_4.git
```

### 3. Masuk ke Folder Proyek

```bash
cd API_DATA_DOSEN_TRPL_KELOMPOK_4
```

### 4. Instal Dependensi

```bash
composer install
```

### 5. Konfigurasi Environment

Salin file `env` menjadi `.env`.

Selanjutnya, sesuaikan konfigurasi aplikasi dan koneksi database PostgreSQL Supabase pada file `.env`.

Pastikan informasi koneksi database, konfigurasi aplikasi, dan environment hosting sudah sesuai.

**Penting:** Jangan mengunggah file `.env` yang berisi password database, API Key, token, atau informasi rahasia lainnya ke GitHub.

### 6. Menjalankan Aplikasi Secara Lokal

Jalankan perintah:

```bash
php spark serve
```

Aplikasi secara default dapat diakses melalui:

```text
http://localhost:8080
```

## 🧪 Pengujian API

Pengujian endpoint dapat dilakukan menggunakan Postman atau aplikasi pengujian API lainnya.

Contoh request:

**Menampilkan data dosen**

```http
GET /api/dosen
```

**Menambahkan data dosen**

```http
POST /api/dosen
```

**Memperbarui data dosen**

```http
PUT /api/dosen/{id}
```

**Menghapus data dosen**

```http
DELETE /api/dosen/{id}
```

Untuk operasi yang memerlukan API Key atau token, sertakan autentikasi sesuai konfigurasi backend.

## 🔗 Integrasi Aplikasi Client

Proyek ini memiliki dua aplikasi client:

### 1. Web Admin

Web Admin merupakan aplikasi berbasis web yang digunakan untuk mengelola data dosen melalui antarmuka administrator.

### 2. Aplikasi Mobile (Flutter)

Aplikasi Flutter merupakan aplikasi berbasis mobile yang digunakan untuk mengakses dan mengelola data dosen melalui perangkat Android.

Kedua aplikasi terhubung melalui REST API yang sama sehingga data yang dikelola tersimpan pada satu database server PostgreSQL Supabase.

## 📖 Dokumentasi Proyek

Dokumentasi pendukung proyek meliputi:

- Entity Relationship Diagram (ERD).
- Script SQL database.
- Dokumentasi REST API.
- Postman Collection atau Swagger.
- Panduan instalasi dan konfigurasi.
- Screenshot aplikasi.
- Video demonstrasi sistem.

**Link dokumentasi API:** [Tambahkan link Postman/Swagger]

**Link Showcase:** [Tambahkan link Showcase proyek]

## 👥 Anggota Kelompok

| No. | NIM | Nama |
|---|---|---|
| 1 | 2405181007 | Theresia Evalina Barus |
| 2 | 2405181002 | Rosa Xennia Juliana Parapat |
| 3 | 2405181047 | David Gerard Hutagaol |
| 4 | 2405181117 | Sutanto Marpaung |
| 5 | 2405181137 | Meidy Caroline Pangabean |

## 🎓 Informasi Akademik

**Mata Kuliah:** Manajemen Database Client Server (PLMKB502)

**Program Studi:** D4 Teknologi Rekayasa Perangkat Lunak

**Perguruan Tinggi:** Politeknik Negeri Medan

**Tahun Akademik:** Ganjil 2026/2027

---

© 2026 API Data Dosen TRPL Kelompok 4. All Rights Reserved.
