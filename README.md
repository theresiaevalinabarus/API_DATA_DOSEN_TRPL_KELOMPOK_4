# API DATA DOSEN TRPL KELOMPOK 4

## 📌 Deskripsi Proyek

API Data Dosen TRPL Kelompok 4 merupakan aplikasi backend berbasis REST API yang dikembangkan untuk mengelola data dosen pada Program Studi Teknologi Rekayasa Perangkat Lunak (TRPL), Politeknik Negeri Medan.

Proyek ini dibuat untuk memenuhi tugas akhir mata kuliah **Manajemen Database Client Server (PLMKB502)**.

Sistem dirancang menggunakan arsitektur Client-Server dengan menghubungkan dua aplikasi client, yaitu Web Admin dan aplikasi Mobile berbasis Flutter, melalui satu REST API. Seluruh data dikelola secara terpusat menggunakan database PostgreSQL pada Supabase.

Dengan arsitektur ini, perubahan data yang dilakukan melalui Web Admin dapat diakses melalui aplikasi Flutter, begitu juga sebaliknya.

## 🎯 Tujuan Proyek

1. Membangun layanan REST API untuk pengelolaan data dosen.
2. Mengintegrasikan aplikasi Web Admin dan Flutter melalui satu API.
3. Mengimplementasikan database server PostgreSQL secara online.
4. Menerapkan operasi CRUD (Create, Read, Update, Delete).
5. Menjaga konsistensi data antara kedua aplikasi client.

## 🛠️ Teknologi yang Digunakan

| Teknologi | Keterangan |
|---|---|
| PHP | Bahasa pemrograman backend |
| CodeIgniter 4 | Framework REST API |
| PostgreSQL | Sistem manajemen basis data |
| Supabase | Database online |
| Hostless | Hosting backend API |
| Flutter | Aplikasi mobile client |
| Web Admin | Aplikasi web client |
| Git & GitHub | Version control dan penyimpanan source code |

## 🏗️ Arsitektur Sistem

Proyek ini menggunakan arsitektur Client-Server yang terdiri dari dua aplikasi client, satu backend REST API, dan satu database server.

### Alur Sistem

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

**Penjelasan:**

1. Web Admin mengirimkan request melalui REST API.
2. Aplikasi Flutter mengirimkan request melalui REST API yang sama.
3. Backend CodeIgniter 4 menerima dan memproses request.
4. Backend berkomunikasi dengan database PostgreSQL pada Supabase.
5. Data yang tersimpan dapat diakses oleh kedua aplikasi client melalui API.

## 🌐 URL API

**Base URL:**

```text
https://api-data-dosen-trpl-kelompok-4.hostless.app
```

**Endpoint Data Dosen:**

```text
https://api-data-dosen-trpl-kelompok-4.hostless.app/api/dosen
```

## ⚙️ Fitur Utama

- Menampilkan data dosen (Read).
- Menambahkan data dosen (Create).
- Mengubah data dosen (Update).
- Menghapus data dosen (Delete).
- Pencarian data dosen.
- Filter data dosen.
- Integrasi data antara Web Admin dan aplikasi Flutter.
- Pengelolaan data melalui database PostgreSQL secara online.

## 🗄️ Database Server

Database proyek menggunakan **PostgreSQL** yang dikelola melalui **Supabase** sebagai database server online.

Database berfungsi sebagai pusat penyimpanan data yang digunakan bersama oleh Web Admin dan aplikasi Flutter melalui REST API.

Dengan penggunaan satu database server, perubahan data pada satu aplikasi dapat diakses oleh aplikasi lainnya melalui API.

## 📂 Struktur Repository

Struktur utama repository backend:

```text
API_DATA_DOSEN_TRPL_KELOMPOK_4/
│
├── app/
│   ├── Config/
│   ├── Controllers/
│   ├── Models/
│   ├── Database/
│   └── Views/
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
├── env
├── LICENSE
├── phpunit.dist.xml
├── preload.php
├── spark
└── README.md
```

## 🚀 Instalasi dan Konfigurasi

### 1. Persyaratan Sistem

Pastikan perangkat sudah memiliki:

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

Kemudian sesuaikan konfigurasi aplikasi dan koneksi database PostgreSQL Supabase pada file `.env`.

Pastikan informasi koneksi database menggunakan kredensial yang valid.

**Catatan keamanan:** Jangan mengunggah file `.env`, password database, API key, access token, atau informasi rahasia lainnya ke repository publik.

### 6. Jalankan Aplikasi Secara Lokal

```bash
php spark serve
```

Secara default, aplikasi lokal dapat diakses melalui:

```text
http://localhost:8080
```

## 🧪 Pengujian API

Endpoint API dapat diuji menggunakan Postman atau aplikasi pengujian API lainnya.

Endpoint utama data dosen:

```text
GET    /api/dosen
POST   /api/dosen
PUT    /api/dosen/{id}
DELETE /api/dosen/{id}
```

Catatan: Metode dan parameter endpoint perlu disesuaikan dengan konfigurasi Routes dan Controller yang sebenarnya pada repository.

## 🔗 Integrasi Aplikasi Client

Sistem ini memiliki dua aplikasi client:

**1. Web Admin**

Digunakan untuk mengelola data dosen melalui antarmuka berbasis web.

**2. Aplikasi Mobile (Flutter)**

Digunakan untuk mengakses dan mengelola data dosen melalui perangkat Android.

Kedua aplikasi menggunakan REST API yang sama sehingga data dikelola melalui satu database server.

## 📖 Dokumentasi Proyek

Dokumentasi tambahan proyek meliputi:

- Entity Relationship Diagram (ERD).
- Script SQL database.
- Dokumentasi endpoint API.
- Postman Collection atau Swagger.
- Panduan instalasi dan konfigurasi.
- Screenshot dan video demonstrasi aplikasi.

Link dokumentasi API: **[Tambahkan link Postman atau Swagger]**

Link Showcase: **[Tambahkan link Showcase proyek]**

## 👥 Anggota Kelompok

| No. | Nama | NIM |
|---|---|---|
| 1 | Theresia Evalina Barus | 2405181007 |
| 2 | Rosa Xennia Juliana Parapat | 2405181002 |
| 3 | Alya Hakiki | 2405181132 |

## 🎓 Informasi Akademik

**Mata Kuliah:** Manajemen Database Client Server (PLMKB502)

**Program Studi:** D4 Teknologi Rekayasa Perangkat Lunak

**Perguruan Tinggi:** Politeknik Negeri Medan

**Tahun Akademik:** 2026/2027

---

© 2026 API Data Dosen TRPL Kelompok 4. All Rights Reserved.
