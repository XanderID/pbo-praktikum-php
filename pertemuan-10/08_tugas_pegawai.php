<?php
declare(strict_types=1);

/**
 * Tugas Mandiri 08: Data Pegawai (Final Class, Final Method, Getter/Setter, Polymorphism)
 * Modul Praktikum PBO Pertemuan 10: Final and Friend dalam PHP
 *
 * Spesifikasi Modul Bagian 13:
 * - Parent class Pegawai dengan private NIP & nama, constructor, getter/setter,
 *   final getNip(), dan method hitungGaji().
 * - Subclass PegawaiTetap dan PegawaiKontrak yang melakukan overriding hitungGaji().
 * - Final class LaporanPegawai yang memanggil data via polymorphism dan getter.
 * - Array objek menampilkan:
 *   P001 | Andi | Tetap   | Rp6.000.000
 *   P002 | Siti | Kontrak | Rp4.000.000
 *   P003 | Budi | Tetap   | Rp6.000.000
 *
 * Mahasiswa     : Muhamad Mulqi Adiyat Abdilah Ruswandi (NIM: 2530521082)
 * Dosen Pengampu: Prajoko, M.Kom.
 */

class Pegawai
{
    private string $nip;
    private string $nama;
    protected int $gajiDasar;

    public function __construct(string $nip, string $nama, int $gajiDasar = 4000000)
    {
        $nipBersih = trim($nip);
        $namaBersih = trim($nama);
        if ($nipBersih === '' || $namaBersih === '') {
            throw new InvalidArgumentException('NIP dan Nama tidak boleh kosong.');
        }
        if ($gajiDasar < 0) {
            throw new InvalidArgumentException('Gaji dasar tidak boleh negatif.');
        }
        $this->nip = $nipBersih;
        $this->nama = $namaBersih;
        $this->gajiDasar = $gajiDasar;
    }

    final public function getNip(): string
    {
        return $this->nip;
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function setNama(string $nama): void
    {
        $namaBersih = trim($nama);
        if ($namaBersih === '') {
            throw new InvalidArgumentException('Nama tidak boleh kosong.');
        }
        $this->nama = $namaBersih;
    }

    public function getGajiDasar(): int
    {
        return $this->gajiDasar;
    }

    public function setGajiDasar(int $gajiDasar): void
    {
        if ($gajiDasar < 0) {
            throw new InvalidArgumentException('Gaji dasar tidak boleh negatif.');
        }
        $this->gajiDasar = $gajiDasar;
    }

    public function hitungGaji(): int
    {
        return $this->gajiDasar;
    }

    public function getJenis(): string
    {
        return 'Umum';
    }
}

class PegawaiTetap extends Pegawai
{
    private int $tunjangan;

    public function __construct(string $nip, string $nama, int $gajiPokok = 5000000, int $tunjangan = 1000000)
    {
        parent::__construct($nip, $nama, $gajiPokok);
        $this->tunjangan = $tunjangan;
    }

    public function hitungGaji(): int
    {
        return $this->gajiDasar + $this->tunjangan;
    }

    public function getJenis(): string
    {
        return 'Tetap';
    }
}

class PegawaiKontrak extends Pegawai
{
    private int $bonusProyek;

    public function __construct(string $nip, string $nama, int $honorKontrak = 3500000, int $bonusProyek = 500000)
    {
        parent::__construct($nip, $nama, $honorKontrak);
        $this->bonusProyek = $bonusProyek;
    }

    public function hitungGaji(): int
    {
        return $this->gajiDasar + $this->bonusProyek;
    }

