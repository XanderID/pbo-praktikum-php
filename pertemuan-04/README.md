# Praktikum Pemrograman Berorientasi Objek - Pertemuan 4

**Modul**: Constructor, Destructor, & Overloading pada PHP 8+  
**Mahasiswa**: Muhamad Mulqi Adiyat Abdilah Ruswandi  
**NIM**: 2530521082  
**Kelas**: Teknik Informatika 3C  
**Program Studi**: Teknik Informatika  
**Fakultas**: Sains dan Teknologi  
**Perguruan Tinggi**: Universitas Muhammadiyah Sukabumi (UMMI)  
**Dosen Pengampu**: Prajoko, M.Kom  

---

## 1. Deskripsi Modul
Modul praktikum ini membahas konsep siklus hidup objek (*object lifecycle*) dan akses dinamis pada PHP 8+. Pembahasan mencakup:
1. **Constructor (`__construct`)**: Inisialisasi status awal objek secara otomatis, penerapan *Constructor Property Promotion*, dan penanganan nilai *default*.
2. **Destructor (`__destruct`)**: Mekanisme pelepasan memori saat siklus hidup objek berakhir, analisis pengaruh referensi ganda (*aliasing*), dan penegasan perbedaan antara destruktor memori dengan operasi *delete* pada CRUD.
3. **Property Overloading**: Pemanfaatan *magic methods* `__set()`, `__get()`, `__isset()`, dan `__unset()` untuk mengelola atribut dinamis secara terkontrol dengan pembatasan izin (*whitelisting*).
4. **Method Overloading**: Pemanfaatan *magic method* `__call()` dan `__callStatic()` untuk menangani pemanggilan method yang tidak dideklarasikan secara dinamis, serta pelemparan `BadMethodCallException`.
5. **Studi Kasus Lanjutan**: Aplikasi CRUD Mahasiswa berbasis OOP murni dengan penyimpanan sementara pada *PHP Session*.

---

## 2. Struktur Berkas Modul Pertemuan 4

| Berkas Program | Peran & Deskripsi |
| :--- | :--- |
| `Mahasiswa.php` | Kelas entitas data mahasiswa dengan *constructor promotion*, validasi awal, *property overloading*, *method overloading*, dan *destructor*. |
| `DataMahasiswa.php` | Kelas repositori pengelola operasi CRUD objek `Mahasiswa` dalam array dan sesi PHP. |
| `index.php` | Halaman utama *dashboard* aplikasi CRUD Mahasiswa berantarmuka Tailwind CSS v4, navigasi terintegrasi, dan proteksi CSRF. |
| `01_constructor.php` | Demonstrasi Percobaan 4.1: *Constructor*, parameter *default*, *strict types*, dan validasi data awal. |
| `02_destructor.php` | Demonstrasi Percobaan 4.2: *Destructor*, pelacakan alur memori heap, pengaruh `unset()`, dan pembuktian *aliasing*. |
| `03_overloading_property.php` | Demonstrasi Percobaan 4.3: Pengujian `__set()`, `__get()`, `__isset()`, `__unset()`, dan *whitelisting*. |
| `04_overloading_method.php` | Demonstrasi Percobaan 4.4: Pengujian `__call()`, `__callStatic()`, dan penanganan `BadMethodCallException`. |
| `05_studi_kasus_buku.php` | Penyelesaian Latihan Mandiri 2-5: Kelas `Buku` perpustakaan dengan siklus hidup lengkap dan *metadata catalog*. |
| `demo_konsep.php` | Skrip uji cepat konsol interaktif yang mendukung eksekusi via CLI (`php demo_konsep.php`) dan *browser*. |

---

## 3. Petunjuk Pengujian

1. **Akses via Web Browser**:
   Buka URL lokal melalui Apache/XAMPP:
   `http://localhost/XLaporan/samples/PHP/php/pertemuan-04/index.php`
2. **Akses via CLI (Command Line)**:
   ```bash
   cd d:\Script\Github\XLaporan\samples\PHP\php\pertemuan-04
   php demo_konsep.php
   ```
