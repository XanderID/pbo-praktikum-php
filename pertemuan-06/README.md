# Modul Praktikum 06: Inheritance (Pewarisan Class)

Repositori praktikum Pemrograman Berorientasi Objek (PBO) Program Studi Teknik Informatika, Fakultas Sains dan Teknologi, Universitas Muhammadiyah Sukabumi (UMMI).

Modul ini berfokus pada konsep inheritance (pewarisan class): memahami relasi *is-a* versus *has-a* (komposisi), deklarasi parent abstract class dan child class menggunakan `extends`, mekanisme *constructor chaining* via `parent::__construct()`, batas enkapsulasi (`private`, `protected`, `public`), *method overriding*, pemanggilan `parent::namaMethod()`, penggunaan `trait` sebagai *horizontal code reuse* (bukan *multiple inheritance*), serta pengembangan aplikasi CRUD Mahasiswa dengan dua varian kategori (*MahasiswaReguler* dan *MahasiswaBeasiswa*) yang dihitung biayanya secara polimorfis.

---

## Identitas Mahasiswa

* Nama: Muhamad Mulqi Adiyat Abdilah Ruswandi
* NIM: 2530521082
* Kelas: Teknik Informatika 3C
* Dosen Pengampu: Prajoko, M.Kom
* Institusi: Universitas Muhammadiyah Sukabumi (UMMI)

---

## Daftar Berkas Program

| Berkas | Peran / Deskripsi |
| :--- | :--- |
| [Mahasiswa.php](Mahasiswa.php) | Superclass abstrak Mahasiswa yang mewariskan properti dasar (`nim`, `nama`, `prodi`, `semester`), validasi identitas, serta dua method abstrak: `hitungBiaya(): int` dan `getJenis(): string`. |
| [MahasiswaReguler.php](MahasiswaReguler.php) | Subclass turunan Mahasiswa yang mengelola properti `ukt`, menerapkan constructor chaining, dan meng-override `hitungBiaya()` (UKT penuh). |
| [MahasiswaBeasiswa.php](MahasiswaBeasiswa.php) | Subclass turunan Mahasiswa yang mengelola `ukt` dan `potonganPersen` (0–100%), serta meng-override `hitungBiaya()` menggunakan rumus pembagian bulat `intdiv()`. |
| [DataMahasiswa.php](DataMahasiswa.php) | Repositori polimorfis penyimpan objek bertipe `Mahasiswa` berbasis Sesi PHP (`$_SESSION['pbo6_mahasiswa']`) yang mendukung pergantian kategori (Reguler <-> Beasiswa) pada NIM yang sama. |
| [index.php](index.php) | Dashboard CRUD Mahasiswa berbasis inheritance dengan Tailwind CSS v4, radio/select jenis mahasiswa dengan input potongan dinamis via JavaScript, tabel data polimorfis, proteksi CSRF, dan flash message. |
| [contoh1.php](contoh1.php) | Percobaan 6.1: Penggunaan keyword `extends` untuk mewariskan method dan constructor parent secara otomatis. |
| [contoh2.php](contoh2.php) | Percobaan 6.2: Penerapan constructor child dan pemanggilan eksplisit `parent::__construct()` untuk mencegah uninitialized properties. |
| [contoh3.php](contoh3.php) | Percobaan 6.3: Perbedaan ruang lingkup `private` vs `protected` dalam hierarki pewarisan class. |
| [contoh4.php](contoh4.php) | Percobaan 6.4: Konsep *method overriding* pada subclass serta perbedaannya dengan *method overloading* PHP. |
| [contoh5.php](contoh5.php) | Percobaan 6.5: Kombinasi pemanggilan `parent::namaMethod()` dan penggunaan `trait` (memperjelas PHP menganut single class inheritance). |
| [tugas1_diagram.php](tugas1_diagram.php) | Tugas 1: Diagram struktur class UML (Mahasiswa, Reguler, Beasiswa), 3 alasan pemilihan desain, dan perbandingan access modifier. |
| [tugas2_pegawai.php](tugas2_pegawai.php) | Tugas 2: Implementasi inheritance sistem penggajian (Parent abstract `Pegawai` dengan turunan `PegawaiTetap` dan `PegawaiKontrak`). |
| [tugas4_analisis.php](tugas4_analisis.php) | Tugas 4: Analisis relasi *is-a* vs *has-a* pada 4 skenario praktikum serta pembahasan antipattern *misused inheritance* dan solusinya. |
| [demo_konsep.php](demo_konsep.php) | Runner pengujian otomatis 12 skenario wajib modul praktikum 06 (dapat dieksekusi via terminal CLI `php demo_konsep.php` maupun browser). |

---

## Matriks 12 Skenario Pengujian Wajib

| No. | Skenario Uji | Masukan / Aksi | Hasil yang Diharapkan | Status |
| :---: | :--- | :--- | :--- | :---: |
| 01 | Tambah Reguler UKT 5.000.000 | Reguler, UKT: 5.000.000 | Biaya akhir 5.000.000 | SESUAI |
| 02 | Tambah Beasiswa UKT 5jt, pot 60% | Beasiswa, UKT: 5.000.000, Potongan: 60% | Biaya akhir 2.000.000 | SESUAI |
| 03 | NIM kosong / spasi | NIM: `"   "` | Ditolak parent constructor | SESUAI |
| 04 | Semester 0 atau 15 | Semester: 15 | Ditolak parent constructor | SESUAI |
| 05 | UKT -100 (Negatif) | UKT: -100 | Ditolak child constructor | SESUAI |
| 06 | Potongan 120% (> 100%) | Potongan: 120% | Ditolak child constructor | SESUAI |
| 07 | NIM duplikat | Tambah objek kedua dengan NIM sama | Ditolak repository | SESUAI |
| 08 | Edit Reguler jadi Beasiswa (NIM sama) | Ubah tipe objek pada NIM sama | Jenis berubah; data tetap satu record | SESUAI |
| 09 | Edit dengan NIM berbeda | Ubah record dgn objek beda NIM | Ditolak repository (NIM immutable) | SESUAI |
| 10 | Hapus satu record | `$repo->hapus("2530521010")` | Record lain tetap tersedia | SESUAI |
| 11 | Refresh browser selama Session aktif | Simulasi serialisasi sesi PHP | Data tetap ada & polimorfisme terjaga | SESUAI |
| 12 | Akses `$m->nim` langsung | Akses properti private dari luar | Ditolak karena private (Fatal Error) | SESUAI |

---

## Cara Menjalankan Modul

1. **Menggunakan PHP Built-in Server dari Root Repositori:**
   ```bash
   cd PHP/php
   php -S localhost:8000
   ```
   Buka peramban di: `http://localhost:8000/pertemuan-06/`

2. **Eksekusi Pengujian Otomatis via Terminal CLI:**
   ```bash
   php PHP/php/pertemuan-06/demo_konsep.php
   ```
