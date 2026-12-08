<?php
declare(strict_types=1);

require_once __DIR__ . '/Pegawai.php';
require_once __DIR__ . '/PegawaiTetap.php';
require_once __DIR__ . '/PegawaiKontrak.php';
require_once __DIR__ . '/LaporanPegawai.php';
require_once __DIR__ . '/PegawaiRepository.php';

/**
 * Runner Pengujian Otomatis 12 Skenario Wajib (T01 - T12)
 * Modul Praktikum PBO Pertemuan 10 - Final and Friend dalam PHP
 *
 * Kompatibel untuk dijalankan melalui Terminal CLI maupun Web Browser.
 * Mahasiswa     : Muhamad Mulqi Adiyat Abdilah Ruswandi (NIM: 2530521082)
 * Dosen Pengampu: Prajoko, M.Kom.
 */
class TestRunner10
{
    private array $results = [];
    private int $passed = 0;
    private int $failed = 0;

    public function runAll(): void
    {
        $this->testT01();
        $this->testT02();
        $this->testT03();
        $this->testT04();
        $this->testT05();
        $this->testT06();
        $this->testT07();
        $this->testT08();
        $this->testT09();
        $this->testT10();
        $this->testT11();
        $this->testT12();
    }

    private function runIsolatedPhp(string $phpCode): string
    {
        $cmd = escapeshellarg(PHP_BINARY) . ' -r ' . escapeshellarg($phpCode) . ' 2>&1';
        return trim((string)shell_exec($cmd));
    }

    private function runScriptFile(string $filename): string
    {
        $cmd = escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg(__DIR__ . '/' . $filename) . ' 2>&1';
        return trim((string)shell_exec($cmd));
    }

    private function testT01(): void
    {
        $out = $this->runScriptFile('01_class_biasa.php');
        $ok = str_contains($out, 'Mobil sedang berjalan') && str_contains($out, 'Kendaraan sedang berjalan');
        $this->record(
            'T01',
            'Class biasa: overriding & fallback parent',
            'Mobil sedang berjalan & Kendaraan sedang berjalan',
            $ok ? 'Overriding + fallback terverifikasi' : $out,
            $ok
        );
    }

    private function testT02(): void
    {
        $out = $this->runIsolatedPhp(
            'final class KendaraanDemo { public function berjalan(): string { return "Kendaraan sedang berjalan"; } } echo (new KendaraanDemo())->berjalan();'
        );
        $ok = ($out === 'Kendaraan sedang berjalan');
        $this->record(
            'T02',
            'Instansiasi final class konkret',
            'Kendaraan sedang berjalan',
            $out,
            $ok
        );
    }

    private function testT03(): void
    {
        $out = $this->runIsolatedPhp(
            'final class KendaraanDemo {} class MobilDemo extends KendaraanDemo {}'
        );
        $ok = str_contains($out, 'cannot extend final class');
        $this->record(
            'T03',
            'Mewariskan final class (eksperimen error)',
            'Fatal error: cannot extend final class',
            $ok ? explode("\n", $out)[0] : $out,
            $ok
        );
    }

    private function testT04(): void
    {
        $out = $this->runIsolatedPhp(
            'class MhsDemo { final public function peraturan(): string { return "Wajib ujian"; } public function kegiatan(): string { return "Kuliah"; } } '
            . 'class MhsAktifDemo extends MhsDemo { public function kegiatan(): string { return "Organisasi"; } } '
            . '$o = new MhsAktifDemo(); echo $o->peraturan() . "|" . $o->kegiatan();'
        );
        $ok = ($out === 'Wajib ujian|Organisasi');
        $this->record(
            'T04',
            'Memanggil final method & override non-final',
            'Wajib ujian|Organisasi',
            $out,
            $ok
        );
    }

