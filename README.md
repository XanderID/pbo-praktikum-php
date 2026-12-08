# Laboratorium Pemrograman Berorientasi Objek (PBO) - PHP

Repositori praktikum Pemrograman Berorientasi Objek (PBO) Program Studi Teknik Informatika, Fakultas Sains dan Teknologi, Universitas Muhammadiyah Sukabumi (UMMI).

Memuat modul praktikum terstruktur, latihan terbimbing, pengujian kesalahan sintaks (debugging), studi kasus berorientasi objek, enkapsulasi, hierarki pewarisan class (inheritance), dan tugas praktikum mandiri berbasis bahasa pemrograman PHP.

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
|-- README.md                           # Dokumentasi umum repositori praktikum PHP
|-- libs/                               # Pustaka bersama (shared libraries)
|   `-- bootstrap.php                   # Inisialisasi identitas, URL resolver, navigasi & palet UI
|-- pertemuan-02/                       # Modul 02: Pengenalan Tools & Sintaks Dasar PHP
|   |-- README.md                       # Panduan teknis lengkap Pertemuan 02
|   |-- index.php                       # Portal navigasi modul & Program Hello PHP
|   |-- 01_dasar_sintaks.php            # Praktik sintaks: Variabel, Tipe Data, Percabangan, Loop, & Fungsi
|   |-- 02_uji_debugging.php            # Simulasi & Analisis Debugging Sintaks PHP
|   |-- biodata.php                     # Latihan 1 & 5: Kartu Profil Biodata Mahasiswa
|   |-- nilai.php                       # Latihan 2: Evaluasi Kategori & Predikat Nilai Mahasiswa
|   |-- perulangan.php                  # Latihan 3: Deret Angka 1-10 & Analisis Bilangan
|   |-- fungsi.php                      # Latihan 4: Modular Function Luas Bangun Datar
|   `-- tugas_kalkulator_servis.php     # Tugas Mandiri: Sistem Servis Otomotif AutoTech Pro
|-- pertemuan-04/                       # Modul 04: Constructor, Destructor, & Overloading
|   |-- README.md                       # Panduan teknis lengkap Pertemuan 04
|   |-- index.php                       # Dashboard utama CRUD Mahasiswa PBO berbasis Session & CSRF
|   |-- Mahasiswa.php                   # Model entitas Mahasiswa (Constructor Promotion, Destructor, Overloading)
|   |-- DataMahasiswa.php               # Repositori CRUD koleksi objek Mahasiswa
|   |-- 01_constructor.php              # Percobaan 4.1: Constructor & Nilai Default Parameter
|   |-- 02_destructor.php               # Percobaan 4.2: Destructor, Object Lifetime, & Heap Memory
|   |-- 03_overloading_property.php     # Percobaan 4.3: Property Overloading (__set, __get, __isset, __unset)
|   |-- 04_overloading_method.php       # Percobaan 4.4: Method Overloading (__call, __callStatic)
|   |-- 05_studi_kasus_buku.php         # Latihan Mandiri: Manajemen Katalog Buku Perpustakaan
|   `-- demo_konsep.php                 # Runner uji cepat konsol CLI dan web
|-- pertemuan-05/                       # Modul 05: Enkapsulasi (Encapsulation)
|   |-- README.md                       # Panduan teknis lengkap Pertemuan 05
|   |-- index.php                       # Dashboard utama CRUD Mahasiswa Terenkapsulasi (NIM Immutable)
|   |-- Mahasiswa.php                   # Model entitas Mahasiswa dengan 8 atribut private & setter defensif
|   |-- DataMahasiswa.php               # Repositori CRUD Mahasiswa berbasis Session & Getter
|   |-- contoh1.php                     # Percobaan 5.1: Masalah Celah Modifikasi pada Properti Public
|   |-- contoh2.php                     # Percobaan 5.2: Proteksi State via Private, Getter, & Setter
|   |-- contoh3.php                     # Percobaan 5.3: Immutability Identitas (NIM Read-Only tanpa Setter)
|   |-- contoh4.php                     # Percobaan 5.4: Konsolidasi Aturan Bisnis (trim, mb_strlen, rentang)
|   |-- contoh5.php                     # Percobaan 5.5: Enkapsulasi Perilaku Transaksional (Class Rekening)
|   |-- tugas1_produk.php               # Tugas 1: Analisis Access Modifier (public, protected, private)
|   |-- tugas2_buku.php                 # Tugas 2: Manajemen Stok Buku Defensif (tambahStok / kurangiStok)
|   `-- demo_konsep.php                 # Runner pengujian otomatis 10 skenario wajib modul 05
`-- pertemuan-06/                       # Modul 06: Inheritance (Pewarisan Class)
    |-- README.md                       # Panduan teknis lengkap Pertemuan 06
    |-- index.php                       # Dashboard CRUD Mahasiswa Berbasis Inheritance (Reguler & Beasiswa)
    |-- Mahasiswa.php                   # Parent Abstract Class dengan method abstrak hitungBiaya() & getJenis()
    |-- MahasiswaReguler.php            # Child Class Mahasiswa Reguler (Overriding hitungBiaya: UKT penuh)
    |-- MahasiswaBeasiswa.php           # Child Class Mahasiswa Beasiswa (Overriding hitungBiaya: Potongan %)
    |-- DataMahasiswa.php               # Repositori polimorfis penyimpan objek bertipe Mahasiswa
    |-- contoh1.php                     # Percobaan 6.1: Pewarisan Perilaku via Keyword extends
    |-- contoh2.php                     # Percobaan 6.2: Constructor Chaining via parent::__construct()
    |-- contoh3.php                     # Percobaan 6.3: Batas Enkapsulasi Pewarisan (private vs protected)
    |-- contoh4.php                     # Percobaan 6.4: Method Overriding dan Kompatibilitas Signature
    |-- contoh5.php                     # Percobaan 6.5: Pemanggilan parent:: dan Horizontal Code Reuse via Trait
    |-- tugas1_diagram.php              # Tugas 1: Diagram Struktur Class UML dan 3 Alasan Desain
    |-- tugas2_pegawai.php              # Tugas 2: Sistem Kompensasi Pegawai (PegawaiTetap & PegawaiKontrak)
    |-- tugas4_analisis.php             # Tugas 4: Kajian Kritis Relasi Objek IS-A vs HAS-A (Komposisi)
    `-- demo_konsep.php                 # Runner pengujian otomatis 12 skenario wajib modul 06