    public function getJenis(): string
    {
        return 'Kontrak';
    }
}

final class LaporanPegawai
{
    public function tampilkan(Pegawai $pgw): array
    {
        return [
            'nip' => $pgw->getNip(),
            'nama' => $pgw->getNama(),
            'jenis' => $pgw->getJenis(),
            'gaji' => $pgw->hitungGaji(),
            'gaji_formatted' => 'Rp' . number_format($pgw->hitungGaji(), 0, ',', '.'),
        ];
    }
}

$data = [
    new PegawaiTetap("P001", "Andi", 5000000, 1000000),
    new PegawaiKontrak("P002", "Siti", 3500000, 500000),
    new PegawaiTetap("P003", "Budi", 5000000, 1000000),
];

$laporan = new LaporanPegawai();
$barisLaporan = [];
foreach ($data as $pgw) {
    $barisLaporan[] = $laporan->tampilkan($pgw);
}

// Verifikasi proteksi final secara terisolasi
$ujiFinalNip = trim((string)shell_exec(
    escapeshellarg(PHP_BINARY) . ' -r ' . escapeshellarg(
        'class Pegawai { final public function getNip() { return "P001"; } } class PegawaiTetap extends Pegawai { public function getNip() { return "X"; } }'
    ) . ' 2>&1'
));
$ujiFinalLaporan = trim((string)shell_exec(
    escapeshellarg(PHP_BINARY) . ' -r ' . escapeshellarg(
        'final class LaporanPegawai {} class SubLaporan extends LaporanPegawai {}'
    ) . ' 2>&1'
));

if (php_sapi_name() === 'cli') {
    echo "======================================================================" . PHP_EOL;
    echo "  TUGAS MANDIRI 08: DATA PEGAWAI (FINAL & POLYMORPHISM)               " . PHP_EOL;
    echo "======================================================================" . PHP_EOL;
    printf("%-6s | %-8s | %-8s | %s\n", "NIP", "Nama", "Jenis", "Gaji");
    echo str_repeat('-', 42) . PHP_EOL;
    foreach ($barisLaporan as $row) {
        printf("%-6s | %-8s | %-8s | %s\n", $row['nip'], $row['nama'], $row['jenis'], $row['gaji_formatted']);
    }
    echo str_repeat('-', 42) . PHP_EOL;
    echo "Proteksi final getNip()       : " . $ujiFinalNip . PHP_EOL;
    echo "Proteksi final LaporanPegawai : " . $ujiFinalLaporan . PHP_EOL;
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
    <title>08 - Tugas Mandiri Pegawai | PBO Pertemuan 10</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 text-slate-800 p-4 md:p-8 font-sans min-h-screen">
    <div class="max-w-5xl mx-auto space-y-6">
        <?php if (function_exists('renderNavPertemuan')) renderNavPertemuan("10", "08 - Tugas Mandiri Pegawai"); ?>

        <div class="bg-blue-900 text-white p-6 md:p-8 rounded-2xl shadow-md space-y-2">
            <div class="flex items-center justify-between flex-wrap gap-2">
                <span class="bg-white/20 border border-white/30 px-3 py-1 rounded-full text-xs font-semibold">Tugas Mandiri &bull; 08_tugas_pegawai.php</span>
                <a href="index.php" class="text-xs bg-white/15 hover:bg-white/25 px-3 py-1 rounded-lg transition">Dashboard P10</a>
            </div>
            <h1 class="text-2xl font-extrabold">Tugas Mandiri: Sistem Data Pegawai Berbasis Final &amp; Polymorphism</h1>
            <p class="text-blue-200 text-sm">Parent class <code>Pegawai</code> (<code>final getNip()</code>, private NIP/nama, getter/setter), subclass <code>PegawaiTetap</code> &amp; <code>PegawaiKontrak</code>, dan <code>final class LaporanPegawai</code>.</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-4 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
                <h2 class="text-base font-bold text-blue-950">Output Laporan Data Pegawai</h2>
                <span class="text-xs font-semibold bg-emerald-100 text-emerald-800 px-3 py-1 rounded-full">Polymorphism Aktif</span>
            </div>
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-100 text-slate-600 text-xs uppercase border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">NIP</th>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Jenis</th>
                        <th class="px-4 py-3">Gaji</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php foreach ($barisLaporan as $row): ?>
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-mono font-bold text-blue-900"><?= htmlspecialchars($row['nip']); ?></td>
                            <td class="px-4 py-3 font-semibold"><?= htmlspecialchars($row['nama']); ?></td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold <?= $row['jenis'] === 'Tetap' ? 'bg-blue-100 text-blue-900' : 'bg-amber-100 text-amber-900'; ?>">
                                    <?= htmlspecialchars($row['jenis']); ?>
                                </span>
                            </td>
                            <td class="px-4 py-3 font-mono font-bold text-emerald-700"><?= htmlspecialchars($row['gaji_formatted']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-2">
                <h3 class="text-sm font-bold text-rose-900">Verifikasi Final Method (<code>Pegawai::getNip()</code>)</h3>
                <code class="block text-xs font-mono bg-rose-50 text-rose-800 p-3 rounded-xl border border-rose-200 break-words"><?= htmlspecialchars($ujiFinalNip); ?></code>
            </div>
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm space-y-2">
                <h3 class="text-sm font-bold text-rose-900">Verifikasi Final Class (<code>LaporanPegawai</code>)</h3>
                <code class="block text-xs font-mono bg-rose-50 text-rose-800 p-3 rounded-xl border border-rose-200 break-words"><?= htmlspecialchars($ujiFinalLaporan); ?></code>
            </div>
        </div>

        <?php if (function_exists('renderFooterLaboratorium')) renderFooterLaboratorium(); ?>
    </div>
</body>
</html>
