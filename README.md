# Laboratorium Pemrograman Berorientasi Objek (PBO) - PHP

Repositori praktikum Pemrograman Berorientasi Objek (PBO) Program Studi Teknik Informatika, Fakultas Sains dan Teknologi, Universitas Muhammadiyah Sukabumi (UMMI).

Memuat modul praktikum terstruktur, latihan terbimbing, pengujian kesalahan sintaks (debugging), dan tugas praktikum mandiri berbasis bahasa pemrograman PHP.

---

## Identitas Mahasiswa

* Nama: Muhamad Mulqi Adiyat Abdilah Ruswandi
* NIM: 2530521082
* Kelas: Teknik Informatika 3C
* Email: muhamadmulqiaar@ummi.ac.id
* Dosen Pengampu: Prajoko, M.Kom

---

## Struktur Direktori

```text
php/
|-- index.php               # Portal utama laboratorium praktikum PBO
|-- README.md               # Dokumentasi umum praktikum PHP
|-- libs/                   # Pustaka pustaka bersama (shared libraries)
|   `-- bootstrap.php       # Inisialisasi identitas mahasiswa, URL resolver, & komponen navbar
`-- pertemuan-02/           # Modul Pertemuan 02: Pengenalan Tools & Sintaks Dasar PHP
    |-- README.md           # Panduan teknis lengkap Pertemuan 02
    |-- index.php           # Portal navigasi utama & Implementasi Hello PHP
    |-- 01_dasar_sintaks.php# Praktik sintaks: Variabel, Percabangan, Loop, & Fungsi
    |-- 02_uji_debugging.php# Modul Bab 8: Simulasi & Analisis Debugging Sintaks
    |-- biodata.php         # Latihan 1 & 5: Kartu Profil Biodata Mahasiswa
    |-- nilai.php           # Latihan 2: Evaluasi Kategori & Predikat Nilai Mahasiswa
    |-- perulangan.php      # Latihan 3: Deret Angka 1-10 & Analisis Bilangan
    |-- fungsi.php          # Latihan 4: Modular Function Luas Bangun Datar
    `-- tugas_kalkulator_servis.php # Tugas Mandiri: Sistem Servis Otomotif
```

---

## Modul Pertemuan Praktikum

| Pertemuan | Modul & Materi | Ringkasan Pembelajaran | Status |
| :---: | :--- | :--- | :---: |
| **02** | [Pertemuan 02: Pengenalan Tools & Sintaks Dasar PHP](./pertemuan-02/) | Penyiapan lingkungan kerja web server lokal (XAMPP/Apache & PHP 8.3), pemahaman arsitektur *server-side* request-response HTTP, penguasaan sintaks dasar (variabel, 5 tipe data dinamis, percabangan *if/elseif/else*, perulangan *for/foreach*, fungsi modular berparameter dengan *return value*), pembiasaan membaca error interpreter (*syntax debugging*), serta tugas mandiri komputasi billing servis otomotif terpadu (*AutoTech Pro*). | Selesai |

### Rincian Modul Pertemuan 02:
Dokumentasi teknis lengkap dapat diakses pada [pertemuan-02/README.md](./pertemuan-02/README.md). File-file yang telah diimplementasikan:
1. [index.php](./pertemuan-02/index.php) - Program pertama "Hello, PHP!" sekaligus portal beranda navigasi modern berbasis Tailwind CSS Browser v4.
2. [01_dasar_sintaks.php](./pertemuan-02/01_dasar_sintaks.php) - Pengujian sintaks dasar PHP: variabel, 5 tipe data, percabangan kondisi, perulangan for, dan fungsi luas bidang.
3. [02_uji_debugging.php](./pertemuan-02/02_uji_debugging.php) - Studi kasus debugging: missing semicolon (;), unclosed curly brace ({}), dan undefined variable beserta penjelasan interpreter.
4. [biodata.php](./pertemuan-02/biodata.php) - Latihan 1 & 5: Kartu identitas mahasiswa digital terstruktur (Muhamad Mulqi Adiyat Abdilah Ruswandi - TI 3C).
5. [nilai.php](./pertemuan-02/nilai.php) - Latihan 2: Penentuan huruf mutu (A, B, C, D, E) dan status kelulusan dengan form uji nilai interaktif.
6. [perulangan.php](./pertemuan-02/perulangan.php) - Latihan 3: Pencetakan deret angka 1 sampai 10, analisis ganjil genap, dan kuadrat nilai.
7. [fungsi.php](./pertemuan-02/fungsi.php) - Latihan 4: Modular function `hitungLuasPersegiPanjang()` dan `hitungKelilingPersegiPanjang()` dengan PHPDoc type-hinting.
8. [tugas_kalkulator_servis.php](./pertemuan-02/tugas_kalkulator_servis.php) - Tugas Mandiri Bab 9: Aplikasi billing servis bengkel mobil AutoTech Pro yang mengintegrasikan variabel 5 tipe data, percabangan diskon/garansi, perulangan inspeksi & proyeksi servis, sanitasi form POST, dan fungsi mandiri finansial.

---

## Lingkungan Pengembangan dan Kebutuhan Sistem

| Perangkat / Tool | Versi / Spesifikasi | Peran Teknis |
| :--- | :--- | :--- |
| PHP Runtime | PHP 8.3+ | Interpreter untuk mengeksekusi instruksi kode PHP |
| Web Server | Apache (via XAMPP / Laragon) | Melayani permintaan HTTP dan menghubungkan request ke runtime PHP |
| Code Editor | Visual Studio Code | Menulis dan mengelola file sumber proyek |
| Web Browser | Google Chrome / Edge / Firefox | Merender dan menampilkan output antarmuka web |
| Styling Framework | Tailwind CSS Browser v4 | Utility-first CSS via CDN pada seluruh antarmuka web |
| Terminal / CLI | PowerShell / CMD | Menjalankan syntax checking (php -l) dan eksekusi skrip |

---

## Panduan Menjalankan Program

### 1. Menggunakan Web Server Lokal (XAMPP / Laragon)
1. Letakkan folder repositori pada direktori document root server:
   * XAMPP: `C:\xampp\htdocs\pbo_php\`
   * Laragon: `C:\laragon\www\pbo_php\`
2. Jalankan Apache pada XAMPP Control Panel.
3. Buka browser dan akses alamat:
   ```text
   http://localhost/pbo_php/php/pertemuan-02/
   ```

### 2. Menggunakan PHP Built-in Server
Jalankan perintah berikut di terminal dari direktori `php/pertemuan-02`:
```bash
php -S localhost:8000
```
Buka peramban di `http://localhost:8000`.

### 3. Pengecekan Sintaks via Terminal (Linting)
Jalankan perintah berikut untuk mengecek error sintaks file PHP:
```bash
php -l php/pertemuan-02/index.php
php -l php/pertemuan-02/tugas_kalkulator_servis.php
```

---

## Informasi Akademik

* Mata Kuliah: Pemrograman Berorientasi Objek
* Program Studi: Teknik Informatika
* Fakultas: Sains dan Teknologi
* Universitas: Universitas Muhammadiyah Sukabumi (UMMI)
* Dosen Pengampu: Prajoko, M.Kom
