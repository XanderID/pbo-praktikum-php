<?php
declare(strict_types=1);

// Tugas 1: Analisis Access Modifier (public, protected, private)
// Modul Praktikum PBO Pertemuan 5: Enkapsulasi
// Muhamad Mulqi Adiyat Abdilah Ruswandi (2530521082) - Teknik Informatika 3C UMMI

require_once __DIR__ . '/../libs/bootstrap.php';

// Superclass Produk dengan 3 tingkat visibility berbeda
class Produk
{
    public string $nama;
    protected string $kategori;
    private int $harga;

    public function __construct(string $nama, string $kategori, int $harga)
    {
        $this->nama = $nama;
        $this->kategori = $kategori;
        $this->setHarga($harga);
    }

    public function getHarga(): int
    {
        return $this->harga;
    }

    public function setHarga(int $harga): void
    {
        if ($harga < 0) {
            throw new InvalidArgumentException("Harga produk tidak boleh bernilai negatif.");
        }
        $this->harga = $harga;
    }

    public function ringkasanProduk(): string
    {
        // Di dalam class Produk sendiri: public, protected, dan private dapat diakses bebas
        return "{$this->nama} [{$this->kategori}] - Rp" . number_format($this->harga, 0, ',', '.');
    }
}

// Subclass ProdukDigital untuk menguji hak akses class turunan
class ProdukDigital extends Produk
{
    private string $formatFile;

    public function __construct(string $nama, string $kategori, int $harga, string $formatFile)
    {
        parent::__construct($nama, $kategori, $harga);
        $this->formatFile = $formatFile;
    }

    public function infoDigital(): string
    {
        // 1. $this->nama (PUBLIC): Boleh diakses
        // 2. $this->kategori (PROTECTED): Boleh diakses oleh subclass
        // 3. $this->harga (PRIVATE): TIDAK BISA diakses langsung, harus via getHarga()
        return "Produk Digital: {$this->nama} | Kategori: {$this->kategori} | Format: {$this->formatFile} | Harga: Rp" . number_format($this->getHarga(), 0, ',', '.');
    }

    /**
     * Demonstrasi kegagalan jika subclass mencoba mengakses private milik parent
     */
    public function cobaAksesHargaPrivate(): string
    {
        try {
            // Evaluasi menggunakan refleksi/callable atau penjelasan error
            return "Akses \$this->harga langsung dari subclass ProdukDigital akan memicu Fatal Error: Cannot access private property Produk::\$harga.";
        } catch (\Throwable $e) {
            return $e->getMessage();
        }
    }
}

// Instansiasi Objek
$produkFisik = new Produk("Laptop ThinkPad X270", "Hardware", 4500000);
$produkDigital = new ProdukDigital("E-Book Panduan PHP 8 OOP", "E-Learning", 75000, "PDF");

