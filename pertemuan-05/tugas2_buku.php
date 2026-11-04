<?php
declare(strict_types=1);

// Tugas 2: Getter, Setter, dan Validasi Bisnis - Class Buku Perpustakaan
// Modul Praktikum PBO Pertemuan 5: Enkapsulasi
// Muhamad Mulqi Adiyat Abdilah Ruswandi (2530521082) - Teknik Informatika 3C UMMI

require_once __DIR__ . '/../libs/bootstrap.php';

class Buku
{
    private string $kodeBuku;
    private string $judul;
    private int $stok;

    public function __construct(string $kodeBuku, string $judul, int $stokAwal = 0)
    {
        $kodeBersih = trim($kodeBuku);
        if ($kodeBersih === '') {
            throw new InvalidArgumentException("Kode buku wajib diisi.");
        }
        $this->kodeBuku = $kodeBersih;

        $this->setJudul($judul);

        if ($stokAwal < 0) {
            throw new InvalidArgumentException("Stok awal buku tidak boleh bernilai negatif.");
        }
        $this->stok = $stokAwal;
    }

    // Kode buku bersifat read-only identitas (tidak ada setKodeBuku)
    public function getKodeBuku(): string
    {
        return $this->kodeBuku;
    }

    public function getJudul(): string
    {
        return $this->judul;
    }

    public function setJudul(string $judul): void
    {
        $judulBersih = trim($judul);
        if ($judulBersih === '') {
            throw new InvalidArgumentException("Judul buku wajib diisi.");
        }
        if (mb_strlen($judulBersih) < 3) {
            throw new InvalidArgumentException("Judul buku minimal terdiri dari 3 karakter.");
        }
        $this->judul = $judulBersih;
    }

    public function getStok(): int
    {
        return $this->stok;
    }

    public function tambahStok(int $jumlah): void
    {
        if ($jumlah <= 0) {
            throw new InvalidArgumentException("Jumlah penambahan stok harus lebih besar dari 0.");
        }
        $this->stok += $jumlah;
    }

    public function kurangiStok(int $jumlah): void
    {
        if ($jumlah <= 0) {
            throw new InvalidArgumentException("Jumlah pengurangan stok harus lebih besar dari 0.");
        }
        if ($jumlah > $this->stok) {
            throw new InvalidArgumentException("Pengurangan gagal: Stok tidak mencukupi (Tersedia: {$this->stok}, Diminta: {$jumlah}).");
        }
        $this->stok -= $jumlah;
    }

    public function infoKatalog(): string
    {
        return "[{$this->kodeBuku}] {$this->judul} - Stok: {$this->stok} eksemplar";
    }
}

// ==========================================
// PENGUJIAN SESUAI INSTRUKSI MODUL:
// Minimal 2 Kasus Valid & 3 Kasus Tidak Valid
// ==========================================

$laporanPengujian = [];

// Kasus Valid 1: Pembuatan Buku dan Tambah Stok
try {
    $buku1 = new Buku("BK-001", "Pemrograman Berorientasi Objek dengan PHP 8", 10);
    $buku1->tambahStok(5);
    $laporanPengujian[] = [
        'kategori' => 'Valid',
        'kasus' => 'Kasus Valid 1: Instansiasi & Tambah Stok',
        'aksi' => 'new Buku("BK-001", "...", 10) lalu tambahStok(5)',
        'hasil' => 'Berhasil: ' . $buku1->infoKatalog(),
        'status' => 'Lolos'
    ];
} catch (\Throwable $e) {
    $laporanPengujian[] = [
        'kategori' => 'Valid',
        'kasus' => 'Kasus Valid 1',
        'aksi' => 'Instansiasi & tambah stok',
        'hasil' => 'Gagal: ' . $e->getMessage(),
        'status' => 'Tidak Lolos'
    ];
}

// Kasus Valid 2: Kurangi Stok yang Tersedia
try {
    $buku2 = new Buku("BK-002", "Struktur Data dan Algoritma", 7);
    $buku2->kurangiStok(3);
    $laporanPengujian[] = [
        'kategori' => 'Valid',
        'kasus' => 'Kasus Valid 2: Kurangi Stok yang Memadai',
        'aksi' => 'new Buku("BK-002", "...", 7) lalu kurangiStok(3)',
        'hasil' => 'Berhasil: ' . $buku2->infoKatalog(),
        'status' => 'Lolos'
    ];
} catch (\Throwable $e) {
    $laporanPengujian[] = [
        'kategori' => 'Valid',
        'kasus' => 'Kasus Valid 2',
        'aksi' => 'Kurangi stok memadai',
        'hasil' => 'Gagal: ' . $e->getMessage(),
        'status' => 'Tidak Lolos'
    ];
}

// Kasus Tidak Valid 1: Kode Buku Kosong
try {
    $bukuInvalid1 = new Buku("   ", "Buku Anonim", 5);
    $laporanPengujian[] = [
        'kategori' => 'Tidak Valid',
        'kasus' => 'Kasus Ilegal 1: Kode Buku Kosong',
        'aksi' => 'new Buku("   ", "Buku Anonim", 5)',
        'hasil' => 'Tidak terdeteksi error',
        'status' => 'Tidak Lolos'
    ];
} catch (InvalidArgumentException $e) {
    $laporanPengujian[] = [
        'kategori' => 'Tidak Valid',
        'kasus' => 'Kasus Ilegal 1: Kode Buku Kosong',
        'aksi' => 'new Buku("   ", "Buku Anonim", 5)',
        'hasil' => 'Tertangkap: ' . $e->getMessage(),
        'status' => 'Lolos Validasi'
    ];
}