`-- pertemuan-08/                       # Modul 08: Overloading dan Overriding dalam PHP
    |-- README.md                       # Panduan teknis lengkap Pertemuan 08
    |-- index.php                       # Dashboard CRUD Mahasiswa Polimorfis & Playground Presenter __call()
    |-- Student.php                     # Parent Abstract Class (calculateFee, summary, getCategory)
    |-- RegularStudent.php              # Subclass Reguler (Biaya penuh)
    |-- ScholarshipStudent.php          # Subclass Beasiswa (Diskon persentase 0-100%)
    |-- InternationalStudent.php        # Subclass Mahasiswa Asing (Biaya visa & surcharge kurs)
    |-- StudentPresenter.php            # Presenter berbasis magic method __call() (showData variatif)
    |-- StudentRepository.php           # Repositori CRUD Polimorfis berbasis Session
    |-- contoh1.php                     # Perbandingan Konsep Overloading Java/C++ vs PHP
    |-- contoh2.php                     # Demonstrasi Variadic Parameter (...$numbers)
    |-- contoh3.php                     # Overloading Dinamis PHP via __call()
    |-- contoh4.php                     # Overriding, parent::, dan Subtype Polymorphism
    |-- contoh5.php                     # Pembatasan Kata Kunci final, private, & Signature
    |-- tugas1_variadic.php             # Tugas 1: Analisis Variadic vs Traditional Overloading & Refleksi AST
    |-- tugas2_presenter.php            # Tugas 2: Modifikasi showData(id, name, major) dengan 3 String
    |-- tugas3_international.php        # Tugas 3: Integrasi InternationalStudent ke Repositori
    |-- tugas4_analisis.php             # Tugas 4: Analisis Dampak final, private, Visibilitas, & LSP
    |-- tugas5_refleksi.php             # Tugas 5: Matriks Keputusan Desain (Biasa, Override, __call)
    |-- latihan_kalkulator.php          # Latihan DOCX: Kalkulator 4 Argumen & Uji Exception
    |-- latihan_hewan.php               # Latihan DOCX: Subclass Ayam & Fallback Method Parent
    `-- demo_konsep.php                 # Runner pengujian otomatis 10 skenario wajib modul 08