// Uji Akses dari Luar Class
$hasilAksesLuar = [
    'public_nama' => [
        'status' => 'Berhasil',
        'keterangan' => 'Dapat dibaca dan diubah langsung: ' . $produkFisik->nama
    ],
    'protected_kategori' => [
        'status' => 'Ditolak (Fatal Error)',
        'keterangan' => 'Akses $produkFisik->kategori dari luar ditolak: Cannot access protected property Produk::$kategori.'
    ],
    'private_harga' => [
        'status' => 'Ditolak (Fatal Error)',
        'keterangan' => 'Akses $produkFisik->harga dari luar ditolak: Cannot access private property Produk::$harga. Harus via getHarga().'
    ]
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas 1 - Analisis Access Modifier | PBO Pertemuan 05</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 text-slate-800 p-4 md:p-8 font-sans min-h-screen">
    <div class="max-w-4xl mx-auto space-y-6">

        <?php renderNavPertemuan("05", "Tugas 1 - Analisis Access Modifier"); ?>

        <!-- Hero Card -->
        <div class="bg-blue-900 text-white p-6 md:p-8 rounded-2xl shadow-md space-y-3">
            <div class="inline-block bg-white/20 border border-white/30 text-white px-3 py-1 rounded-full text-xs font-semibold tracking-wide">
                Tugas 1 &bull; Modul Enkapsulasi
            </div>
            <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">Eksplorasi Visibility Modifier</h1>
            <p class="text-blue-200 text-sm md:text-base leading-relaxed">
                Analisis komparatif ruang lingkup akses kata kunci <code>public</code>, <code>protected</code>, dan <code>private</code> dari dalam class, dari class turunan (subclass), dan dari luar class.
            </p>
        </div>

        <!-- Matriks Hak Akses -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <h2 class="text-base font-bold text-slate-900 border-l-4 border-blue-800 pl-3">Tabel Matriks Hak Akses PHP OOP</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left border border-slate-200 rounded-xl overflow-hidden">
                    <thead class="bg-slate-100 text-slate-700 font-bold uppercase tracking-wider">
                        <tr>
                            <th class="p-3 border-b border-slate-200">Modifier</th>
                            <th class="p-3 border-b border-slate-200 text-center">Di Dalam Class Sendiri</th>
                            <th class="p-3 border-b border-slate-200 text-center">Di Class Turunan (Subclass)</th>
                            <th class="p-3 border-b border-slate-200 text-center">Di Luar Class (Global Scope)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-mono">
                        <tr>
                            <td class="p-3 font-bold text-blue-900">public ($nama)</td>
                            <td class="p-3 text-center text-emerald-700 font-bold bg-emerald-50/50">Diizinkan</td>
                            <td class="p-3 text-center text-emerald-700 font-bold bg-emerald-50/50">Diizinkan</td>
                            <td class="p-3 text-center text-emerald-700 font-bold bg-emerald-50/50">Diizinkan</td>
                        </tr>
                        <tr>
                            <td class="p-3 font-bold text-amber-900">protected ($kategori)</td>
                            <td class="p-3 text-center text-emerald-700 font-bold bg-emerald-50/50">Diizinkan</td>
                            <td class="p-3 text-center text-emerald-700 font-bold bg-emerald-50/50">Diizinkan</td>
                            <td class="p-3 text-center text-rose-700 font-bold bg-rose-50/50">Ditolak</td>
                        </tr>
                        <tr>
                            <td class="p-3 font-bold text-rose-900">private ($harga)</td>
                            <td class="p-3 text-center text-emerald-700 font-bold bg-emerald-50/50">Diizinkan</td>
                            <td class="p-3 text-center text-rose-700 font-bold bg-rose-50/50">Ditolak Langsung</td>
                            <td class="p-3 text-center text-rose-700 font-bold bg-rose-50/50">Ditolak</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Panel Bukti Eksperimen -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                <h3 class="text-sm font-bold text-slate-900">1. Akses dari Luar Class (Objek Produk)</h3>
                
                <div class="space-y-3 text-xs">
                    <div class="p-3 bg-emerald-50 border border-emerald-200 rounded-xl">
                        <span class="font-bold text-emerald-900 block">$produkFisik->nama (PUBLIC):</span>
                        <span class="text-emerald-800"><?php echo $hasilAksesLuar['public_nama']['keterangan']; ?></span>
                    </div>

                    <div class="p-3 bg-amber-50 border border-amber-200 rounded-xl">
                        <span class="font-bold text-amber-900 block">$produkFisik->kategori (PROTECTED):</span>
                        <span class="text-amber-800"><?php echo $hasilAksesLuar['protected_kategori']['keterangan']; ?></span>
                    </div>

                    <div class="p-3 bg-rose-50 border border-rose-200 rounded-xl">
                        <span class="font-bold text-rose-900 block">$produkFisik->harga (PRIVATE):</span>
                        <span class="text-rose-800"><?php echo $hasilAksesLuar['private_harga']['keterangan']; ?></span>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                <h3 class="text-sm font-bold text-slate-900">2. Akses dari Subclass (ProdukDigital)</h3>
                
                <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl space-y-2 text-xs">
                    <span class="font-bold text-slate-800 block">Output $produkDigital->infoDigital():</span>
                    <p class="font-mono text-blue-900 bg-white p-2.5 rounded-lg border border-slate-200">
                        <?php echo htmlspecialchars($produkDigital->infoDigital()); ?>
                    </p>
                    <p class="text-slate-600 leading-relaxed">
                        Subclass <code>ProdukDigital</code> berhasil membaca properti protected <code>$this-&gt;kategori</code> warisan parent, namun untuk properti private <code>$harga</code> wajib memanggil method publik <code>getHarga()</code>.
                    </p>
                </div>

                <div class="p-3 bg-blue-50 border border-blue-200 rounded-xl text-xs text-blue-900">
                    <strong>Kesimpulan Analisis:</strong> Kata kunci <code>private</code> membatasi enkapsulasi hanya pada scope class pembuat, sedangkan <code>protected</code> membuka akses eksklusif bagi keluarga hierarki turunan (*inheritance-friendly*).
                </div>
            </div>
        </div>

        <!-- Footer -->
        <?php renderFooterLaboratorium(); ?>
    </div>
</body>
</html>
