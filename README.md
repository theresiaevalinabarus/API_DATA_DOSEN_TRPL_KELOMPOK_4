# API DATA DOSEN TRPL KELOMPOK 4

## Deskripsi Proyek

API Data Dosen TRPL Kelompok 4 merupakan sistem backend berbasis REST API yang dikembangkan untuk mengelola data dosen pada Program Studi Teknologi Rekayasa Perangkat Lunak (TRPL), Politeknik Negeri Medan.

Proyek ini dibuat untuk memenuhi tugas akhir mata kuliah **Manajemen Database Client Server (PLMKB502)**.

Sistem menghubungkan dua aplikasi client, yaitu Web Admin dan aplikasi Mobile berbasis Flutter, melalui layanan REST API yang dikembangkan menggunakan CodeIgniter 4.

Database menggunakan PostgreSQL yang dikelola melalui Supabase sebagai database server online. Dengan demikian, kedua aplikasi dapat mengakses sumber data yang sama melalui backend API.

## Tujuan Proyek

1. Membangun REST API untuk pengelolaan data dosen.
2. Mengintegrasikan Web Admin dan aplikasi Flutter.
3. Mengimplementasikan database server PostgreSQL secara online.
4. Menerapkan operasi CRUD (Create, Read, Update, Delete).
5. Menjaga konsistensi data antara kedua aplikasi client.

## Teknologi yang Digunakan

| Teknologi | Keterangan |
|---|---|
| PHP | Bahasa pemrograman backend |
| CodeIgniter 4 | Framework backend |
| PostgreSQL | Database Management System |
| Supabase | Platform database online |
| Hostless | Hosting backend API |
| Flutter | Aplikasi mobile client |
| Web Admin | Aplikasi web client |
| Composer | Dependency manager PHP |
| Git & GitHub | Version control dan repository |

## Arsitektur Sistem

Proyek ini menggunakan arsitektur Client-Server dengan REST API sebagai penghubung antara dua aplikasi client dan satu database server.

### Alur Sistem

```text
       WEB ADMIN              FLUTTER
           |                     |
           |                     |
           +----------+----------+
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
3. Backend CodeIgniter 4 menerima dan memproses request.
4. Backend mengakses database PostgreSQL pada Supabase.
5. Data yang tersimpan dapat diakses oleh kedua aplikasi melalui REST API.

## URL API

**Base URL:**

```text
https://api-data-dosen-trpl-kelompok-4.hostless.app
```

**Endpoint Data Dosen:**

```text
https://api-data-dosen-trpl-kelompok-4.hostless.app/api/dosen
```

## Fitur Sistem

### Pengelolaan Data Dosen

- Menampilkan data dosen.
- Menambahkan data dosen.
- Mengubah data dosen.
- Menghapus data dosen.
- Pencarian data dosen.
- Filter data dosen.

### Autentikasi dan Keamanan

- Autentikasi pengguna.
- Pengelolaan token API.
- Filter autentikasi.
- API Key Filter.
- Rate Limiting.

### Integrasi API

- Integrasi data melalui REST API.
- Komunikasi dengan layanan API jadwal.
- Komunikasi dengan layanan API mata kuliah.
- Penggunaan database online PostgreSQL.

## Struktur Repository

Struktur utama backend CodeIgniter 4:

```text
backend/
│
├── app/
│   ├── Config/
│   │   └── Konfigurasi aplikasi dan database
│   │
│   ├── Controllers/
│   │   ├── Api/
│   │   │   ├── AuthApi.php
│   │   │   ├── Dosen.php
│   │   │   └── IntegrasiApi.php
│   │   │
│   │   ├── Auth.php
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
│       ├── integrasi/
│       ├── layouts/
│       └── Dashboard.php
│
├── public/
├── tests/
├── writable/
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

## Database Server

Database menggunakan PostgreSQL yang dikelola melalui Supabase.

Supabase berfungsi sebagai database server online yang menyimpan data proyek. Web Admin dan aplikasi Flutter menggunakan sumber data yang sama melalui REST API.

## Instalasi dan Konfigurasi

### 1. Persyaratan Sistem

Pastikan perangkat telah memiliki:

- PHP sesuai versi yang didukung proyek.
- Composer.
- Git.
- Koneksi internet.

### 2. Clone Repository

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

Sesuaikan konfigurasi aplikasi dan koneksi database PostgreSQL Supabase pada file `.env`.

Pastikan konfigurasi database dan environment aplikasi sudah benar.

**Catatan keamanan:** Jangan mengunggah file `.env` yang berisi password database, API key, token, atau informasi rahasia lainnya ke GitHub.

### 6. Menjalankan Aplikasi

Jalankan perintah berikut:

```bash
php spark serve
```

Secara default aplikasi lokal dapat diakses melalui:

```text
http://localhost:8080
```

## Pengujian API

Pengujian endpoint API dapat dilakukan menggunakan Postman atau Swagger.

Endpoint utama:

```text
https://api-data-dosen-trpl-kelompok-4.hostless.app/api/dosen
```

Dokumentasi API: [Tambahkan link Postman atau Swagger]

## Integrasi Aplikasi Client

Proyek memiliki dua aplikasi client:

**1. Web Admin**

Aplikasi berbasis web yang digunakan untuk mengelola data dosen melalui antarmuka admin.

**2. Aplikasi Mobile Flutter**

Aplikasi berbasis mobile yang digunakan untuk mengakses dan mengelola data dosen melalui perangkat Android.

Kedua aplikasi menggunakan REST API yang sama sehingga perubahan data dapat diakses melalui kedua aplikasi.

## Dokumentasi Proyek

Dokumentasi pendukung meliputi:

- Entity Relationship Diagram (ERD).
- Script SQL database.
- Dokumentasi REST API.
- Postman Collection atau Swagger.
- Panduan instalasi.
- Screenshot dan video demonstrasi aplikasi.

Link Showcase: [Tambahkan link Showcase]

## Anggota Kelompok

| No. | NIM | Nama |
|---|---|---|
| 1 | 2405181007 | Theresia Evalina Barus |
| 2 | 2405181002 | Rosa Xennia Juliana Parapat |
| 3 | 2405181047 | David Gerard Hutagaol |
| 4 | 2405181117 | Sutanto Marpaung |
| 5 | 2405181137 | Meidy Caroline Pangabean |

## Informasi Akademik

**Mata Kuliah:** Manajemen Database Client Server (PLMKB502)

**Program Studi:** D4 Teknologi Rekayasa Perangkat Lunak

**Perguruan Tinggi:** Politeknik Negeri Medan

**Tahun Akademik:** Ganjil 2026/2027

---

© 2026 API Data Dosen TRPL Kelompok 4. All Rights Reserved.