`-- pertemuan-10/                       # Modul 10: Final and Friend dalam PHP
    |-- README.md                       # Panduan teknis lengkap Pertemuan 10
    |-- index.php                       # Dashboard CRUD Pegawai Polimorfis & Sandbox Final/Friend
    |-- Pegawai.php                     # Parent Class Pegawai (private nip/nama, final getNip, hitungGaji)
    |-- PegawaiTetap.php                # Subclass Pegawai Tetap (overriding hitungGaji)
    |-- PegawaiKontrak.php              # Subclass Pegawai Kontrak (overriding hitungGaji)
    |-- LaporanPegawai.php              # Final Class pelaporan polimorfis berbasis public getter
    |-- PegawaiRepository.php           # Repositori CRUD Pegawai berbasis Session
    |-- 01_class_biasa.php              # Eksperimen 1: Inheritance dan overriding
    |-- 02_final_class.php              # Eksperimen 2: Pembatasan inheritance via final class
    |-- 03_final_method.php             # Eksperimen 3: Pembatasan overriding via final method
    |-- 04_final_polymorphism.php       # Eksperimen 4: Sinergi final & polymorphism (+ Sapi)
    |-- 05_private_access.php           # Eksperimen 5: Pembatasan akses private & getter
    |-- 06_friend_alternatif.php        # Eksperimen 6: Alternatif Friend PHP via public getter
    |-- 07_integrasi_mahasiswa.php      # Eksperimen 7: Integrasi data UKT Mahasiswa
    |-- 08_tugas_pegawai.php            # Tugas Mandiri: Data Pegawai berdiri sendiri
    `-- demo_konsep.php                 # Runner pengujian otomatis 12 skenario wajib modul 10