    private function testT05(): void
    {
        $out = $this->runIsolatedPhp(
            'class MhsDemo { final public function peraturan() {} } class MhsAktifDemo extends MhsDemo { public function peraturan() {} }'
        );
        $ok = str_contains($out, 'Cannot override final method');
        $this->record(
            'T05',
            'Override final method (eksperimen error)',
            'Fatal error: Cannot override final method',
            $ok ? explode("\n", $out)[0] : $out,
            $ok
        );
    }

    private function testT06(): void
    {
        $out = $this->runScriptFile('04_final_polymorphism.php');
        $ok = str_contains($out, 'Meong!')
            && str_contains($out, 'Guk guk!')
            && str_contains($out, 'Kukuruyuk!')
            && str_contains($out, 'Moooo!');
        $this->record(
            'T06',
            'Final & Polymorphism (Kucing, Anjing, Ayam, Sapi)',
            'Meong!, Guk guk!, Kukuruyuk!, Moooo!',
            $ok ? 'Ke-4 subclass hewan tampil polimorfis' : $out,
            $ok
        );
    }

    private function testT07(): void
    {
        $obj = new class {
            private int $nilai = 85;
            public function getNilai(): int
            {
                return $this->nilai;
            }
        };

        $caught = false;
        $actual = '';
        try {
            /** @noinspection PhpUndefinedFieldInspection */
            $val = $obj->nilai;
            $actual = 'Terbaca ilegal: ' . (string)$val;
        } catch (\Error $e) {
            $caught = str_contains($e->getMessage(), 'Cannot access private property');
            $actual = get_class($e) . ': ' . $e->getMessage();
        }

        $this->record(
            'T07',
            'Akses langsung property private ditolak',
            'Error: Cannot access private property',
            $actual,
            $caught
        );
    }

    private function testT08(): void
    {
        $out = $this->runScriptFile('06_friend_alternatif.php');
        $ok = str_contains($out, 'Nama  : Andi') && str_contains($out, 'Nilai : 90');
        $this->record(
            'T08',
            'Alternatif Friend PHP via public getter',
            'Dosen membaca Andi (90) via getter',
            $ok ? 'Dosen & PihakLain baca via getter' : $out,
            $ok
        );
    }

    private function testT09(): void
    {
        $out = $this->runScriptFile('07_integrasi_mahasiswa.php');
        $ok = str_contains($out, 'Andi')
            && str_contains($out, 'Rp5.000.000')
            && str_contains($out, 'Siti')
            && str_contains($out, 'Rp3.000.000')
            && str_contains($out, 'Budi');
        $this->record(
            'T09',
            'Integrasi data UKT Mahasiswa polimorfis',
            'Andi 5jt, Siti 3jt, Budi 5jt',
            $ok ? '001=5jt | 002=3jt | 003=5jt' : $out,
            $ok
        );
    }

    private function testT10(): void
    {
        $err1 = $this->runIsolatedPhp(
            'class M { final public function getNim() {} } class MR extends M { public function getNim() {} }'
        );
        $err2 = $this->runIsolatedPhp(
            'final class LaporanMahasiswa {} class SubLap extends LaporanMahasiswa {}'
        );
        $ok = str_contains($err1, 'Cannot override final method') && str_contains($err2, 'cannot extend final class');
        $this->record(
            'T10',
            'Proteksi final getNim() & final LaporanMahasiswa',
            'Dua Fatal Error tertangkap',
            $ok ? 'getNim() & LaporanMahasiswa terlindungi' : ($err1 . ' | ' . $err2),
            $ok
        );
    }

    private function testT11(): void
    {
        $repo = new PegawaiRepository([
            new PegawaiTetap('P001', 'Andi', 5000000, 1000000),
            new PegawaiKontrak('P002', 'Siti', 3500000, 500000),
            new PegawaiTetap('P003', 'Budi', 5000000, 1000000),
        ]);
        $laporan = new LaporanPegawai();
        $all = $repo->getAll();
        $total = $laporan->hitungTotalGaji($all);

        $ok = ($all['P001']->hitungGaji() === 6000000)
            && ($all['P002']->hitungGaji() === 4000000)
            && ($all['P003']->hitungGaji() === 6000000)
            && ($total === 16000000);

        $this->record(
            'T11',
            'Tugas Mandiri Pegawai (P001, P002, P003)',
            '6jt, 4jt, 6jt (Total 16jt)',
            'P001=' . $all['P001']->hitungGaji() . ', P002=' . $all['P002']->hitungGaji() . ', Total=' . $total,
            $ok
        );
    }

