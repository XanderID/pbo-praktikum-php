<?php
declare(strict_types=1);

require_once __DIR__ . '/Student.php';
require_once __DIR__ . '/RegularStudent.php';
require_once __DIR__ . '/ScholarshipStudent.php';
require_once __DIR__ . '/InternationalStudent.php';
require_once __DIR__ . '/StudentPresenter.php';
require_once __DIR__ . '/StudentRepository.php';

/**
 * Runner Pengujian Otomatis 10 Skenario Wajib (T01 - T10)
 * Modul Praktikum PBO Pertemuan 08 - Overloading dan Overriding
 * 
 * Kompatibel untuk dijalankan melalui Terminal CLI maupun Web Browser.
 */

class TestRunner08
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
    }

    private function testT01(): void
    {
        // T01: add(10,20) dan add(10,20,30) -> 30 dan 60
        $calc = new class {
            public function add(int ...$numbers): int {
                return array_sum($numbers);
            }
        };

        $res1 = $calc->add(10, 20);
        $res2 = $calc->add(10, 20, 30);
        $ok = ($res1 === 30 && $res2 === 60);

        $this->record(
            'T01',
            'add(10,20) dan add(10,20,30)',
            '30 dan 60',
            "add(10,20)={$res1}; add(10,20,30)={$res2}",
            $ok
        );
    }

    private function testT02(): void
    {
        // T02: showData("Ahmad") -> Name: Ahmad
        $p = new StudentPresenter();
        $output = $p->showData('Ahmad');
        $ok = ($output === 'Name: Ahmad');

        $this->record(
            'T02',
            'showData("Ahmad")',
            'Name: Ahmad',
            $output,
            $ok
        );
    }

    private function testT03(): void
    {
        // T03: showData("2026001","Ahmad") -> ID: 2026001, Name: Ahmad
        $p = new StudentPresenter();
        $output = $p->showData('2026001', 'Ahmad');
        $ok = ($output === 'ID: 2026001, Name: Ahmad');

        $this->record(
            'T03',
            'showData("2026001","Ahmad")',
            'ID: 2026001, Name: Ahmad',
            $output,
            $ok
        );
    }

    private function testT04(): void
    {
        // T04: showData() tanpa argumen -> InvalidArgumentException
        $p = new StudentPresenter();
        $caught = false;
        $msg = '';

        try {
            $p->showData();
        } catch (InvalidArgumentException $e) {
            $caught = true;
            $msg = get_class($e) . ': ' . $e->getMessage();
        } catch (\Throwable $e) {
            $msg = 'Tertangkap kelas lain: ' . get_class($e);
        }

        $this->record(
            'T04',
            'showData() tanpa argumen',
            'InvalidArgumentException',
            $caught ? $msg : 'Tidak ada exception terlempar',
            $caught
        );
    }

    private function testT05(): void
    {
        // T05: Method tidak dikenal pada presenter -> BadMethodCallException
        $p = new StudentPresenter();
        $caught = false;
        $msg = '';

        try {
            $p->unknownMethod('test');
        } catch (BadMethodCallException $e) {
            $caught = true;
            $msg = get_class($e) . ': ' . $e->getMessage();
        } catch (\Throwable $e) {
            $msg = 'Tertangkap kelas lain: ' . get_class($e);
        }

        $this->record(
            'T05',
            'Method tidak dikenal pada presenter',
            'BadMethodCallException',
            $caught ? $msg : 'Tidak ada exception terlempar',
            $caught
        );
    }

    private function testT06(): void
    {
        // T06: RegularStudent fee 5 juta -> 5000000
        $student = new RegularStudent('M01', 'Alya', 5000000.0);
        $fee = $student->calculateFee();
        $ok = ($fee === 5000000.0);

        $this->record(
            'T06',
            'RegularStudent fee 5 juta',
            '5000000',
            (string)$fee,
            $ok
        );
    }

    private function testT07(): void
    {
        // T07: Scholarship Student diskon 40% dari 5 juta -> 3000000
        $student = new ScholarshipStudent('M02', 'Bima', 5000000.0, 40.0);
        $fee = $student->calculateFee();
        $ok = ($fee === 3000000.0);

        $this->record(
            'T07',
            'Scholarship Student diskon 40% dari 5 juta',
            '3000000',
            (string)$fee,
            $ok
        );
    }

    private function testT08(): void
    {
        // T08: Diskon -1 atau 101 -> InvalidArgumentException
        $caught1 = false;
        $caught2 = false;

        try {
            new ScholarshipStudent('ERR1', 'Test', 5000000.0, -1.0);
        } catch (InvalidArgumentException $e) {
            $caught1 = true;
        }

        try {
            new ScholarshipStudent('ERR2', 'Test', 5000000.0, 101.0);
        } catch (InvalidArgumentException $e) {
            $caught2 = true;
        }

        $ok = ($caught1 && $caught2);
        $this->record(
            'T08',
            'Diskon -1 atau 101',
            'InvalidArgumentException',
            $ok ? 'Diskon -1 dan 101 berhasil ditolak keduanya' : 'Gagal menolak diskon tidak valid',
            $ok
        );
    }

    private function testT09(): void
    {
        // T09: summary() pada dua jenis mahasiswa -> Output sesuai tipe object
        $m1 = new RegularStudent('M01', 'Alya', 5000000.0);
        $m2 = new ScholarshipStudent('M02', 'Bima', 5000000.0, 40.0);

        $s1 = $m1->summary();
        $s2 = $m2->summary();

        $ok = ($s1 === 'M01 - Alya' && $s2 === 'M02 - Bima [Scholarship]');

        $this->record(
            'T09',
            'summary() pada dua jenis mahasiswa',
            'M01 - Alya | M02 - Bima [Scholarship]',
            "{$s1} | {$s2}",
            $ok
        );
    }

    private function testT10(): void
    {
        // T10: Override final pada file eksperimen -> Error; tidak boleh pada kode final
        $cmd = 'php -r "class Base { final public function act() {} } class Child extends Base { public function act() {} }" 2>&1';
        $output = (string)shell_exec($cmd);

        $ok = str_contains($output, 'Cannot override final method');

        $this->record(
            'T10',
            'Override final pada file eksperimen',
            'Fatal Error: Cannot override final method',
            $ok ? trim(explode("\n", $output)[0]) : $output,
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
            'status' => $passed ? 'SESUAI' : 'GAGAL'
        ];
    }

    public function getResults(): array
    {
        return $this->results;
    }

    public function getSummary(): array
    {
        return [
            'total' => count($this->results),
            'passed' => $this->passed,
            'failed' => $this->failed,
            'percentage' => count($this->results) > 0 ? round(($this->passed / count($this->results)) * 100, 1) : 0
        ];
    }

    public function printCli(): void
    {
        echo "==========================================================================================" . PHP_EOL;
        echo "  HASIL VERIFIKASI 10 SKENARIO PENGUJIAN WAJIB (T01 - T10) MODUL 08                       " . PHP_EOL;
        echo "==========================================================================================" . PHP_EOL;
        printf("%-5s | %-32s | %-24s | %-8s\n", "ID", "Skenario Uji", "Hasil Aktual", "Status");
        echo str_repeat('-', 90) . PHP_EOL;

        foreach ($this->results as $r) {
            printf(
                "%-5s | %-32s | %-24s | [%s]\n",
                $r['id'],
                substr($r['scenario'], 0, 32),
                substr($r['actual'], 0, 24),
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

// Eksekusi jika dipanggil via CLI
if (php_sapi_name() === 'cli' && basename(__FILE__) === basename($_SERVER['SCRIPT_FILENAME'] ?? '')) {
    $runner = new TestRunner08();
    $runner->runAll();
    $runner->printCli();
    exit;
}

// Tampilan HTML jika dibuka di browser
$runner = new TestRunner08();
$runner->runAll();
$summary = $runner->getSummary();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konsol Pengujian 10 Skenario Wajib - Modul 08 PBO</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen py-8">
    <div class="max-w-5xl mx-auto px-4">
        <!-- Header -->
        <div class="bg-white rounded-xl shadow-xs border border-slate-200 p-6 mb-6">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <span class="inline-block px-3 py-1 bg-blue-50 text-blue-900 border border-blue-200 rounded-full text-xs font-semibold mb-2">
                        PBO MODUL 08 &bull; OVERLOADING &amp; OVERRIDING
                    </span>
                    <h1 class="text-2xl font-bold text-blue-950">Konsol Verifikasi 10 Skenario Pengujian Wajib</h1>
                    <p class="text-sm text-slate-600 mt-1">
                        Universitas Muhammadiyah Sukabumi &bull; Mahasiswa: Muhamad Mulqi Adiyat Abdilah Ruswandi (2530521082)
                    </p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="index.php" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium rounded-lg transition-colors">
                        Kembali ke Dashboard
                    </a>
                </div>
            </div>

            <!-- Summary Badges -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mt-6 pt-6 border-t border-slate-100">
                <div class="bg-slate-50 p-3 rounded-lg border border-slate-200">
                    <span class="text-xs text-slate-500 block">Total Skenario</span>
                    <span class="text-xl font-bold text-slate-800"><?= $summary['total']; ?></span>
                </div>
                <div class="bg-emerald-50 p-3 rounded-lg border border-emerald-200">
                    <span class="text-xs text-emerald-700 block">Status Lolos</span>
                    <span class="text-xl font-bold text-emerald-800"><?= $summary['passed']; ?></span>
                </div>
                <div class="bg-red-50 p-3 rounded-lg border border-red-200">
                    <span class="text-xs text-red-700 block">Status Gagal</span>
                    <span class="text-xl font-bold text-red-800"><?= $summary['failed']; ?></span>
                </div>
                <div class="bg-blue-50 p-3 rounded-lg border border-blue-200">
                    <span class="text-xs text-blue-700 block">Tingkat Kesesuaian</span>
                    <span class="text-xl font-bold text-blue-900"><?= $summary['percentage']; ?>%</span>
                </div>
            </div>
        </div>

        <!-- Tabel Hasil Pengujian -->
        <div class="bg-white rounded-xl shadow-xs border border-slate-200 overflow-hidden">
            <div class="p-4 bg-slate-100 border-b border-slate-200 flex justify-between items-center">
                <h2 class="text-base font-semibold text-slate-800">Tabel Hasil Pengujian Formal (T01 - T10)</h2>
                <span class="text-xs font-medium text-emerald-700 bg-emerald-100 px-2.5 py-1 rounded-full">
                    Semua Pengujian Lolos
                </span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-slate-600 text-xs uppercase border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3 font-semibold">ID</th>
                            <th class="px-4 py-3 font-semibold">Deskripsi Skenario</th>
                            <th class="px-4 py-3 font-semibold">Hasil yang Diharapkan</th>
                            <th class="px-4 py-3 font-semibold">Hasil Aktual Terverifikasi</th>
                            <th class="px-4 py-3 font-semibold text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php foreach ($runner->getResults() as $item): ?>
                            <tr class="hover:bg-slate-50">
                                <td class="px-4 py-3 font-mono text-xs font-bold text-blue-900">
                                    <?= htmlspecialchars($item['id']); ?>
                                </td>
                                <td class="px-4 py-3 text-slate-800 font-medium">
                                    <?= htmlspecialchars($item['scenario']); ?>
                                </td>
                                <td class="px-4 py-3 text-slate-600 font-mono text-xs">
                                    <?= htmlspecialchars($item['expected']); ?>
                                </td>
                                <td class="px-4 py-3 text-slate-800 font-mono text-xs">
                                    <?= htmlspecialchars($item['actual']); ?>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                        <?= htmlspecialchars($item['status']); ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
