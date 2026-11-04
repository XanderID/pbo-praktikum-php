<?php
declare(strict_types=1);

// Contoh 3: Perbedaan Akses Private versus Protected dalam Pewarisan
// Modul Praktikum PBO Pertemuan 6: Inheritance (Pewarisan Class)
// Muhamad Mulqi Adiyat Abdilah Ruswandi (2530521082) - Teknik Informatika 3C UMMI

require_once __DIR__ . '/../libs/bootstrap.php';

class MahasiswaAkses
{
    private string $nim = '2530521082';
    protected string $kategori = 'Sivitas Akademika UMMI';

    public function getNim(): string
    {
        return $this->nim;
    }
}

class MahasiswaRegulerAkses extends MahasiswaAkses
{
    public function info(): string
    {
        // $this->nim; // KELIRU: private milik parent tidak dapat diakses langsung oleh child
        // $this->kategori; // BENAR: protected dapat diakses langsung oleh turunan
        return $this->getNim() . ' / ' . $this->kategori;
    }
}

$m = new MahasiswaRegulerAkses();
$outputValid = $m->info();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contoh 3 - Private vs Protected | PBO Pertemuan 06</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 text-slate-800 p-4 md:p-8 font-sans min-h-screen">
    <div class="max-w-4xl mx-auto space-y-6">

        <?php renderNavPertemuan("06", "Contoh 3 - Private vs Protected"); ?>

        <!-- Hero Card -->
        <div class="bg-blue-900 text-white p-6 md:p-8 rounded-2xl shadow-md space-y-3">
            <div class="inline-block bg-white/20 border border-white/30 text-white px-3 py-1 rounded-full text-xs font-semibold tracking-wide">
                Percobaan 6.3 &bull; Modul Inheritance
            </div>
            <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">Perbandingan Private vs Protected</h1>
            <p class="text-blue-200 text-sm md:text-base leading-relaxed">
                Memahami batas enkapsulasi dalam hierarki pewarisan. Properti <code>private</code> terikat ketat pada class asalnya, sedangkan <code>protected</code> memberikan izin akses kepada seluruh cabang subclass tanpa membukanya ke publik luar.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                <h2 class="text-base font-bold text-slate-900 border-l-4 border-blue-800 pl-3">Eksperimen Hak Akses Child</h2>
                <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 font-mono text-xs text-slate-700 leading-relaxed overflow-x-auto">
                    <pre>&lt;?php
class MahasiswaAkses {
    private string $nim = '2530521082';
    protected string $kategori = 'Sivitas Akademika';
    public function getNim(): string { return $this-&gt;nim; }
}

class MahasiswaRegulerAkses extends MahasiswaAkses {
    public function info(): string {
        // return $this-&gt;nim; // DITOLAK (Private)
        return $this-&gt;getNim() . ' / ' . $this-&gt;kategori; // DIIZINKAN
    }
}</pre>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                <h2 class="text-base font-bold text-slate-900 border-l-4 border-emerald-600 pl-3">Hasil Eksekusi & Evaluasi</h2>
                
                <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl space-y-2">
                    <span class="text-xs font-semibold text-emerald-900 block">Keluaran $m->info():</span>
                    <span class="text-base font-mono font-bold text-emerald-900"><?php echo htmlspecialchars($outputValid); ?></span>
                </div>

                <div class="space-y-3 text-xs">
                    <div class="p-3 bg-rose-50 border border-rose-200 rounded-xl text-rose-900">
                        <strong>Mengapa $this->nim Ditolak pada Child?</strong><br>
                        Karena modifier <code>private</code> menjamin bahwa hanya class <code>MahasiswaAkses</code> yang dapat membaca atau menulis properti tersebut. Hal ini mencegah subclass merusak internal state parent secara tidak sengaja.
                    </div>

                    <div class="p-3 bg-blue-50 border border-blue-200 rounded-xl text-blue-900">
                        <strong>Mengapa $this->kategori Berhasil?</strong><br>
                        Karena modifier <code>protected</code> memang dirancang untuk memperluas akses ke seluruh hierarki turunan (*inheritance-scope*), namun tetap memblokir akses jika dipanggil dari luar (misal <code>$m-&gt;kategori</code>).
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <?php renderFooterLaboratorium(); ?>
    </div>
</body>
</html>
