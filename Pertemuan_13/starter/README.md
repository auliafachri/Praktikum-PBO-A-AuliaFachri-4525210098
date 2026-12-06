# LAPORAN PRAKTIKUM PEMROGRAMAN BERBASIS OBJEK 

| Informasi Praktikan | Keterangan |
| :--- | :--- |
| **Nama** | Aulia Fachri |
| **NPM** | 4525210098 |
| **Kelas** | A |
| **Mata Kuliah** | Pemrograman Berbasis Objek (PBO) |
| **Pertemuan** | 13 - Menelusuri dan Memodifikasi Aplikasi Laravel  |
| **Tanggal** | 26 November 2026 |

### 1. Deskripsi Project

Project ini merupakan aplikasi perpustakaan berbasis Laravel yang menggunakan database MySQL. Project menyediakan API untuk mengambil dan menambahkan data buku.

Teknologi yang digunakan:
- PHP 8.4.26
- Laravel 12.74.0
- MySQL
- Composer
- Thunder Client

### 2. Panduan Instalasi

**A. Persiapan**

Pastikan perangkat sudah memiliki:
- PHP
- Composer
- MySQL dan XAMPP

**B. Buka folder project**

Buka terminal VS Code pada folder utama `PerpustakaanUnivPancasilaApp`.

**C. Install dependency**

Jalankan perintah:

```bash
composer install
```

**D. Konfigurasi file environment**

Salin file `.env.example` menjadi `.env`.

Atur konfigurasi database MySQL pada file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=perpustakaan
DB_USERNAME=root
DB_PASSWORD=
```

Buat database dengan nama `perpustakaan` melalui phpMyAdmin.

**E. Generate application key**

```bash
php artisan key:generate
```

### 3. Panduan Menjalankan Laravel

**A. Menjalankan migration**

```bash
php artisan migrate
```

**B. Mengisi data awal database**

```bash
php artisan db:seed
```

Seeder yang digunakan:
- AnggotaSeeder
- BukuSeeder

**C. Menjalankan server**

Pada project ini server dijalankan menggunakan PHP Development Server:

```bash
php -S 127.0.0.1:9000 -t public public/index.php
```

### 4. Daftar Route API

File konfigurasi route API berada di:

`routes/api.php`

Route yang digunakan:

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/buku/get` | Mengambil seluruh data buku |
| POST | `/api/buku/create` | Menambahkan data buku |

### 5. Dokumentasi Screenshot Route API

Screenshot isi file `routes/api.php`:

<img width="959" height="566" alt="Screenshot 2026-11-28 223358" src="https://github.com/user-attachments/assets/b46c87bf-53cf-4fcc-b5f0-d957a8840539" />

### 6. Hasil Pengujian API

Pengujian API dilakukan menggunakan extension Thunder Client pada Visual Studio Code.

#### A. Pengujian GET Buku

- Method: GET
- Endpoint: `http://127.0.0.1:9000/api/buku/get`
- Hasil: Berhasil
- Status HTTP: 200 OK

API berhasil mengambil daftar buku dari database MySQL dalam format JSON.

<img width="921" height="246" alt="Screenshot 2026-11-28 223302" src="https://github.com/user-attachments/assets/9400b414-590b-47cc-8d2b-6a6c991e5b00" />

#### B. Pengujian POST Tambah Buku

- Method: POST
- Endpoint: `http://127.0.0.1:9000/api/buku/create`
- Hasil: Berhasil
- Status HTTP: 201 Created

Data yang dikirim:

```json
{
    "isbn": "12345",
    "nama_penulis": "Andrea Hirata",
    "title": "Laskar Pelangi",
    "jumlah_eksamplar": 150
}
```

API berhasil menambahkan data buku ke database dengan ID 22.

<img width="921" height="491" alt="Screenshot 2026-11-28 223240" src="https://github.com/user-attachments/assets/9360f2bf-7176-43c4-9e4d-d0125743eac4" />

#### C. Verifikasi Data Setelah POST

Setelah proses POST berhasil, dilakukan pengujian GET kembali untuk memastikan data buku sudah tersimpan.

- Method: GET
- Endpoint: `http://127.0.0.1:9000/api/buku/get`
- Hasil: Berhasil
- Status HTTP: 200 OK

Data buku dengan ISBN `12345` dan ID `22` berhasil ditemukan pada hasil response JSON.

<img width="921" height="246" alt="Screenshot 2026-11-28 223302" src="https://github.com/user-attachments/assets/0b4e6679-5acc-4e03-88c9-02989d97fd9a" />

### 7. Kesimpulan

Berdasarkan hasil praktikum, aplikasi perpustakaan berbasis Laravel berhasil dijalankan dan terhubung dengan database MySQL.

Proses migration dan seeder berhasil dilakukan. Pengujian API menggunakan Thunder Client juga menunjukkan bahwa endpoint GET dapat mengambil data buku dan endpoint POST dapat menambahkan data buku ke database dengan berhasil.
