<?php
declare(strict_types=1);

// Contoh 5: Enkapsulasi Perilaku (Behavioral Encapsulation) - Rekening Bank
// Modul Praktikum PBO Pertemuan 5: Enkapsulasi
// Muhamad Mulqi Adiyat Abdilah Ruswandi (2530521082) - Teknik Informatika 3C UMMI

require_once __DIR__ . '/../libs/bootstrap.php';

class Rekening
{
    private int $saldo = 0;
    private array $riwayatMutasi = [];

    public function __construct(int $saldoAwal = 0)
    {
        if ($saldoAwal > 0) {
            $this->setor($saldoAwal);
        }
    }

    public function setor(int $jumlah): void
    {
        if ($jumlah <= 0) {
            throw new InvalidArgumentException("Nominal setoran harus bernilai positif (lebih besar dari 0).");
        }
        $this->saldo += $jumlah;
        $this->riwayatMutasi[] = [
            'tipe' => 'Setor Tunai',
            'jumlah' => $jumlah,
            'saldo_akhir' => $this->saldo,
            'waktu' => date('H:i:s')
        ];
    }

    public function tarik(int $jumlah): void
    {
        if ($jumlah <= 0) {
            throw new InvalidArgumentException("Nominal penarikan harus bernilai positif.");
        }
        if ($jumlah > $this->saldo) {
            throw new InvalidArgumentException("Penarikan gagal: Saldo rekening tidak mencukupi (Saldo: Rp" . number_format($this->saldo, 0, ',', '.') . ").");
        }
        $this->saldo -= $jumlah;
        $this->riwayatMutasi[] = [
            'tipe' => 'Penarikan Tunai',
            'jumlah' => $jumlah,
            'saldo_akhir' => $this->saldo,
            'waktu' => date('H:i:s')
        ];
    }

    public function getSaldo(): int
    {
        return $this->saldo;
    }

    public function getRiwayat(): array
    {
        return $this->riwayatMutasi;
    }
}

// Simulasi transaksi
$rekening = new Rekening();
$rekening->setor(100000);
$rekening->tarik(25000);
$saldoAkhir = $rekening->getSaldo();

// Simulasi kegagalan penarikan melebihi saldo
$galatTarik = "";
try {
    $rekening->tarik(150000);
} catch (InvalidArgumentException $e) {
    $galatTarik = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contoh 5 - Enkapsulasi Perilaku | PBO Pertemuan 05</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 text-slate-800 p-4 md:p-8 font-sans min-h-screen">
    <div class="max-w-4xl mx-auto space-y-6">

        <?php renderNavPertemuan("05", "Contoh 5 - Enkapsulasi Perilaku"); ?>

        <!-- Hero Card -->
        <div class="bg-blue-900 text-white p-6 md:p-8 rounded-2xl shadow-md space-y-3">
            <div class="inline-block bg-white/20 border border-white/30 text-white px-3 py-1 rounded-full text-xs font-semibold tracking-wide">
                Percobaan 5.5 &bull; Modul Enkapsulasi
            </div>
            <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">Enkapsulasi Berbasis Perilaku Bisnis</h1>
            <p class="text-blue-200 text-sm md:text-base leading-relaxed">
                Menjelaskan bahwa enkapsulasi lebih tinggi daripada sekadar getter dan setter. Pada objek transaksional nyata, perubahan saldo tidak boleh dilakukan melalui <code>setSaldo()</code> bebas, melainkan melalui perilaku <code>setor()</code> dan <code>tarik()</code> yang memeriksa aturan keuangan secara ketat.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                <h2 class="text-base font-bold text-slate-900 border-l-4 border-blue-800 pl-3">Simulasi Mutasi Rekening</h2>
                
                <div class="p-4 bg-blue-50 border border-blue-200 rounded-xl">
                    <span class="text-xs font-semibold text-blue-900 block">Saldo Akhir Rekening:</span>
                    <span class="text-2xl font-mono font-extrabold text-blue-900">
                        Rp<?php echo number_format($saldoAkhir, 0, ',', '.'); ?>
                    </span>
                    <span class="text-xs text-blue-700 block mt-1">Dihitung otomatis melalui setoran Rp100.000 dan penarikan Rp25.000</span>
                </div>

                <div class="space-y-2">
                    <span class="text-xs font-bold text-slate-700 block">Buku Mutasi Transaksi:</span>
                    <div class="border border-slate-200 rounded-xl overflow-hidden text-xs">
                        <table class="w-full text-left">
                            <thead class="bg-slate-100 text-slate-600 font-semibold">
                                <tr>
                                    <th class="p-2.5">Waktu</th>
                                    <th class="p-2.5">Operasi</th>
                                    <th class="p-2.5 text-right">Nominal</th>
                                    <th class="p-2.5 text-right">Saldo</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-mono">
                                <?php foreach ($rekening->getRiwayat() as $r): ?>
                                    <tr>
                                        <td class="p-2.5 text-slate-500"><?php echo $r['waktu']; ?></td>
                                        <td class="p-2.5 font-bold <?php echo $r['tipe'] === 'Setor Tunai' ? 'text-emerald-700' : 'text-blue-700'; ?>">
                                            <?php echo $r['tipe']; ?>
                                        </td>
                                        <td class="p-2.5 text-right">Rp<?php echo number_format($r['jumlah'], 0, ',', '.'); ?></td>
                                        <td class="p-2.5 text-right font-bold text-slate-800">Rp<?php echo number_format($r['saldo_akhir'], 0, ',', '.'); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                <h2 class="text-base font-bold text-slate-900 border-l-4 border-rose-600 pl-3">Pengujian Integritas Keuangan</h2>
                
                <div class="p-4 bg-rose-50 border border-rose-200 rounded-xl text-xs space-y-2">
                    <span class="font-bold text-rose-900 block">Percobaan Tarik Rp150.000 (Saldo Tidak Cukup):</span>
                    <p class="text-rose-700 font-mono">
                        Hasil: <?php echo htmlspecialchars($galatTarik); ?>
                    </p>
                    <p class="text-slate-600">
                        Status Saldo: <strong>Tetap Utuh Rp<?php echo number_format($rekening->getSaldo(), 0, ',', '.'); ?></strong>
                    </p>
                </div>

                <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-600 leading-relaxed space-y-2">
                    <h3 class="font-bold text-slate-800">Mengapa setSaldo() Ditiadakan?</h3>
                    <p>
                        Jika method <code>setSaldo(int $val)</code> disediakan, pihak manapun dapat langsung mengisi angka sesuka hati (misalnya meloncatkan saldo dari 0 menjadi 1 milyar tanpa catatan transaksi atau mengisinya dengan angka negatif).
                    </p>
                    <p>
                        Dengan membatasi antarmuka hanya pada <code>setor()</code> dan <code>tarik()</code>, class Rekening memegang kendali penuh atas hukum konservasi nilai dan audit perbankan.
                    </p>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <?php renderFooterLaboratorium(); ?>
    </div>
</body>
</html>