    private function testT12(): void
    {
        $pegawaiPath = var_export(__DIR__ . '/Pegawai.php', true);
        $laporanPath = var_export(__DIR__ . '/LaporanPegawai.php', true);

        $errNip = $this->runIsolatedPhp("require {$pegawaiPath}; class P extends Pegawai { public function getNip(): string { return 'X'; } }");
        $errLap = $this->runIsolatedPhp("require {$laporanPath}; class L extends LaporanPegawai {}");

        $setterBlocked = false;
        try {
            $pgw = new PegawaiTetap('P001', 'Andi', 5000000, 1000000);
            $pgw->setNama('   ');
        } catch (InvalidArgumentException $e) {
            $setterBlocked = true;
        }

        $ok = str_contains($errNip, 'Cannot override final method')
            && str_contains($errLap, 'cannot extend final class')
            && $setterBlocked;

        $this->record(
            'T12',
            'Proteksi final Pegawai/LaporanPegawai & setter',
            'Fatal error final + InvalidArgumentException',
            $ok ? 'Final & validasi setter aktif' : 'Ada proteksi gagal',
            $ok
        );
    }

    private function record(string $id, string $scenario, string $expected, string $actual, bool $passed): void
    {
        if ($passed) {
            $this->passed++;
        } else {
            $this->failed++;
        }

        $this->results[] = [
            'id' => $id,
            'scenario' => $scenario,
            'expected' => $expected,
            'actual' => $actual,
            'status' => $passed ? 'SESUAI' : 'GAGAL',
        ];
    }

    public function getResults(): array
    {
        return $this->results;
    }

    public function getSummary(): array
    {
        $total = count($this->results);
        return [
            'total' => $total,
            'passed' => $this->passed,
            'failed' => $this->failed,
            'percentage' => $total > 0 ? round(($this->passed / $total) * 100, 1) : 0.0,
        ];
    }

    public function printCli(): void
    {
        echo "==========================================================================================" . PHP_EOL;
        echo "  HASIL VERIFIKASI 12 SKENARIO PENGUJIAN WAJIB (T01 - T12) MODUL 10                       " . PHP_EOL;
        echo "==========================================================================================" . PHP_EOL;
        printf("%-5s | %-42s | %-30s | %-6s\n", "ID", "Skenario Uji", "Hasil Aktual", "Status");
        echo str_repeat('-', 90) . PHP_EOL;

        foreach ($this->results as $r) {
            printf(
                "%-5s | %-42s | %-30s | [%s]\n",
                $r['id'],
                substr($r['scenario'], 0, 42),
                substr($r['actual'], 0, 30),
                $r['status']
            );
        }

        echo str_repeat('-', 90) . PHP_EOL;
        $summary = $this->getSummary();
        echo sprintf(
            "Total Pengujian: %d | Lolos: %d | Gagal: %d | Tingkat Keberhasilan: %.1f%%\n",
            $summary['total'],
            $summary['passed'],
            $summary['failed'],
            $summary['percentage']
        );
        echo "==========================================================================================" . PHP_EOL;
    }
}

if (php_sapi_name() === 'cli' && basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    $runner = new TestRunner10();
    $runner->runAll();
    $runner->printCli();
    exit($runner->getSummary()['failed'] === 0 ? 0 : 1);
}

if (file_exists(__DIR__ . '/../libs/bootstrap.php')) {
    require_once __DIR__ . '/../libs/bootstrap.php';
}

