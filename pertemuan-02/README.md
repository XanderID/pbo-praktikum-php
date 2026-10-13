# Dokumentasi Praktikum PBO - Pertemuan 02
## Topik: Pengenalan Tools dan Bahasa Pemrograman PHP

Dokumentasi modul praktikum Pertemuan 2 mata kuliah Pemrograman Berorientasi Objek (PBO), Program Studi Teknik Informatika, Fakultas Sains dan Teknologi, Universitas Muhammadiyah Sukabumi.

---

## Identitas Mahasiswa

* Nama: Muhamad Mulqi Adiyat Abdilah Ruswandi
* NIM: 2530521082
* Kelas: Teknik Informatika 3C
* Email: muhamadmulqiaar@ummi.ac.id
* Dosen Pengampu: Prajoko, M.Kom

---

## Capaian dan Tujuan Praktikum

Setelah menyelesaikan praktikum ini, mahasiswa diharapkan mampu:
1. Menjelaskan fungsi tools utama pengembangan PHP (Apache, PHP Runtime, VS Code, Browser, Terminal).
2. Menyiapkan dan memverifikasi lingkungan kerja lokal menggunakan XAMPP atau Laragon.
3. Menggunakan Visual Studio Code sebagai editor kode sumber.
4. Menjalankan file PHP melalui web server lokal (localhost) dan terminal CLI.
5. Menulis dan menjalankan sintaks dasar PHP secara tepat (variabel, percabangan, perulangan, dan function).
6. Mengidentifikasi kesalahan sintaksis serta melakukan perbaikan dasar (debugging).

---

## Daftar Berkas Program

| No | Berkas | Kategori | Penjelasan Singkat |
| :---: | :--- | :--- | :--- |
| 1 | `index.php` | Praktik 6.1 & Portal | Program pertama Hello PHP sekaligus dashboard portal navigasi praktikum berbasis Tailwind CSS. |
| 2 | `01_dasar_sintaks.php` | Praktik 6.2 - 6.5 | Eksplorasi sintaks dasar: variabel, 5 tipe data, kondisi if/else, perulangan for, dan fungsi matematika. |
| 3 | `02_uji_debugging.php` | Modul Bab 8 | Studi kasus kesalahan sintaks (missing semicolon, unclosed brace, undefined variable) dan solusinya. |
| 4 | `biodata.php` | Latihan 1 & 5 | Menampilkan profil akademik mahasiswa (Muhamad Mulqi) dalam kartu identitas digital terstruktur. |
| 5 | `nilai.php` | Latihan 2 | Penentuan kategori predikat huruf (A, B, C, D, E) dan kelulusan dengan form uji nilai. |
| 6 | `perulangan.php` | Latihan 3 | Menampilkan angka 1 sampai 10 menggunakan perulangan for beserta analisis ganjil genap. |
| 7 | `fungsi.php` | Latihan 4 | Fungsi modular luas dan keliling persegi panjang dengan passing parameter dan return value. |
| 8 | `tugas_kalkulator_servis.php` | Tugas Mandiri (Bab 9) | Sistem billing servis kendaraan (AutoTech Pro) yang memenuhi seluruh kriteria kelulusan modul. |

---

## Spesifikasi Tugas Praktikum Mandiri (Bab 9)

Aplikasi: Sistem Estimasi Billing Servis Kendaraan (AutoTech Service Pro)

Pemenuhan Ketentuan Modul:
1. Minimal 4 Variabel Berbeda Tipe Data:
   * String: `$namaPelanggan`, `$nomorPolisi`, `$merekKendaraan`, `$kategoriPaket`
   * Integer: `$jarakTempuhKm` (odometer), `$tahunPerakitan`, `$estimasiWaktuJam`
   * Float: `$biayaJasaDasar`, `$biayaSukuCadang`, `$persentasePPN` (11%), `$diskonPersen`
   * Boolean: `$isMemberVip`, `$garansiPabrik`, `$opsiCuciGratis`
   * Array: `$checklistInspeksi` (8 poin pemeriksaan mekanis)
2. Minimal 1 Percabangan:
   * Menentukan biaya jasa dan durasi berdasarkan paket (ringan, berkala, berat).
   * Menentukan skema diskon (Member VIP 15%, Odometer > 50.000 KM 5%, Reguler 0%).
   * Evaluasi masa aktif garansi pabrik kendaraan.
