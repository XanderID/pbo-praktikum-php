# Modul Pertemuan 10: Final and Friend dalam PHP

Repositori Resmi Praktikum PBO: [https://github.com/XanderID/pbo-praktikum-php](https://github.com/XanderID/pbo-praktikum-php)  
Mata Kuliah: Pemrograman Berorientasi Objek (3 SKS)  
Bahasa: PHP 8+  
Institusi: Program Studi Teknik Informatika, Fakultas Sains dan Teknologi, Universitas Muhammadiyah Sukabumi (UMMI)  
Dosen Pengampu: Prajoko, M.Kom.  
Mahasiswa: Muhamad Mulqi Adiyat Abdilah Ruswandi (NIM: 2530521082)

---

## 1. Deskripsi Modul
Modul Pertemuan 10 membahas mekanisme pembatasan pewarisan dan overriding menggunakan kata kunci `final` (*Final Class* dan *Final Method*), integrasi `final` bersama *Polymorphism*, perlindungan properti `private` (*Encapsulation*), serta pemahaman konsep *Friend* dan alternatif interaksinya pada PHP 8+ melalui *public method* (getter) karena PHP tidak memiliki keyword `friend` seperti C++.

---

## 2. Tujuan Pembelajaran
1. Memahami penggunaan dan batasan **Final Class** (`final class`) yang tetap dapat diinstansiasi namun dilarang diwariskan.
2. Memahami penggunaan dan batasan **Final Method** (`final public function`) yang diwariskan namun dilarang di-override oleh subclass.
3. Menggabungkan method `final` dan method polimorfis dalam satu hierarki pewarisan.
4. Memahami konsep hak akses khusus *Friend* pada bahasa seperti C++ serta batasan PHP yang mengandalkan `public` getter sebagai alternatif terbuka.
5. Menganalisis pesan kesalahan PHP (`cannot extend final class`, `Cannot override final method`, `Cannot access private property`) secara terisolasi dan aman.
6. Mengimplementasikan sistem data pegawai (`Pegawai`, `PegawaiTetap`, `PegawaiKontrak`, `final class LaporanPegawai`) beserta dashboard CRUD polimorfis berbasis sesi PHP.

---

## 3. Struktur Berkas Direktori
```text
pertemuan-10/
├── Pegawai.php                 # Parent class entitas Pegawai (private nip/nama, final getNip, hitungGaji)
├── PegawaiTetap.php            # Subclass pegawai tetap (overriding hitungGaji: gajiPokok + tunjanganTetap)
├── PegawaiKontrak.php          # Subclass pegawai kontrak (overriding hitungGaji: honorDasar + bonusKontrak)
├── LaporanPegawai.php          # Final class pelaporan polimorfis berbasis getter public
├── PegawaiRepository.php       # Repositori CRUD Pegawai berbasis $_SESSION['pbo10_pegawai']
├── index.php                   # Dashboard CRUD Pegawai & Sandbox Eksperimen Final/Friend
├── demo_konsep.php             # Runner pengujian otomatis 12 skenario (T01 - T12) CLI & Web
├── 01_class_biasa.php          # Eksperimen 1: Inheritance dan overriding (Kendaraan -> Mobil)
├── 02_final_class.php          # Eksperimen 2: Pembatasan inheritance (final class Kendaraan)
├── 03_final_method.php         # Eksperimen 3: Pembatasan overriding (final public function peraturan)
├── 04_final_polymorphism.php   # Eksperimen 4: Sinergi final & polymorphism (+ class Sapi)
├── 05_private_access.php       # Eksperimen 5: Pembatasan akses properti private & getter
├── 06_friend_alternatif.php    # Eksperimen 6: Interaksi antar-class via getter (Dosen -> Mahasiswa)
├── 07_integrasi_mahasiswa.php  # Eksperimen 7: Integrasi data UKT Mahasiswa & LaporanMahasiswa
├── 08_tugas_pegawai.php        # Tugas Mandiri: Program berdiri sendiri Data Pegawai & LaporanPegawai
└── README.md                   # Dokumentasi teknis resmi modul pertemuan 10
```

---

## 4. Panduan Menjalankan Program

### A. Melalui PHP Built-in Server (Direkomendasikan)
Jalankan dari direktori `php/`:
```bash
php -S localhost:8000
```
Akses via browser:
- Dashboard Modul 10: `http://localhost:8000/pertemuan-10/`
- Konsol Uji 12 Skenario: `http://localhost:8000/pertemuan-10/demo_konsep.php`
- Eksperimen 01–08: `http://localhost:8000/pertemuan-10/01_class_biasa.php` s/d `08_tugas_pegawai.php`

### B. Melalui Terminal CLI
```bash
php pertemuan-10/demo_konsep.php
php pertemuan-10/01_class_biasa.php
php pertemuan-10/02_final_class.php
php pertemuan-10/03_final_method.php
php pertemuan-10/04_final_polymorphism.php
php pertemuan-10/05_private_access.php
php pertemuan-10/06_friend_alternatif.php
php pertemuan-10/07_integrasi_mahasiswa.php
php pertemuan-10/08_tugas_pegawai.php
```
