<?php
declare(strict_types=1);

/**
 * Eksperimen 1: Class Biasa (Inheritance dan Overriding)
 * Modul Praktikum PBO Pertemuan 10: Final and Friend dalam PHP
 *
 * Mahasiswa     : Muhamad Mulqi Adiyat Abdilah Ruswandi (NIM: 2530521082)
 * Dosen Pengampu: Prajoko, M.Kom.
 */

class Kendaraan
{
    public function berjalan(): string
    {
        return "Kendaraan sedang berjalan";
    }
}

class Mobil extends Kendaraan
{
    public function berjalan(): string
    {
        return "Mobil sedang berjalan";
    }
}

// Simulasi eksperimen lanjutan: child class tanpa override method berjalan()
class MobilTanpaOverride extends Kendaraan
{
}

$objek = new Mobil();
$hasilUtama = $objek->berjalan();

$objekFallback = new MobilTanpaOverride();
$hasilFallback = $objekFallback->berjalan();

if (php_sapi_name() === 'cli') {
    echo "======================================================================" . PHP_EOL;
    echo "  EKSPERIMEN 1: CLASS BIASA (INHERITANCE & OVERRIDING)                " . PHP_EOL;
    echo "======================================================================" . PHP_EOL;
    echo "Output Utama (Mobil::berjalan)         : " . $hasilUtama . PHP_EOL;
    echo "Eksperimen Lanjutan (tanpa override)   : " . $hasilFallback . PHP_EOL;
    echo "Analisis:" . PHP_EOL;
    echo "- extends mewariskan class Kendaraan kepada Mobil." . PHP_EOL;
    echo "- Method berjalan() pada Mobil meng-override implementasi parent." . PHP_EOL;
    echo "- Jika method berjalan() pada child dihapus, PHP menelusuri hierarki" . PHP_EOL;
    echo "  dan memanggil method berjalan() milik parent class Kendaraan." . PHP_EOL;
    echo "======================================================================" . PHP_EOL;
    return;
}

if (file_exists(__DIR__ . '/../libs/bootstrap.php')) {
    require_once __DIR__ . '/../libs/bootstrap.php';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>01 - Class Biasa | PBO Pertemuan 10</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 text-slate-800 p-4 md:p-8 font-sans min-h-screen">
    <div class="max-w-4xl mx-auto space-y-6">
        <?php if (function_exists('renderNavPertemuan')) renderNavPertemuan("10", "01 - Class Biasa"); ?>

        <div class="bg-blue-900 text-white p-6 md:p-8 rounded-2xl shadow-md space-y-2">
            <div class="flex items-center justify-between flex-wrap gap-2">
                <span class="bg-white/20 border border-white/30 px-3 py-1 rounded-full text-xs font-semibold">Eksperimen 1 &bull; 01_class_biasa.php</span>
                <a href="index.php" class="text-xs bg-white/15 hover:bg-white/25 px-3 py-1 rounded-lg transition">Dashboard P10</a>
            </div>
            <h1 class="text-2xl font-extrabold">Class Biasa: Inheritance dan Method Overriding</h1>
            <p class="text-blue-200 text-sm">Mengingat kembali pewarisan dengan <code>extends</code> dan penggantian perilaku parent pada child class.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-3">
                <h2 class="text-base font-bold text-slate-900 border-l-4 border-blue-800 pl-3">Kode Sumber</h2>
                <pre class="bg-slate-900 text-slate-100 p-4 rounded-xl text-xs font-mono overflow-x-auto">&lt;?php
class Kendaraan {
    public function berjalan(): string {
        return "Kendaraan sedang berjalan";
    }
}
class Mobil extends Kendaraan {
    public function berjalan(): string {
        return "Mobil sedang berjalan";
    }
}
$objek = new Mobil();
echo $objek-&gt;berjalan();</pre>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                <h2 class="text-base font-bold text-slate-900 border-l-4 border-emerald-600 pl-3">Hasil Eksekusi &amp; Analisis</h2>
                <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl">
                    <span class="text-xs font-semibold text-emerald-900 block">Output Utama (<code>$objek-&gt;berjalan()</code>):</span>
                    <span class="text-lg font-mono font-bold text-emerald-800"><?= htmlspecialchars($hasilUtama); ?></span>
                </div>
                <div class="p-4 bg-amber-50 border border-amber-200 rounded-xl">
                    <span class="text-xs font-semibold text-amber-900 block">Eksperimen Lanjutan (<code>berjalan()</code> dihapus di child):</span>
                    <span class="text-base font-mono font-bold text-amber-800"><?= htmlspecialchars($hasilFallback); ?></span>
                </div>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Keyword <code>extends</code> mewariskan class <code>Kendaraan</code> ke <code>Mobil</code>. Method <code>berjalan()</code> pada <code>Mobil</code> menggantikan implementasi induk. Bila method tersebut dihapus dari child, PHP secara otomatis memakai method warisan dari <code>Kendaraan</code>.
                </p>
            </div>
        </div>

        <?php if (function_exists('renderFooterLaboratorium')) renderFooterLaboratorium(); ?>
    </div>
</body>
</html>