// Kasus Tidak Valid 2: Judul Kurang dari 3 Karakter
try {
    $bukuInvalid2 = new Buku("BK-003", "AI", 5);
    $laporanPengujian[] = [
        'kategori' => 'Tidak Valid',
        'kasus' => 'Kasus Ilegal 2: Judul Terlalu Pendek ("AI")',
        'aksi' => 'new Buku("BK-003", "AI", 5)',
        'hasil' => 'Tidak terdeteksi error',
        'status' => 'Tidak Lolos'
    ];
} catch (InvalidArgumentException $e) {
    $laporanPengujian[] = [
        'kategori' => 'Tidak Valid',
        'kasus' => 'Kasus Ilegal 2: Judul Terlalu Pendek ("AI")',
        'aksi' => 'new Buku("BK-003", "AI", 5)',
        'hasil' => 'Tertangkap: ' . $e->getMessage(),
        'status' => 'Lolos Validasi'
    ];
}

// Kasus Tidak Valid 3: Pengurangan Melebihi Stok Tersedia
try {
    $bukuTest = new Buku("BK-004", "Basis Data Relasional", 4);
    $bukuTest->kurangiStok(10); // Stok hanya 4, minta 10
    $laporanPengujian[] = [
        'kategori' => 'Tidak Valid',
        'kasus' => 'Kasus Ilegal 3: Penarikan Melebihi Stok',
        'aksi' => 'Stok 4 diminta kurangiStok(10)',
        'hasil' => 'Tidak terdeteksi error',
        'status' => 'Tidak Lolos'
    ];
} catch (InvalidArgumentException $e) {
    $laporanPengujian[] = [
        'kategori' => 'Tidak Valid',
        'kasus' => 'Kasus Ilegal 3: Penarikan Melebihi Stok',
        'aksi' => 'Stok 4 diminta kurangiStok(10)',
        'hasil' => 'Tertangkap: ' . $e->getMessage(),
        'status' => 'Lolos Validasi'
    ];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas 2 - Getter, Setter, & Validasi Buku | PBO Pertemuan 05</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 text-slate-800 p-4 md:p-8 font-sans min-h-screen">
    <div class="max-w-4xl mx-auto space-y-6">

        <?php renderNavPertemuan("05", "Tugas 2 - Getter, Setter, & Validasi Buku"); ?>

        <!-- Hero Card -->
        <div class="bg-blue-900 text-white p-6 md:p-8 rounded-2xl shadow-md space-y-3">
            <div class="inline-block bg-white/20 border border-white/30 text-white px-3 py-1 rounded-full text-xs font-semibold tracking-wide">
                Tugas 2 &bull; Modul Enkapsulasi
            </div>
            <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">Manajemen Stok Buku Terenkapsulasi</h1>
            <p class="text-blue-200 text-sm md:text-base leading-relaxed">
                Implementasi class Buku dengan kode buku read-only, validasi judul minimal 3 karakter, serta operasi tambah/kurang stok defensif tanpa properti setter publik bebas.
            </p>
        </div>

        <!-- Tabel Pengujian -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <div class="flex justify-between items-center">
                <h2 class="text-base font-bold text-slate-900 border-l-4 border-blue-800 pl-3">Tabel Hasil Pengujian Input (2 Valid & 3 Ilegal)</h2>
                <span class="text-xs bg-emerald-100 text-emerald-800 font-bold px-2.5 py-1 rounded-md">5 Kasus Teruji 100%</span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left border border-slate-200 rounded-xl overflow-hidden">
                    <thead class="bg-slate-100 text-slate-700 font-bold uppercase tracking-wider">
                        <tr>
                            <th class="p-3 border-b border-slate-200">Skenario Uji</th>
                            <th class="p-3 border-b border-slate-200">Instruksi / Masukan</th>
                            <th class="p-3 border-b border-slate-200">Respons Eksekusi</th>
                            <th class="p-3 border-b border-slate-200 text-center">Hasil</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-mono">
                        <?php foreach ($laporanPengujian as $item): ?>
                            <tr class="<?php echo $item['kategori'] === 'Valid' ? 'hover:bg-emerald-50/30' : 'hover:bg-rose-50/30'; ?>">
                                <td class="p-3 font-bold text-slate-800 font-sans"><?php echo $item['kasus']; ?></td>
                                <td class="p-3 text-slate-600"><?php echo htmlspecialchars($item['aksi']); ?></td>
                                <td class="p-3 <?php echo $item['kategori'] === 'Valid' ? 'text-emerald-800 font-semibold' : 'text-rose-700'; ?>">
                                    <?php echo htmlspecialchars($item['hasil']); ?>
                                </td>
                                <td class="p-3 text-center">
                                    <span class="inline-block px-2 py-0.5 rounded text-[11px] font-bold <?php echo $item['kategori'] === 'Valid' ? 'bg-emerald-100 text-emerald-800' : 'bg-blue-100 text-blue-900'; ?>">
                                        <?php echo $item['status']; ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Catatan Evaluasi -->
        <div class="p-5 bg-white border border-slate-200 rounded-2xl shadow-sm text-xs text-slate-600 leading-relaxed space-y-2">
            <h3 class="font-bold text-slate-900 text-sm">Mengapa tambahStok() dan kurangiStok() Lebih Aman dari setStok()?</h3>
            <p>
                Jika disediakan <code>setStok(int $n)</code>, pengguna class dapat langsung mengubah stok dari 100 menjadi 0 atau angka negatif tanpa validasi riwayat. Dengan <code>tambahStok()</code> dan <code>kurangiStok()</code>, kuantitas stok dijamin selalu non-negatif, setiap perubahan wajib bernilai positif, dan peminjaman buku tidak dapat melebihi persediaan riil perpustakaan.
            </p>
        </div>

        <!-- Footer -->
        <?php renderFooterLaboratorium(); ?>
    </div>
</body>
</html>
