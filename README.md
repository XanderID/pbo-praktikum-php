# Laboratorium Pemrograman Berorientasi Objek (PBO) - PHP

Repositori praktikum Pemrograman Berorientasi Objek (PBO) Program Studi Teknik Informatika, Fakultas Sains dan Teknologi, Universitas Muhammadiyah Sukabumi (UMMI).

Memuat modul praktikum terstruktur, latihan terbimbing, pengujian kesalahan sintaks (debugging), studi kasus berorientasi objek, dan tugas praktikum mandiri berbasis bahasa pemrograman PHP.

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
|-- index.php                           # Portal utama laboratorium praktikum PBO (daftar seluruh modul)
|-- README.md                           # Dokumentasi umum praktikum PHP
|-- libs/                               # Pustaka bersama (shared libraries)
|   `-- bootstrap.php                   # Inisialisasi identitas, URL resolver, navigasi & palet UI
|-- pertemuan-02/                       # Modul Pertemuan 02: Pengenalan Tools & Sintaks Dasar PHP
|   |-- README.md                       # Panduan teknis lengkap Pertemuan 02
|   |-- index.php                       # Portal navigasi modul & Program Hello PHP
|   |-- 01_dasar_sintaks.php            # Praktik sintaks: Variabel, Tipe Data, Percabangan, Loop, & Fungsi
|   |-- 02_uji_debugging.php            # Simulasi & Analisis Debugging Sintaks PHP
|   |-- biodata.php                     # Latihan 1 & 5: Kartu Profil Biodata Mahasiswa
|   |-- nilai.php                       # Latihan 2: Evaluasi Kategori & Predikat Nilai Mahasiswa
|   |-- perulangan.php                  # Latihan 3: Deret Angka 1-10 & Analisis Bilangan
|   |-- fungsi.php                      # Latihan 4: Modular Function Luas Bangun Datar
|   `-- tugas_kalkulator_servis.php     # Tugas Mandiri: Sistem Servis Otomotif AutoTech Pro
`-- pertemuan-04/                       # Modul Pertemuan 04: Constructor, Destructor, & Overloading
    |-- README.md                       # Panduan teknis lengkap Pertemuan 04
    |-- index.php                       # Dashboard utama CRUD Mahasiswa PBO berbasis Session & CSRF
    |-- Mahasiswa.php                   # Model entitas Mahasiswa (Constructor Promotion, Destructor, Overloading)
    |-- DataMahasiswa.php               # Repositori CRUD koleksi objek Mahasiswa
    |-- 01_constructor.php              # Percobaan 4.1: Constructor & Nilai Default Parameter
    |-- 02_destructor.php               # Percobaan 4.2: Destructor, Object Lifetime, & Heap Memory
    |-- 03_overloading_property.php     # Percobaan 4.3: Property Overloading (__set, __get, __isset, __unset)
    |-- 04_overloading_method.php       # Percobaan 4.4: Method Overloading (__call, __callStatic)
    |-- 05_studi_kasus_buku.php         # Latihan Mandiri: Manajemen Katalog Buku Perpustakaan
    `-- demo_konsep.php                 # Runner uji cepat konsol CLI dan web