```

---

## Modul Pertemuan Praktikum

| Pertemuan | Modul & Materi | Ringkasan Pembelajaran | Status |
| :---: | :--- | :--- | :--- |
| **02** | [Pertemuan 02: Pengenalan Tools & Sintaks Dasar PHP](./pertemuan-02/) | Penyiapan lingkungan kerja web server lokal (Apache & PHP 8.3), pemahaman arsitektur server-side HTTP, penguasaan sintaks dasar (variabel, 5 tipe data dinamis, percabangan if/elseif/else, perulangan for/foreach, fungsi modular berparameter dengan return value), pembiasaan membaca error interpreter (syntax debugging), serta tugas mandiri komputasi billing servis otomotif terpadu (AutoTech Pro). | Selesai |
| **04** | [Pertemuan 04: Constructor, Destructor, & Overloading](./pertemuan-04/) | Pendalaman siklus hidup objek pada memori heap PHP: inisialisasi instan via Constructor Property Promotion (PHP 8+) dengan validasi defensif parameter awal, pembebasan memori otomatis oleh Garbage Collector via Destructor (__destruct), pembuktian object aliasing reference counter, implementasi dynamic property overloading (__set, __get, __isset, __unset) dengan whitelist atribut, dynamic method overloading (__call, __callStatic), serta implementasi aplikasi CRUD Mahasiswa berbasis OOP dan studi kasus perpustakaan (Buku). | Selesai |
| **05** | [Pertemuan 05: Enkapsulasi (Encapsulation)](./pertemuan-05/) | Perlindungan integritas state objek dari modifikasi luar class, penguasaan visibility modifier (private, protected, public), perancangan gerbang getter dan setter dengan validasi defensif terpusat, penerapan immutability pada identitas unik (NIM read-only tanpa setNim), enkapsulasi berbasis perilaku bisnis nyata (operasi setor dan tarik pada class Rekening), serta refactoring arsitektur aplikasi CRUD Mahasiswa. | Selesai |
| **06** | [Pertemuan 06: Inheritance (Pewarisan Class)](./pertemuan-06/) | Perancangan arsitektur berorientasi objek menggunakan inheritance: pemahaman hubungan is-a versus has-a (komposisi), superclass abstrak Mahasiswa, subclass MahasiswaReguler dan MahasiswaBeasiswa, constructor chaining parent::__construct(), method overriding hitungBiaya(), pemanfaatan trait sebagai horizontal reuse, serta dashboard CRUD polimorfis. | Selesai |
| **08** | [Pertemuan 08: Overloading dan Overriding dalam PHP](./pertemuan-08/) | Perbedaan konseptual traditional method overloading (Java/C++) vs overloading dinamis PHP via magic method `__call()`, parameter variadic (`...`), runtime subtype polymorphism, subclass `RegularStudent`, `ScholarshipStudent`, dan `InternationalStudent`, aturan pembatasan `final`, `private`, visibilitas, kompatibilitas signature (LSP), serta dashboard CRUD dengan live presenter playground. | Selesai |
| **10** | [Pertemuan 10: Final and Friend dalam PHP](./pertemuan-10/) | Pembatasan pewarisan dan overriding menggunakan `final class` dan `final method`, sinergi `final` dengan polymorphism (`Hewan`), enkapsulasi properti `private`, pemahaman konsep *Friend* dan alternatifnya melalui getter `public` pada PHP, integrasi data UKT mahasiswa (`LaporanMahasiswa`), serta tugas mandiri dan CRUD polimorfis Data Pegawai (`LaporanPegawai`). | Selesai |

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

### Rincian Modul Pertemuan 05

Dokumentasi teknis lengkap dapat diakses pada [pertemuan-05/README.md](./pertemuan-05/README.md). Berkas yang telah diimplementasikan:
1. [Mahasiswa.php](./pertemuan-05/Mahasiswa.php) - Model kelas entitas mahasiswa terenkapsulasi murni dengan 8 atribut `private`, validasi defensif terpusat pada setter, constructor delegasi, dan NIM immutable tanpa `setNim()`.
2. [DataMahasiswa.php](./pertemuan-05/DataMahasiswa.php) - Repositori koleksi data mahasiswa berbasis sesi PHP (`$_SESSION['pbo5_mahasiswa']`) dengan pemanggilan data via method getter dan validasi keunikan NIM.
3. [index.php](./pertemuan-05/index.php) - Dashboard utama CRUD Mahasiswa berantarmuka modern Tailwind CSS v4, input sanitasi, NIM terkunci `readonly` pada mode edit, proteksi CSRF token, dan flash alert.
4. [contoh1.php](./pertemuan-05/contoh1.php) - Percobaan 5.1: Demonstrasi kelemahan properti `public` yang dapat dibypass setelah konstruktor selesai dieksekusi.
5. [contoh2.php](./pertemuan-05/contoh2.php) - Percobaan 5.2: Proteksi keadaan objek via atribut `private`, `getSemester()`, dan `setSemester()` dengan penolakan semester negatif via exception.
6. [contoh3.php](./pertemuan-05/contoh3.php) - Percobaan 5.3: Penerapan *read-only property* pada NIM demi menjaga keutuhan relasi data.
7. [contoh4.php](./pertemuan-05/contoh4.php) - Percobaan 5.4: Konsolidasi dua aturan bisnis (`trim()`, `mb_strlen()` minimal 3 karakter, dan rentang semester 1–14).
8. [contoh5.php](./pertemuan-05/contoh5.php) - Percobaan 5.5: Enkapsulasi berbasis perilaku (*Behavioral Encapsulation*) pada class `Rekening` (`saldo` private, operasi `setor()` dan `tarik()`).
9. [tugas1_produk.php](./pertemuan-05/tugas1_produk.php) - Tugas 1: Analisis komparatif *access modifier* (`public`, `protected`, `private`) dari dalam class, dari subclass (`ProdukDigital`), dan dari global scope.
10. [tugas2_buku.php](./pertemuan-05/tugas2_buku.php) - Tugas 2: Manajemen stok buku defensif dengan validasi judul dan operasi `tambahStok()` / `kurangiStok()`.
11. [demo_konsep.php](./pertemuan-05/demo_konsep.php) - Runner pengujian otomatis 10 skenario wajib modul praktikum 05 (CLI & Web).

---

### Rincian Modul Pertemuan 06

Dokumentasi teknis lengkap dapat diakses pada [pertemuan-06/README.md](./pertemuan-06/README.md). Berkas yang telah diimplementasikan:
1. [Mahasiswa.php](./pertemuan-06/Mahasiswa.php) - Superclass abstrak Mahasiswa yang mewariskan properti dasar (`nim`, `nama`, `prodi`, `semester`), validasi identitas, serta dua method abstrak: `hitungBiaya(): int` dan `getJenis(): string`.
2. [MahasiswaReguler.php](./pertemuan-06/MahasiswaReguler.php) - Subclass turunan Mahasiswa yang mengelola properti `ukt`, menerapkan constructor chaining, dan meng-override `hitungBiaya()` (UKT penuh).
3. [MahasiswaBeasiswa.php](./pertemuan-06/MahasiswaBeasiswa.php) - Subclass turunan Mahasiswa yang mengelola `ukt` dan `potonganPersen` (0–100%), serta meng-override `hitungBiaya()` menggunakan rumus pembagian bulat `intdiv()`.
4. [DataMahasiswa.php](./pertemuan-06/DataMahasiswa.php) - Repositori polimorfis penyimpan objek bertipe `Mahasiswa` berbasis Sesi PHP (`$_SESSION['pbo6_mahasiswa']`) yang mendukung pergantian kategori (Reguler <-> Beasiswa) pada NIM yang sama.
5. [index.php](./pertemuan-06/index.php) - Dashboard CRUD Mahasiswa berbasis inheritance dengan Tailwind CSS v4, radio/select jenis mahasiswa dengan input potongan dinamis via JavaScript, tabel data polimorfis, proteksi CSRF, dan flash message.
6. [contoh1.php](./pertemuan-06/contoh1.php) - Percobaan 6.1: Penggunaan keyword `extends` untuk mewariskan method dan constructor parent secara otomatis.
7. [contoh2.php](./pertemuan-06/contoh2.php) - Percobaan 6.2: Penerapan constructor child dan pemanggilan eksplisit `parent::__construct()` untuk mencegah uninitialized properties.
8. [contoh3.php](./pertemuan-06/contoh3.php) - Percobaan 6.3: Perbedaan ruang lingkup `private` vs `protected` dalam hierarki pewarisan class.
9. [contoh4.php](./pertemuan-06/contoh4.php) - Percobaan 6.4: Konsep *method overriding* pada subclass serta perbedaannya dengan *method overloading* PHP.
10. [contoh5.php](./pertemuan-06/contoh5.php) - Percobaan 6.5: Kombinasi pemanggilan `parent::namaMethod()` dan penggunaan `trait` (memperjelas PHP menganut single class inheritance).
11. [tugas1_diagram.php](./pertemuan-06/tugas1_diagram.php) - Tugas 1: Diagram struktur class UML (Mahasiswa, Reguler, Beasiswa), 3 alasan pemilihan desain, dan perbandingan access modifier.
12. [tugas2_pegawai.php](./pertemuan-06/tugas2_pegawai.php) - Tugas 2: Implementasi inheritance sistem penggajian (Parent abstract `Pegawai` dengan turunan `PegawaiTetap` dan `PegawaiKontrak`).
13. [tugas4_analisis.php](./pertemuan-06/tugas4_analisis.php) - Tugas 4: Analisis relasi *is-a* vs *has-a* pada 4 skenario praktikum serta pembahasan antipattern *misused inheritance* dan solusinya.
14. [demo_konsep.php](./pertemuan-06/demo_konsep.php) - Runner pengujian otomatis 12 skenario wajib modul praktikum 06 (CLI & Web).

---

### Rincian Modul Pertemuan 08

Dokumentasi teknis lengkap dapat diakses pada [pertemuan-08/README.md](./pertemuan-08/README.md). Berkas yang telah diimplementasikan:
1. [Student.php](./pertemuan-08/Student.php) - Superclass abstrak entitas mahasiswa dengan atribut terlindungi (`id`, `name`, `baseFee`), method konkret `summary()`, serta method abstrak `calculateFee(): float` dan `getCategory(): string`.
2. [RegularStudent.php](./pertemuan-08/RegularStudent.php) - Subclass mahasiswa reguler yang meng-override `calculateFee()` (biaya penuh sama dengan base fee).
3. [ScholarshipStudent.php](./pertemuan-08/ScholarshipStudent.php) - Subclass mahasiswa beasiswa yang mengelola properti `discountPercent` (0-100% tervalidasi defensif) dan meng-override `calculateFee()`.
4. [InternationalStudent.php](./pertemuan-08/InternationalStudent.php) - Subclass mahasiswa asing (Tugas 3) yang mengelola `countryOfOrigin`, `visaFee`, dan `exchangeRate`, serta meng-override `calculateFee()` dan `summary()`.
5. [StudentPresenter.php](./pertemuan-08/StudentPresenter.php) - Komponen presentasi berbasis magic method `__call()` yang menangani variasi pemanggilan `showData()` (1, 2, atau 3 parameter string) dan melempar exception defensif.
6. [StudentRepository.php](./pertemuan-08/StudentRepository.php) - Repositori CRUD polimorfis penyimpan objek bertipe `Student` berbasis Session PHP (`$_SESSION['pbo08_students']`).
7. [index.php](./pertemuan-08/index.php) - Dashboard CRUD Mahasiswa modern berbasis Tailwind CSS, dilengkapi formulir input/edit polimorfis, kartu ringkasan metrik, tabel dinamis, proteksi CSRF, dan live presenter playground `__call()`.
8. [contoh1.php](./pertemuan-08/contoh1.php) - Percobaan 8.1: Analisis perbandingan konsep overloading Java, C++, dan PHP.
9. [contoh2.php](./pertemuan-08/contoh2.php) - Percobaan 8.2: Demonstrasi parameter variadic `int ...$numbers` (Skenario T01).
10. [contoh3.php](./pertemuan-08/contoh3.php) - Percobaan 8.3: Overloading dinamis PHP via magic method `__call()` (Skenario T02, T03, T04, T05).
11. [contoh4.php](./pertemuan-08/contoh4.php) - Percobaan 8.4: Overriding method, pemanggilan `parent::summary()`, dan subtype polymorphism (Skenario T06, T07, T08, T09).
12. [contoh5.php](./pertemuan-08/contoh5.php) - Percobaan 8.5: Aturan kata kunci `final`, `private`, visibilitas, dan eksperimen isolasi override final (Skenario T10).
13. [tugas1_variadic.php](./pertemuan-08/tugas1_variadic.php) - Tugas 1: Analisis komparatif variadic parameter vs traditional overloading disertai pembuktian refleksi AST.
14. [tugas2_presenter.php](./pertemuan-08/tugas2_presenter.php) - Tugas 2: Modifikasi `showData(id, name, major)` dengan validasi 3 string dan pengujian kasus ilegal.
15. [tugas3_international.php](./pertemuan-08/tugas3_international.php) - Tugas 3: Integrasi subclass `InternationalStudent` ke repositori CRUD polimorfis tanpa perubahan kode repositori.
16. [tugas4_analisis.php](./pertemuan-08/tugas4_analisis.php) - Tugas 4: Analisis mendalam dampak `final`, `private`, dan aturan penurunan visibilitas.
17. [tugas5_refleksi.php](./pertemuan-08/tugas5_refleksi.php) - Tugas 5: Panduan keputusan desain arsitektur (Method Biasa, Overriding, atau `__call()`).
18. [latihan_kalkulator.php](./pertemuan-08/latihan_kalkulator.php) - Latihan DOCX: Modifikasi kalkulator 4 argumen dan analisis exception `tambah(10)`.
19. [latihan_hewan.php](./pertemuan-08/latihan_hewan.php) - Latihan DOCX: Penambahan subclass `Ayam` dan analisis fallback method parent saat `suara()` di `Kucing` dihapus.
20. [demo_konsep.php](./pertemuan-08/demo_konsep.php) - Runner pengujian otomatis 10 skenario wajib modul 08 (CLI & Web).

---

### Rincian Modul Pertemuan 10

Dokumentasi teknis lengkap dapat diakses pada [pertemuan-10/README.md](./pertemuan-10/README.md). Berkas yang telah diimplementasikan:
1. [Pegawai.php](./pertemuan-10/Pegawai.php) - Parent class entitas pegawai dengan properti `private` (`nip`, `nama`), `protected` (`gajiPokok`), `final public function getNip()`, getter/setter defensif, dan method `hitungGaji()`.
2. [PegawaiTetap.php](./pertemuan-10/PegawaiTetap.php) - Subclass pegawai tetap yang meng-override `hitungGaji()` (`gajiPokok + tunjanganTetap`).
3. [PegawaiKontrak.php](./pertemuan-10/PegawaiKontrak.php) - Subclass pegawai kontrak yang meng-override `hitungGaji()` (`gajiPokok + bonusKontrak`).
4. [LaporanPegawai.php](./pertemuan-10/LaporanPegawai.php) - `final class` pelaporan yang mengakses data melalui public getter dan polymorphism.
5. [PegawaiRepository.php](./pertemuan-10/PegawaiRepository.php) - Repositori CRUD polimorfis berbasis sesi PHP (`$_SESSION['pbo10_pegawai']`).
6. [index.php](./pertemuan-10/index.php) - Dashboard CRUD Pegawai & Sandbox Interaktif Final/Private/Alternatif Friend.
7. [01_class_biasa.php](./pertemuan-10/01_class_biasa.php) s/d [07_integrasi_mahasiswa.php](./pertemuan-10/07_integrasi_mahasiswa.php) - Tujuh eksperimen modul yang berdiri sendiri lengkap dengan uji error terisolasi.
8. [08_tugas_pegawai.php](./pertemuan-10/08_tugas_pegawai.php) - Tugas mandiri Data Pegawai (P001 Andi, P002 Siti, P003 Budi) berdiri sendiri.
9. [demo_konsep.php](./pertemuan-10/demo_konsep.php) - Runner pengujian otomatis 12 skenario wajib modul 10 (CLI & Web).

---

## Lingkungan Pengembangan dan Kebutuhan Sistem

| Perangkat / Tool | Versi / Spesifikasi | Peran Teknis |
| :--- | :--- | :--- |
| PHP Runtime | PHP 8.2+ / PHP 8.3+ | Interpreter pengeksekusi kode PHP (Constructor Property Promotion, Strict Types, Union Types) |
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
  * Modul Pertemuan 05: `http://localhost:8000/pertemuan-05/`
  * Modul Pertemuan 06: `http://localhost:8000/pertemuan-06/`
  * Modul Pertemuan 08: `http://localhost:8000/pertemuan-08/`
  * Modul Pertemuan 10: `http://localhost:8000/pertemuan-10/`

