<?php
declare(strict_types=1);

/**
 * Eksperimen 6: Alternatif Friend dalam PHP
 * Modul Praktikum PBO Pertemuan 10: Final and Friend dalam PHP
 *
 * Mahasiswa     : Muhamad Mulqi Adiyat Abdilah Ruswandi (NIM: 2530521082)
 * Dosen Pengampu: Prajoko, M.Kom.
 */

class Mahasiswa
{
    private string $nama;
    private int $nilai;

    public function __construct(string $nama, int $nilai)
    {
        $this->nama = $nama;
        $this->nilai = $nilai;
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function getNilai(): int
    {
        return $this->nilai;
    }
}

class Dosen
{
    public function tampilkanNilai(Mahasiswa $mhs): array
    {
        return [
            'nama' => $mhs->getNama(),
            'nilai' => $mhs->getNilai(),
        ];
    }

    public function ujiAksesIlegal(Mahasiswa $mhs): string
    {
        try {
            /** @noinspection PhpUndefinedFieldInspection */
            $val = $mhs->nilai;
            return 'Tidak terduga: ' . (string)$val;
        } catch (\Error $e) {
            return get_class($e) . ': ' . $e->getMessage();
        }
    }
}

class PihakLain
{
    public function cekNilaiPublik(Mahasiswa $mhs): string
    {
        return $mhs->getNama() . ' (' . $mhs->getNilai() . ')';
    }
}

$mahasiswa = new Mahasiswa("Andi", 90);
$dosen = new Dosen();
$hasilDosen = $dosen->tampilkanNilai($mahasiswa);
$errorAksesLangsung = $dosen->ujiAksesIlegal($mahasiswa);
$pihakLain = new PihakLain();
$buktiBukanFriend = $pihakLain->cekNilaiPublik($mahasiswa);

if (php_sapi_name() === 'cli') {
    echo "======================================================================" . PHP_EOL;
    echo "  EKSPERIMEN 6: ALTERNATIF FRIEND DALAM PHP                           " . PHP_EOL;
    echo "======================================================================" . PHP_EOL;
    echo "Dosen::tampilkanNilai(\$mahasiswa):" . PHP_EOL;
    echo "  Nama  : " . $hasilDosen['nama'] . PHP_EOL;
    echo "  Nilai : " . $hasilDosen['nilai'] . PHP_EOL;
    echo "Pembuktian Bukan Friend Eksklusif (PihakLain memanggil getter):" . PHP_EOL;
    echo "  -> " . $buktiBukanFriend . PHP_EOL;
    echo "Eksperimen Lanjutan (\$mhs->nilai langsung dari dalam Dosen):" . PHP_EOL;
    echo "  -> " . $errorAksesLangsung . PHP_EOL;
    echo "Analisis:" . PHP_EOL;
    echo "- PHP TIDAK memiliki keyword 'friend' seperti pada bahasa C++." . PHP_EOL;
    echo "- Dosen berinteraksi dengan Mahasiswa melalui public getter." . PHP_EOL;
    echo "- Karena getter bersifat public, class lain (PihakLain) juga dapat memanggilnya." . PHP_EOL;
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
    <title>06 - Alternatif Friend | PBO Pertemuan 10</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 text-slate-800 p-4 md:p-8 font-sans min-h-screen">
    <div class="max-w-4xl mx-auto space-y-6">
        <?php if (function_exists('renderNavPertemuan')) renderNavPertemuan("10", "06 - Alternatif Friend"); ?>

        <div class="bg-blue-900 text-white p-6 md:p-8 rounded-2xl shadow-md space-y-2">
            <div class="flex items-center justify-between flex-wrap gap-2">
                <span class="bg-white/20 border border-white/30 px-3 py-1 rounded-full text-xs font-semibold">Eksperimen 6 &bull; 06_friend_alternatif.php</span>
                <a href="index.php" class="text-xs bg-white/15 hover:bg-white/25 px-3 py-1 rounded-lg transition">Dashboard P10</a>
            </div>
            <h1 class="text-2xl font-extrabold">Alternatif Friend dalam PHP: Public Method &amp; Getter</h1>
            <p class="text-blue-200 text-sm">Memahami mengapa PHP tidak mendukung keyword <code>friend</code> (C++) dan bagaimana antar-class berinteraksi melalui public method.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-3">
                <h2 class="text-base font-bold text-slate-900 border-l-4 border-blue-800 pl-3">Kode Sumber</h2>
                <pre class="bg-slate-900 text-slate-100 p-4 rounded-xl text-xs font-mono overflow-x-auto">&lt;?php
class Mahasiswa {
    private string $nama;
    private int $nilai;
    public function __construct(string $nama, int $nilai) {
        $this-&gt;nama = $nama;
        $this-&gt;nilai = $nilai;
    }
    public function getNama(): string { return $this-&gt;nama; }
    public function getNilai(): int { return $this-&gt;nilai; }
}

class Dosen {
    public function tampilkanNilai(Mahasiswa $mhs): void {
        echo "Nama : " . $mhs-&gt;getNama() . "&lt;br&gt;";
        echo "Nilai : " . $mhs-&gt;getNilai();
    }
}</pre>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                <h2 class="text-base font-bold text-slate-900 border-l-4 border-emerald-600 pl-3">Hasil Eksekusi &amp; Perbandingan C++</h2>
                <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl font-mono text-sm text-emerald-900 space-y-1">
                    <div>Nama : <?= htmlspecialchars($hasilDosen['nama']); ?></div>
                    <div>Nilai : <?= $hasilDosen['nilai']; ?></div>
                </div>
                <div class="p-3 bg-blue-50 border border-blue-200 rounded-xl text-xs text-blue-900">
                    <strong>Bukti Bukan Friend Eksklusif:</strong> Class <code>PihakLain</code> juga dapat memanggil getter public &rarr; <code><?= htmlspecialchars($buktiBukanFriend); ?></code>
                </div>
                <div class="p-3 bg-rose-50 border border-rose-200 rounded-xl space-y-1">
                    <span class="text-xs font-semibold text-rose-900 block">Eksperimen Lanjutan (<code>$mhs-&gt;nilai</code> langsung dari <code>Dosen</code>):</span>
                    <code class="text-xs font-mono text-rose-800 block break-words"><?= htmlspecialchars($errorAksesLangsung); ?></code>
                </div>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Pada C++, <code>friend class Dosen</code> mengizinkan <code>Dosen</code> mengakses property <code>private</code> secara eksklusif. Pada PHP, getter <code>public</code> dapat dipanggil oleh objek manapun sehingga bersifat alternatif terbuka, bukan Friend sejati.
                </p>
            </div>
        </div>

        <?php if (function_exists('renderFooterLaboratorium')) renderFooterLaboratorium(); ?>
    </div>
</body>
</html>
