<?php
declare(strict_types=1);

/**
 * Latihan Mandiri 3 & 4 (Panduan DOCX Praktikum 08):
 * Penambahan Class Ayam dan Analisis Penghapusan suara() pada Kucing
 * 
 * Soal:
 * 3. Tambahkan class Ayam extends Hewan yang mengembalikan "Kukuruyuk!" melalui suara().
 * 4. Hapus method suara() dari Kucing, jalankan ulang, lalu jelaskan perubahan hasil.
 */

// Superclass Hewan
class Hewan
{
    public function suara(): string
    {
        return "Hewan mengeluarkan suara";
    }
}

// Subclass Kucing Tanpa Override suara() (Simulasi Penghapusan Soal 4)
class KucingFallback extends Hewan
{
    // Method suara() sengaja ditiadakan/dihapus untuk membuktikan fallback ke parent
}

// Subclass Kucing Normal
class Kucing extends Hewan
{
    public function suara(): string
    {
        return "Meong!";
    }
}

// Subclass Anjing
class Anjing extends Hewan
{
    public function suara(): string
    {
        return "Guk guk!";
    }
}

// Soal 3: Tambahkan class Ayam extends Hewan
class Ayam extends Hewan
{
    public function suara(): string
    {
        return "Kukuruyuk!";
    }
}

echo "==============================================================================" . PHP_EOL;
echo "  LATIHAN MANDIRI 2: HIERARKI HEWAN, AYAM, DAN ANALISIS FALLBACK PARENT       " . PHP_EOL;
echo "==============================================================================" . PHP_EOL . PHP_EOL;

$hewan = new Hewan();
$kucing = new Kucing();
$anjing = new Anjing();
$ayam = new Ayam();
$kucingFallback = new KucingFallback();

echo "1. Demonstrasi Lengkap Subclass (Termasuk Class Ayam):" . PHP_EOL;
echo "   - Hewan (Parent) : " . $hewan->suara() . PHP_EOL;
echo "   - Kucing         : " . $kucing->suara() . PHP_EOL;
echo "   - Anjing         : " . $anjing->suara() . PHP_EOL;
echo "   - Ayam (Soal 3)  : " . $ayam->suara() . PHP_EOL . PHP_EOL;

echo "2. Hasil Eksekusi Setelah suara() pada Kucing Dihapus (Soal 4):" . PHP_EOL;
echo "   - KucingFallback : " . $kucingFallback->suara() . PHP_EOL . PHP_EOL;

echo "3. Penjelasan Perubahan Hasil:" . PHP_EOL;
echo "   Ketika method suara() dihapus dari class Kucing, interpreter PHP mencari method" . PHP_EOL;
echo "   suara() pada class itu sendiri. Karena tidak ditemukan, PHP menelusuri rantai" . PHP_EOL;
echo "   pewarisan ke atas (inheritance chain lookup) menuju parent class (Hewan)." . PHP_EOL;
echo "   Karena class Hewan memiliki method suara(), PHP mengeksekusi method warisan tersebut," . PHP_EOL;
echo "   sehingga keluarannya berubah dari 'Meong!' menjadi 'Hewan mengeluarkan suara'." . PHP_EOL;
echo "   Hal ini membuktikan konsep dasar pewarisan (inheritance default fallback)." . PHP_EOL;
echo "==============================================================================" . PHP_EOL;
