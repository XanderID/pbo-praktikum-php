<?php
/**
 * Praktikum 2: Overriding dalam PHP
 * Diadaptasi langsung dari berkas panduan praktikum Word (DOCX) Pertemuan 08.
 * 
 * Mendemonstrasikan pewarisan class (extends) dan penimpaan (overriding)
 * method suara() pada subclass Kucing dan Anjing.
 */

// Parent class
class Hewan
{
    public function suara(): string
    {
        return "Hewan mengeluarkan suara";
    }
}

// Child class pertama
class Kucing extends Hewan
{
    public function suara(): string
    {
        return "Meong!";
    }
}

// Child class kedua
class Anjing extends Hewan
{
    public function suara(): string
    {
        return "Guk guk!";
    }
}

$hewan = new Hewan();
$kucing = new Kucing();
$anjing = new Anjing();

echo $hewan->suara() . PHP_EOL;
echo $kucing->suara() . PHP_EOL;
echo $anjing->suara() . PHP_EOL;