#### Opsi Alternatif: Menjalankan Khusus per Modul Tertentu
Jika ingin menjalankan web server lokal langsung di dalam folder pertemuan tertentu:
```bash
# Menjalankan khusus modul Pertemuan 05
cd pertemuan-05
php -S localhost:8000

# Menjalankan khusus modul Pertemuan 06
cd pertemuan-06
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
   * **Modul Pertemuan 05**:
     ```text
     http://localhost/pbo_php/pertemuan-05/
     ```
   * **Modul Pertemuan 06**:
     ```text
     http://localhost/pbo_php/pertemuan-06/
     ```

---

### 3. Pengecekan Sintaks via Terminal (Linting)

Jalankan perintah berikut pada terminal dari direktori `php/` untuk memastikan integritas sintaks seluruh berkas PHP:

```bash
# Pengecekan modul Pertemuan 05
php -l pertemuan-05/Mahasiswa.php
php -l pertemuan-05/DataMahasiswa.php
php -l pertemuan-05/index.php
php -l pertemuan-05/demo_konsep.php

# Pengecekan modul Pertemuan 06
php -l pertemuan-06/Mahasiswa.php
php -l pertemuan-06/MahasiswaReguler.php
php -l pertemuan-06/MahasiswaBeasiswa.php
php -l pertemuan-06/DataMahasiswa.php
php -l pertemuan-06/index.php
php -l pertemuan-06/demo_konsep.php

