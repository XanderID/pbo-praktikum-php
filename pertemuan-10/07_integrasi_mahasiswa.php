<?php
declare(strict_types=1);

/**
 * Eksperimen 7: Integrasi Data Mahasiswa
 * Menggabungkan Final Class, Final Method, Encapsulation, Inheritance, Overriding,
 * Polymorphism, Alternatif Friend (Getter), dan Array.
 *
 * Modul Praktikum PBO Pertemuan 10: Final and Friend dalam PHP
 * Mahasiswa     : Muhamad Mulqi Adiyat Abdilah Ruswandi (NIM: 2530521082)
 * Dosen Pengampu: Prajoko, M.Kom.
 */

class Mahasiswa
{
    private string $nim;
    private string $nama;
    protected int $ukt = 5000000;

    public function __construct(string $nim, string $nama)
    {
        $this->nim = $nim;
        $this->nama = $nama;
    }

    final public function getNim(): string
    {
        return $this->nim;
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function setNama(string $nama): void
    {
        $this->nama = $nama;
    }

    public function hitungUKT(): int
    {
        return $this->ukt;
    }
}

class MahasiswaReguler extends Mahasiswa
{
    public function hitungUKT(): int
    {
        return $this->ukt;
    }
}

class MahasiswaBeasiswa extends Mahasiswa
{
    public function hitungUKT(): int
    {
        return (int)($this->ukt * 0.6);
    }
}

final class LaporanMahasiswa
{
    public function tampilkan(Mahasiswa $mhs): array
    {
        return [
            'nim' => $mhs->getNim(),
            'nama' => $mhs->getNama(),
            'jenis' => get_class($mhs),
            'ukt' => $mhs->hitungUKT(),
            'ukt_formatted' => 'Rp' . number_format($mhs->hitungUKT(), 0, ',', '.'),
        ];
    }
}

$data = [
    new MahasiswaReguler("001", "Andi"),
    new MahasiswaBeasiswa("002", "Siti"),
    new MahasiswaReguler("003", "Budi"),
];

$laporan = new LaporanMahasiswa();
$hasilLaporan = [];
foreach ($data as $mhs) {
    $hasilLaporan[] = $laporan->tampilkan($mhs);
}

// Uji terpisah terisolasi:
// 1) Override getNim() pada MahasiswaReguler
$ujiOverrideNim = trim((string)shell_exec(
    escapeshellarg(PHP_BINARY) . ' -r ' . escapeshellarg(
        'class Mahasiswa { final public function getNim() { return "001"; } } class MahasiswaReguler extends Mahasiswa { public function getNim() { return "999"; } }'
    ) . ' 2>&1'
));

// 2) Mewariskan final class LaporanMahasiswa
$ujiExtendLaporan = trim((string)shell_exec(
    escapeshellarg(PHP_BINARY) . ' -r ' . escapeshellarg(
        'final class LaporanMahasiswa {} class LaporanTurunan extends LaporanMahasiswa {}'
    ) . ' 2>&1'
));

$pemetaanKonsep = [
    ['Class dan Object', 'Mahasiswa, LaporanMahasiswa; objek Andi, Siti, Budi'],
    ['Constructor', '__construct($nim, $nama)'],
    ['Encapsulation', 'private $nim, $nama; getter & setter'],
    ['Access Modifier', 'public, private, protected'],
    ['Inheritance', 'MahasiswaReguler dan MahasiswaBeasiswa extends Mahasiswa'],
    ['Overriding', 'hitungUKT() pada MahasiswaReguler & MahasiswaBeasiswa'],
    ['Polymorphism', 'LaporanMahasiswa::tampilkan(Mahasiswa $mhs)'],
    ['Final Method', 'final public function getNim()'],
    ['Final Class', 'final class LaporanMahasiswa'],
    ['Alternatif Friend', 'LaporanMahasiswa memanggil getter public milik Mahasiswa'],
    ['Array', '$data menampung array objek Mahasiswa'],
];

if (php_sapi_name() === 'cli') {
    echo "======================================================================" . PHP_EOL;
    echo "  EKSPERIMEN 7: INTEGRASI DATA MAHASISWA (FINAL, POLYMORPHISM, GETTER)  " . PHP_EOL;
    echo "======================================================================" . PHP_EOL;
    printf("%-6s | %-10s | %-18s | %s\n", "NIM", "Nama", "Class", "UKT");
    echo str_repeat('-', 58) . PHP_EOL;
    foreach ($hasilLaporan as $row) {
        printf("%-6s | %-10s | %-18s | %s\n", $row['nim'], $row['nama'], $row['jenis'], $row['ukt_formatted']);
    }
    echo str_repeat('-', 58) . PHP_EOL;
    echo "Uji Terpisah 1 (Override final getNim)         : " . $ujiOverrideNim . PHP_EOL;
    echo "Uji Terpisah 2 (Extend final LaporanMahasiswa) : " . $ujiExtendLaporan . PHP_EOL;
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
    <title>07 - Integrasi Mahasiswa | PBO Pertemuan 10</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 text-slate-800 p-4 md:p-8 font-sans min-h-screen">
    <div class="max-w-5xl mx-auto space-y-6">
        <?php if (function_exists('renderNavPertemuan')) renderNavPertemuan("10", "07 - Integrasi Mahasiswa"); ?>

        <div class="bg-blue-900 text-white p-6 md:p-8 rounded-2xl shadow-md space-y-2">
            <div class="flex items-center justify-between flex-wrap gap-2">
                <span class="bg-white/20 border border-white/30 px-3 py-1 rounded-full text-xs font-semibold">Eksperimen 7 &bull; 07_integrasi_mahasiswa.php</span>
                <a href="index.php" class="text-xs bg-white/15 hover:bg-white/25 px-3 py-1 rounded-lg transition">Dashboard P10</a>
            </div>
            <h1 class="text-2xl font-extrabold">Integrasi Lengkap: Final, Inheritance, Encapsulation &amp; Polymorphism</h1>
            <p class="text-blue-200 text-sm">Memadukan 11 konsep inti PBO dalam satu program terstruktur data UKT Mahasiswa tanpa database.</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-4 bg-slate-50 border-b border-slate-200">
                <h2 class="text-base font-bold text-blue-950">Output Laporan UKT Mahasiswa</h2>
            </div>
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-100 text-slate-600 text-xs uppercase border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3">NIM (final getNim)</th>
                        <th class="px-4 py-3">Nama (getNama)</th>
                        <th class="px-4 py-3">Tipe Objek</th>
                        <th class="px-4 py-3">UKT (hitungUKT)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php foreach ($hasilLaporan as $row): ?>
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-mono font-bold text-blue-900"><?= htmlspecialchars($row['nim']); ?></td>
                            <td class="px-4 py-3 font-semibold"><?= htmlspecialchars($row['nama']); ?></td>
                            <td class="px-4 py-3 text-xs font-mono text-slate-600"><?= htmlspecialchars($row['jenis']); ?></td>
                            <td class="px-4 py-3 font-mono font-bold text-emerald-700"><?= htmlspecialchars($row['ukt_formatted']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-3">
                <h2 class="text-base font-bold text-slate-900 border-l-4 border-rose-600 pl-3">Uji Pelanggaran Terisolasi</h2>
                <div class="p-3 bg-rose-50 border border-rose-200 rounded-xl space-y-1">
                    <span class="text-xs font-bold text-rose-900 block">1. Override <code>getNim()</code> pada <code>MahasiswaReguler</code>:</span>
                    <code class="text-xs font-mono text-rose-800 block break-words"><?= htmlspecialchars($ujiOverrideNim); ?></code>
                </div>
                <div class="p-3 bg-rose-50 border border-rose-200 rounded-xl space-y-1">
                    <span class="text-xs font-bold text-rose-900 block">2. Membuat turunan <code>LaporanMahasiswa</code>:</span>
                    <code class="text-xs font-mono text-rose-800 block break-words"><?= htmlspecialchars($ujiExtendLaporan); ?></code>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-3">
                <h2 class="text-base font-bold text-slate-900 border-l-4 border-blue-800 pl-3">Pemetaan 11 Konsep PBO</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <tbody class="divide-y divide-slate-100">
                            <?php foreach ($pemetaanKonsep as [$k, $v]): ?>
                                <tr>
                                    <td class="py-1.5 pr-3 font-bold text-blue-950 whitespace-nowrap"><?= htmlspecialchars($k); ?></td>
                                    <td class="py-1.5 text-slate-600"><?= htmlspecialchars($v); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <?php if (function_exists('renderFooterLaboratorium')) renderFooterLaboratorium(); ?>
    </div>
</body>
</html>