```

---

## Modul Pertemuan Praktikum

| Pertemuan | Modul & Materi | Ringkasan Pembelajaran | Status |
| :---: | :--- | :--- | :--- |
| **02** | [Pertemuan 02: Pengenalan Tools & Sintaks Dasar PHP](./pertemuan-02/) | Penyiapan lingkungan kerja web server lokal (Apache & PHP 8.3), pemahaman arsitektur server-side HTTP, penguasaan sintaks dasar (variabel, 5 tipe data dinamis, percabangan if/elseif/else, perulangan for/foreach, fungsi modular berparameter dengan return value), pembiasaan membaca error interpreter (syntax debugging), serta tugas mandiri komputasi billing servis otomotif terpadu (AutoTech Pro). | Selesai |
| **04** | [Pertemuan 04: Constructor, Destructor, & Overloading](./pertemuan-04/) | Pendalaman siklus hidup objek pada memori heap PHP: inisialisasi instan via Constructor Property Promotion (PHP 8+) dengan validasi defensif parameter awal, pembebasan memori otomatis oleh Garbage Collector via Destructor (__destruct), pembuktian object aliasing reference counter, implementasi dynamic property overloading (__set, __get, __isset, __unset) dengan whitelist atribut, dynamic method overloading (__call, __callStatic), serta implementasi aplikasi CRUD Mahasiswa berbasis OOP dan studi kasus perpustakaan (Buku). | Selesai |

---

### Rincian Modul Pertemuan 02

Dokumentasi teknis lengkap dapat diakses pada [pertemuan-02/README.md](./pertemuan-02/README.md). Berkas yang telah diimplementasikan:
1. [index.php](./pertemuan-02/index.php) - Program pertama "Hello, PHP!" sekaligus portal beranda navigasi modern berbasis Tailwind CSS Browser v4.
2. [01_dasar_sintaks.php](./pertemuan-02/01_dasar_sintaks.php) - Pengujian sintaks dasar PHP: variabel, 5 tipe data, percabangan kondisi, perulangan for, dan fungsi luas bidang.
3. [02_uji_debugging.php](./pertemuan-02/02_uji_debugging.php) - Studi kasus debugging: missing semicolon (;), unclosed curly brace ({}), dan undefined variable beserta penjelasan interpreter.
4. [biodata.php](./pertemuan-02/biodata.php) - Latihan 1 & 5: Kartu identitas mahasiswa digital terstruktur (Muhamad Mulqi Adiyat Abdilah Ruswandi - TI 3C).
5. [nilai.php](./pertemuan-02/nilai.php) - Latihan 2: Penentuan huruf mutu (A, B, C, D, E) dan status kelulusan dengan form uji nilai interaktif.
6. [perulangan.php](./pertemuan-02/perulangan.php) - Latihan 3: Pencetakan deret angka 1 sampai 10, analisis ganjil genap, dan kuadrat nilai.
7. [fungsi.php](./pertemuan-02/fungsi.php) - Latihan 4: Modular function `hitungLuasPersegiPanjang()` dan `hitungKelilingPersegiPanjang()` dengan PHPDoc type-hinting.
8. [tugas_kalkulator_servis.php](./pertemuan-02/tugas_kalkulator_servis.php) - Tugas Mandiri Bab 9: Aplikasi billing servis bengkel mobil AutoTech Pro yang mengintegrasikan variabel 5 tipe data, percabangan diskon/garansi, perulangan inspeksi & proyeksi servis, sanitasi form POST, dan fungsi mandiri finansial.

---

### Rincian Modul Pertemuan 04

Dokumentasi teknis lengkap dapat diakses pada [pertemuan-04/README.md](./pertemuan-04/README.md). Berkas yang telah diimplementasikan:
1. [Mahasiswa.php](./pertemuan-04/Mahasiswa.php) - Model kelas entitas objek mahasiswa dengan Constructor Property Promotion (PHP 8+), validasi defensif parameter awal (NIM numerik, batas semester 1-14), property overloading (`__set`, `__get`, `__isset`, `__unset`) berbasis whitelist atribut tambahan, method overloading (`__call`), dan demonstrasi siklus hidup `__destruct()`.
2. [DataMahasiswa.php](./pertemuan-04/DataMahasiswa.php) - Repositori koleksi data mahasiswa berbasis session PHP (`$_SESSION['pbo4_mahasiswa']`) yang menyediakan operasi Create, Read, Update, Delete secara berorientasi objek murni.
3. [index.php](./pertemuan-04/index.php) - Dashboard utama CRUD Mahasiswa berantarmuka modern Tailwind CSS v4 palet Royal Navy & Slate, dilengkapi formulir input/edit interaktif, proteksi CSRF token, alert flash message, badge semester dinamis, dan tabel data aktif.
4. [01_constructor.php](./pertemuan-04/01_constructor.php) - Percobaan 4.1: Inisialisasi objek instan melalui constructor, penetapan nilai default parameter (semester = 1, fakultas = Sains dan Teknologi), serta pengujian penolakan semester 16 melalui `InvalidArgumentException`.
5. [02_destructor.php](./pertemuan-04/02_destructor.php) - Percobaan 4.2: Siklus hidup objek, pemicuan destructor saat variabel keluar dari scope atau di-unset, pembuktian object reference aliasing (`$b = $a`), serta penegasan bahwa destructor merupakan mekanisme pembersihan memori garbage collection dan bukan penghapus data bisnis.
6. [03_overloading_property.php](./pertemuan-04/03_overloading_property.php) - Percobaan 4.3: Penanganan properti dinamis melalui magic methods `__set()`, `__get()`, `__isset()`, dan `__unset()` dengan array asosiatif `$atributTambahan` dan daftar whitelist izin atribut.
7. [04_overloading_method.php](./pertemuan-04/04_overloading_method.php) - Percobaan 4.4: Dynamic method dispatching melalui `__call()` untuk method instance dan `__callStatic()` untuk method statis, memetakan pemanggilan method dinamis seperti `cetakRingkas()` dan `sapa()`, serta melempar `BadMethodCallException` jika method tidak terdaftar.
8. [05_studi_kasus_buku.php](./pertemuan-04/05_studi_kasus_buku.php) - Penyelesaian Latihan Mandiri: Kelas `Buku` perpustakaan yang mengintegrasikan constructor berparameter, method `tampilInfo()`, `__destruct()` demonstratif dengan pengujian reference aliasing, metadata dinamis via property overloading, dan method dinamis `ringkasanKatalog()`.
9. [demo_konsep.php](./pertemuan-04/demo_konsep.php) - Script konsol CLI terpadu yang dapat dijalankan langsung di terminal (`php demo_konsep.php`) atau dibuka melalui web browser untuk demonstrasi komprehensif seluruh konsep PBO pertemuan 04.

---

## Lingkungan Pengembangan dan Kebutuhan Sistem

| Perangkat / Tool | Versi / Spesifikasi | Peran Teknis |
| :--- | :--- | :--- |
| PHP Runtime | PHP 8.2+ / PHP 8.3+ | Interpreter pengeksekusi kode PHP (fitur Constructor Property Promotion memerlukan PHP 8.0+) |
| Web Server | Apache (via XAMPP / Laragon) | Melayani permintaan HTTP dan menghubungkan request ke runtime PHP |
| Code Editor | Visual Studio Code | Menulis dan mengelola file sumber proyek |
| Web Browser | Google Chrome / Edge / Firefox | Merender dan menampilkan output antarmuka web |
| Styling Framework | Tailwind CSS Browser v4 | Utility-first CSS via CDN pada seluruh antarmuka web |
| Terminal / CLI | PowerShell / CMD / Bash | Menjalankan syntax checking (php -l) dan eksekusi skrip CLI |

---

## Panduan Menjalankan Program

### 1. Menggunakan PHP Built-in Server (Sangat Direkomendasikan)

Direkomendasikan menjalankan server langsung dari **root repositori `php/`** agar portal utama, pustaka bersama (`libs/bootstrap.php`), dan navigasi antarmodul dapat terhubung sempurna.

Buka terminal pada direktori `php/` repositori ini, lalu jalankan:
```bash
php -S localhost:8000
```

Setelah server aktif, buka peramban web dan akses:
* **Portal Utama (Semua Modul)**:
  ```text
  http://localhost:8000/
  ```
* **Akses Langsung per Pertemuan**:
  * Modul Pertemuan 02: `http://localhost:8000/pertemuan-02/`
  * Modul Pertemuan 04: `http://localhost:8000/pertemuan-04/`