# Pengecekan modul Pertemuan 08
php -l pertemuan-08/Student.php
php -l pertemuan-08/RegularStudent.php
php -l pertemuan-08/ScholarshipStudent.php
php -l pertemuan-08/InternationalStudent.php
php -l pertemuan-08/StudentPresenter.php
php -l pertemuan-08/StudentRepository.php
php -l pertemuan-08/index.php
php -l pertemuan-08/demo_konsep.php

# Pengecekan modul Pertemuan 10
php -l pertemuan-10/Pegawai.php
php -l pertemuan-10/PegawaiTetap.php
php -l pertemuan-10/PegawaiKontrak.php
php -l pertemuan-10/LaporanPegawai.php
php -l pertemuan-10/PegawaiRepository.php
php -l pertemuan-10/index.php
php -l pertemuan-10/demo_konsep.php
php -l pertemuan-10/08_tugas_pegawai.php
```

---

### 4. Eksekusi Skrip Pengujian Otomatis via CLI

Pengujian otomatis skenario wajib dapat dijalankan langsung di terminal tanpa membuka web browser:

```bash
# Pengujian modul Pertemuan 05 (10 skenario terverifikasi)
php pertemuan-05/demo_konsep.php

# Pengujian modul Pertemuan 06 (12 skenario terverifikasi)
php pertemuan-06/demo_konsep.php

# Pengujian modul Pertemuan 08 (10 skenario terverifikasi 100%)
php pertemuan-08/demo_konsep.php

# Pengujian modul Pertemuan 10 (12 skenario terverifikasi 100%)
php pertemuan-10/demo_konsep.php
```

---

## Informasi Akademik

* Mata Kuliah: Pemrograman Berorientasi Objek
* Program Studi: Teknik Informatika
* Fakultas: Sains dan Teknologi
* Universitas: Universitas Muhammadiyah Sukabumi (UMMI)
* Dosen Pengampu: Prajoko, M.Kom
