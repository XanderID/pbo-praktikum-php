<?php
declare(strict_types=1);

/**
 * Eksperimen 3: Final Method (Pembatasan Overriding)
 * Modul Praktikum PBO Pertemuan 10: Final and Friend dalam PHP
 *
 * Mahasiswa     : Muhamad Mulqi Adiyat Abdilah Ruswandi (NIM: 2530521082)
 * Dosen Pengampu: Prajoko, M.Kom.
 */

class Mahasiswa
{
    final public function peraturan(): string
    {
        return "Mahasiswa wajib mengikuti ujian.";
    }

    public function kegiatan(): string
    {
        return "Mahasiswa mengikuti perkuliahan.";
    }
}

class MahasiswaAktif extends Mahasiswa
{
    public function kegiatan(): string
    {
        return "Mahasiswa mengikuti organisasi.";
    }
}

$objek = new MahasiswaAktif();
$hasilPeraturan = $objek->peraturan();
$hasilKegiatan = $objek->kegiatan();

// Eksperimen lanjutan (terisolasi): mencoba override final method peraturan()
$kodeUjiOverride = 'class Mahasiswa { final public function peraturan() {} } class MahasiswaAktif extends Mahasiswa { public function peraturan() {} }';
$hasilErrorOverride = trim((string)shell_exec(escapeshellarg(PHP_BINARY) . ' -r ' . escapeshellarg($kodeUjiOverride) . ' 2>&1'));

if (php_sapi_name() === 'cli') {
    echo "======================================================================" . PHP_EOL;
    echo "  EKSPERIMEN 3: FINAL METHOD (PEMBATASAN OVERRIDING)                  " . PHP_EOL;
    echo "======================================================================" . PHP_EOL;
    echo "Memanggil final method peraturan()     : " . $hasilPeraturan . PHP_EOL;
    echo "Memanggil overridden method kegiatan() : " . $hasilKegiatan . PHP_EOL;
    echo "Eksperimen Lanjutan (override final)   :" . PHP_EOL;
    echo "  -> " . $hasilErrorOverride . PHP_EOL;
    echo "Analisis:" . PHP_EOL;
    echo "- Class Mahasiswa tetap dapat diwariskan karena class-nya tidak final." . PHP_EOL;
    echo "- peraturan() diwariskan apa adanya tanpa dapat di-override." . PHP_EOL;
    echo "- kegiatan() bebas di-override oleh MahasiswaAktif." . PHP_EOL;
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
    <title>03 - Final Method | PBO Pertemuan 10</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 text-slate-800 p-4 md:p-8 font-sans min-h-screen">
    <div class="max-w-4xl mx-auto space-y-6">
        <?php if (function_exists('renderNavPertemuan')) renderNavPertemuan("10", "03 - Final Method"); ?>

        <div class="bg-blue-900 text-white p-6 md:p-8 rounded-2xl shadow-md space-y-2">
            <div class="flex items-center justify-between flex-wrap gap-2">
                <span class="bg-white/20 border border-white/30 px-3 py-1 rounded-full text-xs font-semibold">Eksperimen 3 &bull; 03_final_method.php</span>
                <a href="index.php" class="text-xs bg-white/15 hover:bg-white/25 px-3 py-1 rounded-lg transition">Dashboard P10</a>
            </div>
            <h1 class="text-2xl font-extrabold">Final Method: Mengunci Perilaku Tertentu</h1>
            <p class="text-blue-200 text-sm">Child class tetap dapat mewarisi dan mengembangkan method non-final, tetapi dilarang meng-override method bertanda <code>final</code>.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-3">
                <h2 class="text-base font-bold text-slate-900 border-l-4 border-blue-800 pl-3">Kode Sumber</h2>
                <pre class="bg-slate-900 text-slate-100 p-4 rounded-xl text-xs font-mono overflow-x-auto">&lt;?php
class Mahasiswa {
    final public function peraturan(): string {
        return "Mahasiswa wajib mengikuti ujian.";
    }
    public function kegiatan(): string {
        return "Mahasiswa mengikuti perkuliahan.";
    }
}
class MahasiswaAktif extends Mahasiswa {
    public function kegiatan(): string {
        return "Mahasiswa mengikuti organisasi.";
    }
}
$objek = new MahasiswaAktif();
echo $objek-&gt;peraturan() . "\n";
echo $objek-&gt;kegiatan();</pre>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                <h2 class="text-base font-bold text-slate-900 border-l-4 border-emerald-600 pl-3">Hasil Eksekusi &amp; Pengamatan Error</h2>
                <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl space-y-1 font-mono text-sm text-emerald-900">
                    <div><?= htmlspecialchars($hasilPeraturan); ?></div>
                    <div><?= htmlspecialchars($hasilKegiatan); ?></div>
                </div>
                <div class="p-4 bg-rose-50 border border-rose-200 rounded-xl space-y-1">
                    <span class="text-xs font-semibold text-rose-900 block">Eksperimen Lanjutan (Override <code>peraturan()</code> di child):</span>
                    <code class="text-xs font-mono text-rose-800 block break-words"><?= htmlspecialchars($hasilErrorOverride); ?></code>
                </div>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Seperti peraturan pusat perusahaan vs program cabang: <code>peraturan()</code> wajib seragam di semua turunan sehingga ditandai <code>final</code>, sedangkan <code>kegiatan()</code> bebas disesuaikan.
                </p>
            </div>
        </div>

        <?php if (function_exists('renderFooterLaboratorium')) renderFooterLaboratorium(); ?>
    </div>
</body>
</html>