#### Opsi Alternatif: Menjalankan Khusus per Modul Tertentu
Jika ingin menjalankan web server lokal langsung di dalam folder pertemuan tertentu:
```bash
# Menjalankan khusus modul Pertemuan 02
cd pertemuan-02
php -S localhost:8000

# Menjalankan khusus modul Pertemuan 04
cd pertemuan-04
php -S localhost:8000
```
*(Buka `http://localhost:8000` pada peramban).*

---

### 2. Menggunakan Web Server Lokal (XAMPP / Laragon)

1. Letakkan folder repositori pada direktori document root server:
   * **XAMPP**: `C:\xampp\htdocs\pbo_php\`
   * **Laragon**: `C:\laragon\www\pbo_php\`
2. Jalankan service Apache melalui XAMPP Control Panel atau Laragon Dashboard.
3. Buka peramban web dan akses alamat:
   * **Portal Utama**:
     ```text
     http://localhost/pbo_php/
     ```
   * **Modul Pertemuan 02**:
     ```text
     http://localhost/pbo_php/pertemuan-02/
     ```
   * **Modul Pertemuan 04**:
     ```text
     http://localhost/pbo_php/pertemuan-04/
     ```

---

### 3. Pengecekan Sintaks via Terminal (Linting)

Jalankan perintah berikut pada terminal dari direktori `php/` untuk memastikan integritas sintaks seluruh berkas PHP:

```bash
# Pengecekan modul Pertemuan 02
php -l pertemuan-02/index.php
php -l pertemuan-02/tugas_kalkulator_servis.php

# Pengecekan modul Pertemuan 04
php -l pertemuan-04/Mahasiswa.php
php -l pertemuan-04/DataMahasiswa.php
php -l pertemuan-04/index.php
php -l pertemuan-04/01_constructor.php
php -l pertemuan-04/02_destructor.php
php -l pertemuan-04/03_overloading_property.php
php -l pertemuan-04/04_overloading_method.php
php -l pertemuan-04/05_studi_kasus_buku.php
```

---

### 4. Eksekusi Skrip Pengujian Cepat via CLI

Modul Pertemuan 04 menyediakan pengujian konsol tanpa melalui web browser:

```bash
# Dari direktori php/
php pertemuan-04/demo_konsep.php

# Atau masuk ke direktori pertemuan-04
cd pertemuan-04
php demo_konsep.php
```

---

## Informasi Akademik

* Mata Kuliah: Pemrograman Berorientasi Objek
* Program Studi: Teknik Informatika
* Fakultas: Sains dan Teknologi
* Universitas: Universitas Muhammadiyah Sukabumi (UMMI)
* Dosen Pengampu: Prajoko, M.Kom