3. Minimal 1 Perulangan:
   * `foreach`: Iterasi 8 poin pemeriksaan teknis mobil.
   * `for loop`: Proyeksi estimasi biaya dan jarak tempuh pada 5 periode servis berkala ke depan.
4. Minimal 1 Function Buatan Sendiri:
   * `hitungTotalBiayaServis($biayaJasa, $biayaPart, $persenDiskon, $tarifPajak)`: Mengembalikan array rincian subtotal, potongan diskon, DPP, PPN, dan grand total.
   * `rekomendasiInspeksi($kilometer)`: Menghasilkan rekomendasi preventif mekanik.
5. Kualitas Kode:
   * Menggunakan utility Tailwind CSS via CDN.
   * Sanitasi input aman dari celah XSS (`htmlspecialchars`).
   * Validasi tipe data dan lolos syntax checking tanpa error.

---

## Panduan Eksekusi

### Mengakses Melalui Browser
Pastikan Apache pada XAMPP dalam keadaan aktif, lalu buka:
```text
http://localhost/pbo_php/php/pertemuan-02/index.php
http://localhost/pbo_php/php/pertemuan-02/biodata.php
http://localhost/pbo_php/php/pertemuan-02/tugas_kalkulator_servis.php
```

### Menguji Melalui Terminal CLI
```bash
php index.php
php 01_dasar_sintaks.php
php tugas_kalkulator_servis.php
```

---

## Pembahasan Pertanyaan Refleksi Modul (Bab 13)

1. Apa fungsi web server lokal dalam menjalankan program PHP?
   Jawaban: Web server lokal (seperti Apache) bertindak sebagai mediator yang menerima permintaan HTTP dari peramban web (browser). Jika berkas yang diminta berekstensi .php, Apache meneruskan berkas tersebut ke PHP Runtime Engine untuk dieksekusi di sisi server (server-side), kemudian mengembalikan hasil akhir berupa kode HTML murni ke peramban pengguna.

2. Apa perbedaan file PHP yang hanya dibuka sebagai file biasa dengan file PHP yang dieksekusi melalui web server?
   Jawaban: Jika berkas PHP dibuka langsung sebagai file statis (protokol file:///), peramban web tidak dapat menafsirkan kode PHP sehingga skrip ditampilkan mentah sebagai teks biasa atau memicu unduhan berkas. Sebaliknya, jika diakses melalui web server (protokol http://localhost/...), web server akan mengeksekusi logika PHP di server terlebih dahulu dan peramban hanya menerima output hasil akhirnya.

3. Apa fungsi tanda $ pada PHP?
   Jawaban: Tanda dollar ($) merupakan penanda sintaksis pengenal variabel (variable sigil) dalam bahasa PHP. Tanda ini memberi tahu parser PHP bahwa kata setelah simbol tersebut merupakan variabel tempat penyimpanan data di memori.

4. Mengapa kemampuan membaca pesan error penting sebelum mempelajari PBO?
   Jawaban: Dalam pemrograman berorientasi objek (PBO), struktur kode lebih kompleks karena melibatkan Class, Object, method, properti, dan enkapsulasi. Menguasai cara membaca pesan kesalahan dasar (seperti Parse Error atau Notice) membiasakan pengembang melakukan diagnosis sistematis terhadap lokasi baris dan penyebab galat secara cepat dan mandiri.

5. Bagian praktikum mana yang paling membutuhkan latihan tambahan?
   Jawaban: Bagian perancangan fungsi modular yang memproses parameter dinamis dan menghubungkannya dengan alur percabangan serta perulangan data array, karena konsep ini merupakan fondasi langsung pembuatan method dalam Class pada PBO.

---

## Checklist Keberhasilan Mahasiswa (Bab 12)

* [x] Dapat membuka localhost tanpa pesan error.
* [x] Dapat membuat dan mengelola file PHP di direktori htdocs.
* [x] Dapat menampilkan output dinamis menggunakan perintah echo.
* [x] Dapat mendeklarasikan variabel dan menggunakan operator dasar.
* [x] Dapat membuat dan mengendalikan alur percabangan (if/elseif/else).
* [x] Dapat membuat struktur perulangan (for dan foreach).
* [x] Dapat membuat function buatan sendiri dengan return value.
* [x] Dapat membaca dan memperbaiki kesalahan sintaksis interpreter PHP secara mandiri.
