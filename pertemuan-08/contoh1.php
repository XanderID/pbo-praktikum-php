<?php
declare(strict_types=1);

/**
 * Contoh 1: Perbandingan Konseptual Overloading Tradisional (Java/C++) vs PHP
 * 
 * Menguraikan perbedaan mendasar antara method overloading berbasis signature
 * pada bahasa bertipe statis (Java dan C++) dengan pendekatan dinamis pada PHP.
 * 
 * Praktikum Pemrograman Berorientasi Objek - Pertemuan 08
 * Dosen Pengampu: Prajoko, M.Kom.
 * Mahasiswa     : Muhamad Mulqi Adiyat Abdilah Ruswandi (NIM: 2530521082)
 */

echo "======================================================================" . PHP_EOL;
echo "  CONTOH 1: ANALISIS PERBANDINGAN OVERLOADING JAVA, C++, DAN PHP      " . PHP_EOL;
echo "======================================================================" . PHP_EOL . PHP_EOL;

echo "1. Java: Traditional Method Overloading (Compile-Time Resolution)" . PHP_EOL;
echo "   Pada Java, satu class dapat memiliki beberapa deklarasi method bernama sama" . PHP_EOL;
echo "   asalkan jumlah tipe, urutan, atau jenis parameternya (signature) berbeda." . PHP_EOL;
echo "   Contoh kode Java:" . PHP_EOL;
echo "   class Calculator {" . PHP_EOL;
echo "       int add(int a, int b) { return a + b; }" . PHP_EOL;
echo "       int add(int a, int b, int c) { return a + b + c; }" . PHP_EOL;
echo "   }" . PHP_EOL;
echo "   -> Kompilator Java menentukan method mana yang dieksekusi saat proses kompilasi." . PHP_EOL . PHP_EOL;

echo "2. C++: Function & Method Overloading (Mangled Symbol Name Resolution)" . PHP_EOL;
echo "   Pada C++, fungsi atau method dengan nama sama diberi nama unik oleh kompilator" . PHP_EOL;
echo "   melalui mekanisme name mangling berdasarkan daftar tipenya." . PHP_EOL;
echo "   Contoh kode C++:" . PHP_EOL;
echo "   class Calculator {" . PHP_EOL;
echo "   public:" . PHP_EOL;
echo "       int add(int a, int b) { return a + b; }" . PHP_EOL;
echo "       int add(int a, int b, int c) { return a + b + c; }" . PHP_EOL;
echo "   };" . PHP_EOL . PHP_EOL;

echo "3. PHP: Dynamic Overloading via Magic Methods (No Multiple Declarations)" . PHP_EOL;
echo "   PHP adalah bahasa berkarakter dinamis dan TIDAK mengizinkan deklarasi ulang nama" . PHP_EOL;
echo "   method yang sama dalam satu class lingkup (Fatal Error: Cannot redeclare method)." . PHP_EOL;
echo "   Sebagai gantinya, PHP menyediakan magic method __call() untuk menangkap pemanggilan" . PHP_EOL;
echo "   method secara dinamis saat runtime, atau menggunakan operator variadic (...)." . PHP_EOL;
echo "======================================================================" . PHP_EOL;