$runner = new TestRunner10();
$runner->runAll();
$summary = $runner->getSummary();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konsol Pengujian 12 Skenario Wajib - Modul 10 PBO</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 text-slate-800 p-4 md:p-8 min-h-screen font-sans">
    <div class="max-w-5xl mx-auto space-y-6">
        <?php if (function_exists('renderNavPertemuan')) renderNavPertemuan("10", "Konsol Pengujian Otomatis"); ?>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <span class="inline-block px-3 py-1 bg-blue-50 text-blue-900 border border-blue-200 rounded-full text-xs font-semibold mb-2">
                        PBO MODUL 10 &bull; FINAL AND FRIEND
                    </span>
                    <h1 class="text-2xl font-bold text-blue-950">Konsol Verifikasi 12 Skenario Pengujian Wajib</h1>
                    <p class="text-sm text-slate-600 mt-1">
                        Universitas Muhammadiyah Sukabumi &bull; Muhamad Mulqi Adiyat Abdilah Ruswandi (2530521082)
                    </p>
                </div>
                <a href="index.php" class="px-4 py-2 bg-blue-900 hover:bg-blue-950 text-white text-xs font-semibold rounded-xl transition">
                    Kembali ke Dashboard
                </a>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-6 pt-6 border-t border-slate-100">
                <div class="bg-slate-50 p-3 rounded-xl border border-slate-200">
                    <span class="text-xs text-slate-500 block">Total Skenario</span>
                    <span class="text-xl font-bold text-slate-800"><?= $summary['total']; ?></span>
                </div>
                <div class="bg-emerald-50 p-3 rounded-xl border border-emerald-200">
                    <span class="text-xs text-emerald-700 block">Status Lolos</span>
                    <span class="text-xl font-bold text-emerald-800"><?= $summary['passed']; ?></span>
                </div>
                <div class="bg-red-50 p-3 rounded-xl border border-red-200">
                    <span class="text-xs text-red-700 block">Status Gagal</span>
                    <span class="text-xl font-bold text-red-800"><?= $summary['failed']; ?></span>
                </div>
                <div class="bg-blue-50 p-3 rounded-xl border border-blue-200">
                    <span class="text-xs text-blue-700 block">Tingkat Kesesuaian</span>
                    <span class="text-xl font-bold text-blue-900"><?= $summary['percentage']; ?>%</span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-4 bg-slate-100 border-b border-slate-200 flex justify-between items-center">
                <h2 class="text-base font-semibold text-slate-800">Tabel Hasil Pengujian Otomatis (T01 - T12)</h2>
                <span class="text-xs font-semibold <?= $summary['failed'] === 0 ? 'text-emerald-800 bg-emerald-100' : 'text-red-800 bg-red-100'; ?> px-2.5 py-1 rounded-full">
                    <?= $summary['failed'] === 0 ? 'Semua Pengujian Lolos' : 'Terdapat Kegagalan'; ?>
                </span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3 font-semibold">ID</th>
                            <th class="px-4 py-3 font-semibold">Deskripsi Skenario</th>
                            <th class="px-4 py-3 font-semibold">Hasil Diharapkan</th>
                            <th class="px-4 py-3 font-semibold">Hasil Aktual</th>
                            <th class="px-4 py-3 font-semibold text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php foreach ($runner->getResults() as $item): ?>
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-3 font-mono text-xs font-bold text-blue-900"><?= htmlspecialchars($item['id']); ?></td>
                                <td class="px-4 py-3 text-slate-800 font-medium"><?= htmlspecialchars($item['scenario']); ?></td>
                                <td class="px-4 py-3 text-slate-600 font-mono text-xs"><?= htmlspecialchars($item['expected']); ?></td>
                                <td class="px-4 py-3 text-slate-800 font-mono text-xs break-all"><?= htmlspecialchars($item['actual']); ?></td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold <?= $item['status'] === 'SESUAI' ? 'bg-emerald-100 text-emerald-800 border border-emerald-300' : 'bg-red-100 text-red-800 border border-red-300'; ?>">
                                        <?= htmlspecialchars($item['status']); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php if (function_exists('renderFooterLaboratorium')) renderFooterLaboratorium(); ?>
    </div>
</body>
</html>
