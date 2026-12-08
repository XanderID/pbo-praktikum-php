<?php
declare(strict_types=1);

/**
 * Eksperimen 2: Final Class (Pembatasan Inheritance)
 * Modul Praktikum PBO Pertemuan 10: Final and Friend dalam PHP
 *
 * Mahasiswa     : Muhamad Mulqi Adiyat Abdilah Ruswandi (NIM: 2530521082)
 * Dosen Pengampu: Prajoko, M.Kom.
 */

final class Kendaraan
{
    public function berjalan(): string
    {
        return "Kendaraan sedang berjalan";
    }
}

// Final Class tetap dapat diinstansiasi langsung menjadi objek konkret
$objek = new Kendaraan();
$hasilInstansiasi = $objek->berjalan();

// Eksperimen lanjutan (terisolasi): mencoba mewariskan final class Kendaraan
$kodeUjiExtend = 'final class Kendaraan { public function berjalan() { return "Kendaraan"; } } class Mobil extends Kendaraan {}';
$hasilErrorExtend = trim((string)shell_exec(escapeshellarg(PHP_BINARY) . ' -r ' . escapeshellarg($kodeUjiExtend) . ' 2>&1'));

if (php_sapi_name() === 'cli') {
    echo "======================================================================" . PHP_EOL;
    echo "  EKSPERIMEN 2: FINAL CLASS (PEMBATASAN INHERITANCE)                  " . PHP_EOL;
    echo "======================================================================" . PHP_EOL;
    echo "Output Instansiasi (new Kendaraan)     : " . $hasilInstansiasi . PHP_EOL;
    echo "Eksperimen Lanjutan (extends final)    : " . PHP_EOL;
    echo "  -> " . $hasilErrorExtend . PHP_EOL;
    echo "Analisis:" . PHP_EOL;
    echo "- Final Class tetap boleh diinstansiasi dengan keyword new." . PHP_EOL;
    echo "- Namun Final Class mutlak tidak dapat dijadikan parent class (extends)." . PHP_EOL;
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
    <title>02 - Final Class | PBO Pertemuan 10</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 text-slate-800 p-4 md:p-8 font-sans min-h-screen">
    <div class="max-w-4xl mx-auto space-y-6">
        <?php if (function_exists('renderNavPertemuan')) renderNavPertemuan("10", "02 - Final Class"); ?>

        <div class="bg-blue-900 text-white p-6 md:p-8 rounded-2xl shadow-md space-y-2">
            <div class="flex items-center justify-between flex-wrap gap-2">
                <span class="bg-white/20 border border-white/30 px-3 py-1 rounded-full text-xs font-semibold">Eksperimen 2 &bull; 02_final_class.php</span>
                <a href="index.php" class="text-xs bg-white/15 hover:bg-white/25 px-3 py-1 rounded-lg transition">Dashboard P10</a>
            </div>
            <h1 class="text-2xl font-extrabold">Final Class: Mencegah Pewarisan Class</h1>
            <p class="text-blue-200 text-sm">Keyword <code>final</code> pada deklarasi class mengizinkan instansiasi objek, tetapi melarang keras pewarisan via <code>extends</code>.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-3">
                <h2 class="text-base font-bold text-slate-900 border-l-4 border-blue-800 pl-3">Kode Sumber</h2>
                <pre class="bg-slate-900 text-slate-100 p-4 rounded-xl text-xs font-mono overflow-x-auto">&lt;?php
final class Kendaraan {
    public function berjalan(): string {
        return "Kendaraan sedang berjalan";
    }
}

$objek = new Kendaraan();
echo $objek-&gt;berjalan();

// Eksperimen Lanjutan (Memicu Fatal Error):
// class Mobil extends Kendaraan {}</pre>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                <h2 class="text-base font-bold text-slate-900 border-l-4 border-emerald-600 pl-3">Hasil Eksekusi &amp; Pengamatan Error</h2>
                <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl">
                    <span class="text-xs font-semibold text-emerald-900 block">Instansiasi Objek Konkret (<code>new Kendaraan()</code>):</span>
                    <span class="text-lg font-mono font-bold text-emerald-800"><?= htmlspecialchars($hasilInstansiasi); ?></span>
                </div>
                <div class="p-4 bg-rose-50 border border-rose-200 rounded-xl space-y-1">
                    <span class="text-xs font-semibold text-rose-900 block">Eksperimen Lanjutan (<code>class Mobil extends Kendaraan</code>):</span>
                    <code class="text-xs font-mono text-rose-800 block break-words"><?= htmlspecialchars($hasilErrorExtend); ?></code>
                </div>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Final Class bukan larangan membuat objek. Selama class bersifat konkret, <code>new Kendaraan()</code> berjalan normal, namun upaya menjadikan <code>Kendaraan</code> sebagai parent class langsung ditolak oleh PHP Engine.
                </p>
            </div>
        </div>

        <?php if (function_exists('renderFooterLaboratorium')) renderFooterLaboratorium(); ?>
    </div>
</body>
</html>
