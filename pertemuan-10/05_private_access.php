<?php
declare(strict_types=1);

/**
 * Eksperimen 5: Private Access (Pembatasan Akses Property)
 * Modul Praktikum PBO Pertemuan 10: Final and Friend dalam PHP
 *
 * Mahasiswa     : Muhamad Mulqi Adiyat Abdilah Ruswandi (NIM: 2530521082)
 * Dosen Pengampu: Prajoko, M.Kom.
 */

class Mahasiswa
{
    private string $nama = "Andi";
    private int $nilai = 85;

    public function getNama(): string
    {
        return $this->nama;
    }

    public function getNilai(): int
    {
        return $this->nilai;
    }
}

$objek = new Mahasiswa();
$nama = $objek->getNama();
$nilai = $objek->getNilai();

// Eksperimen lanjutan (terisolasi aman dengan try-catch Error): akses langsung $objek->nilai
$errorAksesLangsung = '';
try {
    /** @noinspection PhpUndefinedFieldInspection */
    $ilegal = $objek->nilai;
    $errorAksesLangsung = 'Tidak terduga: ' . (string)$ilegal;
} catch (\Error $e) {
    $errorAksesLangsung = get_class($e) . ': ' . $e->getMessage();
}

if (php_sapi_name() === 'cli') {
    echo "======================================================================" . PHP_EOL;
    echo "  EKSPERIMEN 5: PRIVATE ACCESS (PEMBATASAN AKSES PROPERTY)              " . PHP_EOL;
    echo "======================================================================" . PHP_EOL;
    echo "Nama  (via getNama)  : " . $nama . PHP_EOL;
    echo "Nilai (via getNilai) : " . $nilai . PHP_EOL;
    echo "Eksperimen Lanjutan (echo \$objek->nilai):" . PHP_EOL;
    echo "  -> " . $errorAksesLangsung . PHP_EOL;
    echo "Analisis:" . PHP_EOL;
    echo "- Property private hanya dapat dibaca/diubah dari dalam class Mahasiswa." . PHP_EOL;
    echo "- Getter menyediakan akses baca terkontrol tanpa merusak encapsulation." . PHP_EOL;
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
    <title>05 - Private Access | PBO Pertemuan 10</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 text-slate-800 p-4 md:p-8 font-sans min-h-screen">
    <div class="max-w-4xl mx-auto space-y-6">
        <?php if (function_exists('renderNavPertemuan')) renderNavPertemuan("10", "05 - Private Access"); ?>

        <div class="bg-blue-900 text-white p-6 md:p-8 rounded-2xl shadow-md space-y-2">
            <div class="flex items-center justify-between flex-wrap gap-2">
                <span class="bg-white/20 border border-white/30 px-3 py-1 rounded-full text-xs font-semibold">Eksperimen 5 &bull; 05_private_access.php</span>
                <a href="index.php" class="text-xs bg-white/15 hover:bg-white/25 px-3 py-1 rounded-lg transition">Dashboard P10</a>
            </div>
            <h1 class="text-2xl font-extrabold">Private Access: Enkapsulasi &amp; Getter</h1>
            <p class="text-blue-200 text-sm">Memblokir akses langsung ke atribut <code>private</code> dari luar class dan menyediakan akses baca terkontrol melalui public getter.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-3">
                <h2 class="text-base font-bold text-slate-900 border-l-4 border-blue-800 pl-3">Kode Sumber</h2>
                <pre class="bg-slate-900 text-slate-100 p-4 rounded-xl text-xs font-mono overflow-x-auto">&lt;?php
class Mahasiswa {
    private string $nama = "Andi";
    private int $nilai = 85;

    public function getNama(): string { return $this-&gt;nama; }
    public function getNilai(): int { return $this-&gt;nilai; }
}

$objek = new Mahasiswa();
echo "Nama : " . $objek-&gt;getNama() . "&lt;br&gt;";
echo "Nilai : " . $objek-&gt;getNilai();
// echo $objek-&gt;nilai; // Error: Cannot access private property</pre>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                <h2 class="text-base font-bold text-slate-900 border-l-4 border-emerald-600 pl-3">Hasil Eksekusi &amp; Pengamatan Error</h2>
                <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl font-mono text-sm text-emerald-900 space-y-1">
                    <div>Nama : <?= htmlspecialchars($nama); ?></div>
                    <div>Nilai : <?= $nilai; ?></div>
                </div>
                <div class="p-4 bg-rose-50 border border-rose-200 rounded-xl space-y-1">
                    <span class="text-xs font-semibold text-rose-900 block">Eksperimen Lanjutan (<code>$objek-&gt;nilai</code> langsung):</span>
                    <code class="text-xs font-mono text-rose-800 block break-words"><?= htmlspecialchars($errorAksesLangsung); ?></code>
                </div>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Property bertanda <code>private</code> tidak dapat diakses secara langsung dari scope global maupun dari class lain. Method <code>getNama()</code> dan <code>getNilai()</code> menjadi gerbang baca yang aman.
                </p>
            </div>
        </div>

        <?php if (function_exists('renderFooterLaboratorium')) renderFooterLaboratorium(); ?>
    </div>
</body>
</html>
