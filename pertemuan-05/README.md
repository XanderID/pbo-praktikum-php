# Modul Praktikum 05: Enkapsulasi (Encapsulation)

Repositori praktikum Pemrograman Berorientasi Objek (PBO) Program Studi Teknik Informatika, Fakultas Sains dan Teknologi, Universitas Muhammadiyah Sukabumi (UMMI).

Modul ini berfokus pada pendalaman konsep enkapsulasi: melindungi keadaan (*state*) objek dari modifikasi luar class yang tidak sah, mengontrol hak akses melalui *visibility modifier* (`private`, `protected`, `public`), menerapkan aturan bisnis melalui *getter* dan *setter*, menjaga keabadian (*immutability*) identitas objek (NIM), menerapkan enkapsulasi perilaku (*behavioral encapsulation*), serta merefaktor aplikasi CRUD Mahasiswa berbasis OOP.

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
| [Mahasiswa.php](Mahasiswa.php) | Model entitas Mahasiswa dengan 8 atribut `private`, validasi defensif terpusat pada setter, constructor chaining, dan NIM *immutable* tanpa `setNim()`. |
| [DataMahasiswa.php](DataMahasiswa.php) | Repositori koleksi data objek Mahasiswa berbasis Sesi PHP (`$_SESSION['pbo5_mahasiswa']`) dengan proteksi keunikan NIM dan integritas *key*. |
| [index.php](index.php) | Dashboard CRUD Mahasiswa modern Tailwind CSS v4 palet Royal Navy & Slate, formulir tambah/edit dengan proteksi CSRF, NIM *read-only* saat edit, dan tabel data aktif via Getter. |
| [contoh1.php](contoh1.php) | Percobaan 5.1: Demonstrasi celah manipulasi objek ketika properti dideklarasikan `public` (bypass aturan validasi). |
| [contoh2.php](contoh2.php) | Percobaan 5.2: Proteksi state melalui atribut `private`, `getSemester()`, dan `setSemester()` dengan penolakan nilai di luar rentang 1–14. |
| [contoh3.php](contoh3.php) | Percobaan 5.3: Penerapan *read-only property* pada NIM dari sudut pandang pemakai class (desain immutability). |
| [contoh4.php](contoh4.php) | Percobaan 5.4: Konsolidasi aturan bisnis ganda (sanitasi `trim()`, pengukuran multibyte `mb_strlen()`, dan delegasi constructor ke setter). |
| [contoh5.php](contoh5.php) | Percobaan 5.5: Enkapsulasi berbasis perilaku (*Behavioral Encapsulation*) pada class `Rekening` (`saldo` private, operasi transaksi `setor()` dan `tarik()`). |
| [tugas1_produk.php](tugas1_produk.php) | Tugas 1: Analisis komparatif *access modifier* (`public`, `protected`, `private`) dari dalam class, dari subclass (`ProdukDigital`), dan dari luar class. |
| [tugas2_buku.php](tugas2_buku.php) | Tugas 2: Class `Buku` perpustakaan dengan kode buku read-only, validasi judul min 3 karakter, serta operasi `tambahStok()` dan `kurangiStok()` defensif. |
| [demo_konsep.php](demo_konsep.php) | Runner pengujian otomatis 10 skenario wajib modul praktikum 05 (dapat dieksekusi via terminal CLI `php demo_konsep.php` maupun browser). |

---

## Matriks 10 Skenario Pengujian Wajib

| No. | Skenario Uji | Masukan / Aksi | Hasil yang Diharapkan | Status |
| :---: | :--- | :--- | :--- | :---: |
| 01 | Mahasiswa valid, semester 4 | NIM: 2530521001, Semester: 4 | Objek dibuat dan tersimpan di repositori | SESUAI |
| 02 | NIM kosong / spasi | NIM: `"   "` | Ditolak dengan pesan validasi constructor | SESUAI |
| 03 | Semester -1 (Negatif) | Semester: -1 | Ditolak oleh setter (`InvalidArgumentException`) | SESUAI |
| 04 | Semester 15 (Melampaui 14) | Semester: 15 | Ditolak oleh setter (`InvalidArgumentException`) | SESUAI |
| 05 | Nama kosong / hanya spasi | Nama: `"     "` | Ditolak oleh setter (`InvalidArgumentException`) | SESUAI |
| 06 | Akses langsung `$m->semester` | Sintaks baca luar class | Error akses private (`Fatal Error`) | SESUAI |
| 07 | Edit nama valid | `$m->setNama("Eko Prasetyo Wibowo")` | Data berubah melalui jalur setter yang diizinkan | SESUAI |
| 08 | NIM duplikat pada tambah | Tambah objek kedua dengan NIM sama | Ditolak oleh repository (`return false`) | SESUAI |
| 09 | Hapus mahasiswa | `$repo->hapus("2530521009")` | Hanya record terkait yang dihapus | SESUAI |
| 10 | Refresh browser setelah tambah | Serialisasi & pemulihan sesi PHP | Data tetap tersedia selama Session aktif | SESUAI |

---

## Cara Menjalankan Modul

1. **Menggunakan PHP Built-in Server dari Root Repositori:**
   ```bash
   # Masuk ke direktori php/
   cd PHP/php
   php -S localhost:8000
   ```
   Buka peramban di: `http://localhost:8000/pertemuan-05/`

2. **Eksekusi Pengujian Otomatis via Terminal CLI:**
   ```bash
   php PHP/php/pertemuan-05/demo_konsep.php
   ```
