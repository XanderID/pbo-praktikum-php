<?php
declare(strict_types=1);

// Tugas 2: Implementasi Inheritance Sederhana - Hierarki Pegawai
// Modul Praktikum PBO Pertemuan 6: Inheritance (Pewarisan Class)
// Muhamad Mulqi Adiyat Abdilah Ruswandi (2530521082) - Teknik Informatika 3C UMMI

require_once __DIR__ . '/../libs/bootstrap.php';

abstract class Pegawai
{
    private string $id;
    private string $nama;

    public function __construct(string $id, string $nama)
    {
        $idBersih = trim($id);
        $namaBersih = trim($nama);
        if ($idBersih === '' || $namaBersih === '') {
            throw new InvalidArgumentException("ID dan Nama Pegawai wajib diisi.");
        }
        $this->id = $idBersih;
        $this->nama = $namaBersih;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    abstract public function hitungGaji(): int;
    abstract public function getKategori(): string;
}

final class PegawaiTetap extends Pegawai
{
    private int $gajiPokok;
    private int $tunjangan;

    public function __construct(string $id, string $nama, int $gajiPokok, int $tunjangan = 0)
    {
        parent::__construct($id, $nama);

        if ($gajiPokok < 0 || $tunjangan < 0) {
            throw new InvalidArgumentException("Gaji pokok dan tunjangan tidak boleh bernilai negatif.");
        }
        $this->gajiPokok = $gajiPokok;
        $this->tunjangan = $tunjangan;
    }

    public function getGajiPokok(): int
    {
        return $this->gajiPokok;
    }

    public function getTunjangan(): int
    {
        return $this->tunjangan;
    }

    public function hitungGaji(): int
    {
        return $this->gajiPokok + $this->tunjangan;
    }

    public function getKategori(): string
    {
        return 'Pegawai Tetap';
    }
}

final class PegawaiKontrak extends Pegawai
{
    private int $upahPerJam;
    private int $totalJamKerja;

    public function __construct(string $id, string $nama, int $upahPerJam, int $totalJamKerja)
    {
        parent::__construct($id, $nama);

        if ($upahPerJam < 0 || $totalJamKerja < 0) {
            throw new InvalidArgumentException("Upah per jam dan total jam kerja tidak boleh bernilai negatif.");
        }
        $this->upahPerJam = $upahPerJam;
        $this->totalJamKerja = $totalJamKerja;
    }

    public function getUpahPerJam(): int
    {
        return $this->upahPerJam;
    }

    public function getTotalJamKerja(): int
    {
        return $this->totalJamKerja;
    }

    public function hitungGaji(): int
    {
        return $this->upahPerJam * $this->totalJamKerja;
    }

    public function getKategori(): string
    {
        return 'Pegawai Kontrak';
    }
}

// Inisialisasi Objek untuk Demonstrasi
$pegawaiTetap = new PegawaiTetap("PGW-001", "Bambang Soepomo", 6500000, 1500000);
$pegawaiKontrak = new PegawaiKontrak("PGW-002", "Rina Marlina", 50000, 160);

$daftarPegawai = [$pegawaiTetap, $pegawaiKontrak];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas 2 - Hierarki Pegawai | PBO Pertemuan 06</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 text-slate-800 p-4 md:p-8 font-sans min-h-screen">
    <div class="max-w-4xl mx-auto space-y-6">

        <?php renderNavPertemuan("06", "Tugas 2 - Hierarki Pegawai"); ?>

        <!-- Hero Card -->
        <div class="bg-blue-900 text-white p-6 md:p-8 rounded-2xl shadow-md space-y-3">
            <div class="inline-block bg-white/20 border border-white/30 text-white px-3 py-1 rounded-full text-xs font-semibold tracking-wide">
                Tugas 2 &bull; Modul Inheritance
            </div>
            <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">Sistem Penggajian Polimorfis</h1>
            <p class="text-blue-200 text-sm md:text-base leading-relaxed">
                Penerapan class abstrak <code>Pegawai</code> dengan turunan <code>PegawaiTetap</code> dan <code>PegawaiKontrak</code>. Masing-masing subclass mengimplementasikan rumus perhitungan gaji yang berbeda dengan constructor chaining yang aman.
            </p>
        </div>

        <!-- Tabel Perbandingan Pegawai -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <div class="flex justify-between items-center">
                <h2 class="text-base font-bold text-slate-900 border-l-4 border-blue-800 pl-3">Daftar Kompensasi Pegawai</h2>
                <span class="text-xs bg-blue-100 text-blue-900 font-bold px-2.5 py-1 rounded-md">Polimorfisme Berjalan 100%</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left border border-slate-200 rounded-xl overflow-hidden">
                    <thead class="bg-slate-100 text-slate-700 font-bold uppercase tracking-wider">
                        <tr>
                            <th class="p-3 border-b border-slate-200">ID Pegawai</th>
                            <th class="p-3 border-b border-slate-200">Nama Pegawai</th>
                            <th class="p-3 border-b border-slate-200">Kategori</th>
                            <th class="p-3 border-b border-slate-200">Komponen Perhitungan</th>
                            <th class="p-3 border-b border-slate-200 text-right">Total Gaji Akhir</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-mono">
                        <?php foreach ($daftarPegawai as $p): ?>
                            <tr class="hover:bg-slate-50">
                                <td class="p-3 font-bold text-blue-900"><?php echo htmlspecialchars($p->getId()); ?></td>
                                <td class="p-3 font-sans font-bold text-slate-800"><?php echo htmlspecialchars($p->getNama()); ?></td>
                                <td class="p-3">
                                    <span class="inline-block px-2 py-0.5 rounded text-[11px] font-bold <?php echo $p instanceof PegawaiTetap ? 'bg-blue-100 text-blue-900' : 'bg-emerald-100 text-emerald-800'; ?>">
                                        <?php echo htmlspecialchars($p->getKategori()); ?>
                                    </span>
                                </td>
                                <td class="p-3 text-slate-600 font-sans">
                                    <?php if ($p instanceof PegawaiTetap): ?>
                                        Gaji Pokok: Rp<?php echo number_format($p->getGajiPokok(), 0, ',', '.'); ?> + Tunjangan: Rp<?php echo number_format($p->getTunjangan(), 0, ',', '.'); ?>
                                    <?php else: ?>
                                        Upah/Jam: Rp<?php echo number_format($p->getUpahPerJam(), 0, ',', '.'); ?> &times; <?php echo $p->getTotalJamKerja(); ?> Jam
                                    <?php endif; ?>
                                </td>
                                <td class="p-3 text-right font-bold text-slate-900">
                                    Rp<?php echo number_format($p->hitungGaji(), 0, ',', '.'); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Uji Validasi Non-Negatif -->
        <div class="p-5 bg-white border border-slate-200 rounded-2xl shadow-sm text-xs text-slate-600 leading-relaxed space-y-2">
            <h3 class="font-bold text-slate-900 text-sm">Pengujian Input Nilai Negatif</h3>
            <p>
                Constructor kedua subclass memvalidasi bahwa setiap angka upah/jam, total jam kerja, atau gaji pokok tidak boleh bertanda minus. Saat diuji dengan <code>new PegawaiKontrak("PGW-X", "Anonim", -50000, 10)</code>, sistem langsung melemparkan <code>InvalidArgumentException</code> sehingga integritas payroll terjamin aman.
            </p>
        </div>

        <!-- Footer -->
        <?php renderFooterLaboratorium(); ?>
    </div>
</body>
</html>
