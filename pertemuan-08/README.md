# Modul Pertemuan 08: Overloading dan Overriding dalam PHP

Repositori Resmi Praktikum PBO: [https://github.com/XanderID/pbo-praktikum-php](https://github.com/XanderID/pbo-praktikum-php)  
Mata Kuliah: Pemrograman Berorientasi Objek (3 SKS)  
Bahasa: PHP 8+  
Institusi: Program Studi Teknik Informatika, Fakultas Sains dan Teknologi, Universitas Muhammadiyah Sukabumi (UMMI)  
Dosen Pengampu: Prajoko, M.Kom.  
Mahasiswa: Muhamad Mulqi Adiyat Abdilah Ruswandi (NIM: 2530521082)

---

## 1. Deskripsi Modul
Modul Pertemuan 08 memperdalam pemahaman mengenai bagaimana penamaan method yang sama berhubungan dengan perilaku yang berbeda melalui dua pilar fundamental: **Overloading** dan **Overriding**. Modul ini membedakan secara tegas konsep *traditional method overloading* berbasis signature pada bahasa bertipe statis (seperti Java dan C++) dari mekanisme penanganan dinamis pada PHP yang memanfaatkan *magic method* `__call()` serta parameter variadic (`...`). Selain itu, modul ini mempraktikkan konsep *runtime subtype polymorphism* melalui *inheritance* dan *method overriding* pada entitas mahasiswa.

---

## 2. Tujuan Pembelajaran
1. Menjelaskan perbedaan konseptual antara *method overloading* tradisional dan *method overriding*.
2. Membedakan dukungan resolusi *overload* berbasis *signature* kompilasi (Java/C++) dari *dynamic dispatch* PHP.
3. Menggunakan parameter variadic (`...$numbers`) secara tepat dan memahami bahwa variadic hanya memiliki satu deklarasi method.
4. Mendemonstrasikan *magic method* `__call()` untuk menangkap pemanggilan method dinamis dengan validasi defensif tipe data.
5. Mengimplementasikan *method overriding* pada subclass (`RegularStudent`, `ScholarshipStudent`, `InternationalStudent`), memanfaatkan pemanggilan `parent::`, dan menguji *polymorphic dispatch*.
6. Memahami batasan kata kunci `final`, `private`, aturan penurunan visibilitas, dan kompatibilitas *signature* (Liskov Substitution Principle).

---

## 3. Struktur Berkas Direktori
```text
pertemuan-08/
├── Student.php                 # Abstract superclass entitas mahasiswa (calculateFee, summary)
├── RegularStudent.php          # Subclass reguler (biaya penuh)
├── ScholarshipStudent.php      # Subclass beasiswa (diskon persentase 0-100%)
├── InternationalStudent.php    # Subclass mahasiswa asing (biaya visa & surcharge)
├── StudentPresenter.php        # Komponen presentasi berbasis magic method __call()
├── StudentRepository.php       # Repositori CRUD polimorfis berbasis $_SESSION
├── index.php                   # Dashboard Web CRUD interaktif dengan Tailwind CSS
├── demo_konsep.php             # Runner CLI/Web 10 skenario pengujian wajib (T01 - T10)
├── contoh1.php                 # Analisis perbandingan Java, C++, dan PHP
├── contoh2.php                 # Demonstrasi parameter variadic (...$numbers)
├── contoh3.php                 # Overloading dinamis PHP melalui __call()
├── contoh4.php                 # Overriding, pemanggilan parent::, dan polimorfisme
├── contoh5.php                 # Aturan kata kunci final, private, dan signature
├── overloading.php             # Praktikum 1 panduan DOCX (Kalkulator dinamis)
├── overriding.php              # Praktikum 2 panduan DOCX (Hierarki Hewan)
├── tugas1_variadic.php         # Tugas 1: Analisis variadic vs overloading tradisional
├── tugas2_presenter.php        # Tugas 2: Modifikasi showData(id, name, major) 3 string
├── tugas3_international.php    # Tugas 3: Integrasi InternationalStudent ke repository
├── tugas4_analisis.php         # Tugas 4: Dampak final, private, dan aturan visibilitas
├── tugas5_refleksi.php         # Tugas 5: Panduan keputusan arsitektur perangkat lunak
├── latihan_kalkulator.php      # Latihan DOCX: Kalkulator 4 argumen & analisis exception
├── latihan_hewan.php           # Latihan DOCX: Subclass Ayam & fallback parent method
└── README.md                   # Dokumentasi teknis resmi modul pertemuan 08
```

---

## 4. Panduan Menjalankan Program

### A. Melalui Web Server Lokal (XAMPP / Laragon)
1. Pastikan folder repositori berada di dalam document root server lokal:
   - XAMPP: `C:\xampp\htdocs\pbo_php\`
   - Laragon: `C:\laragon\www\pbo_php\`
2. Jalankan Apache Web Server.
3. Akses melalui peramban web:
   ```text
   http://localhost/pbo_php/php/pertemuan-08/
   ```

### B. Melalui PHP Built-in Server
Jalankan perintah berikut di terminal dari direktori `php/`:
```bash
php -S localhost:8000
```
Buka browser dan akses alamat:
- Dashboard CRUD Mahasiswa: [http://localhost:8000/pertemuan-08/](http://localhost:8000/pertemuan-08/)
- Konsol Pengujian 10 Skenario: [http://localhost:8000/pertemuan-08/demo_konsep.php](http://localhost:8000/pertemuan-08/demo_konsep.php)

### C. Melalui Terminal CLI
Jalankan skrip pengujian atau modul secara mandiri:
```bash
php pertemuan-08/demo_konsep.php
php pertemuan-08/contoh1.php
php pertemuan-08/contoh2.php
php pertemuan-08/contoh3.php
php pertemuan-08/contoh4.php
php pertemuan-08/contoh5.php
php pertemuan-08/tugas1_variadic.php
php pertemuan-08/tugas2_presenter.php
php pertemuan-08/tugas3_international.php
php pertemuan-08/tugas4_analisis.php
php pertemuan-08/tugas5_refleksi.php
```

---

## 5. Ringkasan 10 Skenario Pengujian Wajib (T01 - T10)

| ID | Skenario Pengujian | Hasil yang Diharapkan | Status |
| :---: | :--- | :--- | :---: |
| **T01** | `add(10,20)` dan `add(10,20,30)` | 30 dan 60 | **SESUAI** |
| **T02** | `showData("Ahmad")` | Name: Ahmad | **SESUAI** |
| **T03** | `showData("2026001","Ahmad")` | ID: 2026001, Name: Ahmad | **SESUAI** |
| **T04** | `showData()` tanpa argumen | InvalidArgumentException | **SESUAI** |
| **T05** | Method tidak dikenal pada presenter | BadMethodCallException | **SESUAI** |
| **T06** | `RegularStudent` fee 5 juta | 5000000 | **SESUAI** |
| **T07** | `ScholarshipStudent` diskon 40% dari 5 juta | 3000000 | **SESUAI** |
| **T08** | Diskon -1 atau 101 | InvalidArgumentException | **SESUAI** |
| **T09** | `summary()` pada dua jenis mahasiswa | Output sesuai tipe object aktual | **SESUAI** |
| **T10** | Override `final` pada file eksperimen | Fatal Error: Cannot override final method | **SESUAI** |
