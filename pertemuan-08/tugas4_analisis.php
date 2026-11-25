<?php
declare(strict_types=1);

/**
 * Tugas 4 Praktikum 08 (Individu):
 * Analisis Mendalam Dampak Kata Kunci final, private, dan Ketidakcocokan Signature
 * 
 * Menguji 4 kaidah ketat dalam mekanisme Overriding pada PHP 8+:
 * 1. Kata Kunci final: Mencegah method atau class diubah oleh subclass.
 * 2. Kata Kunci private: Tidak dapat di-override karena scope internal parent.
 * 3. Hak Akses (Visibilitas): Subclass tidak boleh mempersempit hak akses parent.
 * 4. Signature Compatibility: Tipe parameter dan return type wajib mematuhi kaidah LSP.
 * 
 * Praktikum Pemrograman Berorientasi Objek - Pertemuan 08
 * Dosen Pengampu: Prajoko, M.Kom.
 * Mahasiswa     : Muhamad Mulqi Adiyat Abdilah Ruswandi (NIM: 2530521082)
 */

echo "==============================================================================" . PHP_EOL;
echo "  TUGAS 4: ANALISIS DAMPAK FINAL, PRIVATE, DAN SIGNATURE COMPATIBILITY       " . PHP_EOL;
echo "==============================================================================" . PHP_EOL . PHP_EOL;

echo "1. Analisis Kata Kunci 'final':" . PHP_EOL;
echo "   - Menandai bahwa method tidak boleh diganti perilakunya oleh siapapun." . PHP_EOL;
echo "   - Manfaat Desain: Menjamin integritas algoritma inti atau keamanan (security invariant)." . PHP_EOL;
echo "   - Uji PHP Engine: Jika child mencoba mendeklarasikan method bernama sama:" . PHP_EOL;
$errFinal = shell_exec('php -r "class P { final public function act() {} } class C extends P { public function act() {} }" 2>&1');
echo "     -> Pesan Kesalahan PHP: " . trim((string)$errFinal) . PHP_EOL . PHP_EOL;

echo "2. Analisis Kata Kunci 'private':" . PHP_EOL;
echo "   - Method berstatus private HANYA terlihat di dalam tubuh class parent itu sendiri." . PHP_EOL;
echo "   - Jika child mendeklarasikan method bernama sama, PHP memperlakukannya sebagai method" . PHP_EOL;
echo "     BARU yang berdiri sendiri, BUKAN overriding." . PHP_EOL;
echo "   - Akibatnya: Polymorphic dispatch TIDAK terjadi pada method private." . PHP_EOL . PHP_EOL;

echo "3. Analisis Aturan Visibilitas (Access Modifier):" . PHP_EOL;
echo "   - Kaidah: Hak akses di child TIDAK BOLEH lebih terbatas daripada parent." . PHP_EOL;
echo "   - public di parent -> Wajib public di child (Dilarang protected/private)." . PHP_EOL;
echo "   - protected di parent -> Boleh protected atau diperlonggar menjadi public." . PHP_EOL;
$errVis = shell_exec('php -r "class P { public function test() {} } class C extends P { protected function test() {} }" 2>&1');
echo "   - Uji PHP Engine (public diubah ke protected):" . PHP_EOL;
echo "     -> Pesan Kesalahan PHP: " . trim((string)$errVis) . PHP_EOL . PHP_EOL;

echo "4. Analisis Kompatibilitas Signature (Tipe Parameter & Kembalian):" . PHP_EOL;
echo "   - Kaidah LSP (Liskov Substitution Principle):" . PHP_EOL;
echo "     * Return Type bersifat Kovarian (Covariant): Child boleh mengembalikan subtype lebih spesifik." . PHP_EOL;
echo "     * Parameter Type bersifat Kontravarian (Contravariant): Child boleh menerima supertype lebih umum." . PHP_EOL;
$errSig = shell_exec('php -r "class P { public function calc(int $a): int { return $a; } } class C extends P { public function calc(string $a): int { return 0; } }" 2>&1');
echo "   - Uji PHP Engine (Mengubah tipe parameter int menjadi string):" . PHP_EOL;
echo "     -> Pesan Kesalahan PHP: " . trim((string)$errSig) . PHP_EOL;
echo "==============================================================================" . PHP_EOL;
