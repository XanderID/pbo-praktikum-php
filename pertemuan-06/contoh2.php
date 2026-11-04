<?php
declare(strict_types=1);

// Contoh 2: Constructor Child dan Pemanggilan parent::__construct()
// Modul Praktikum PBO Pertemuan 6: Inheritance (Pewarisan Class)
// Muhamad Mulqi Adiyat Abdilah Ruswandi (2530521082) - Teknik Informatika 3C UMMI

require_once __DIR__ . '/../libs/bootstrap.php';

class MahasiswaInduk
{
    public function __construct(private string $nim, private string $nama) {}

    public function getNim(): string
    {
        return $this->nim;
    }

    public function getNama(): string
    {
        return $this->nama;
    }
}

class MahasiswaBeasiswaKhusus extends MahasiswaInduk
{
    public function __construct(
        string $nim,
        string $nama,
        private string $jenisBeasiswa
    ) {
        // Wajib memanggil constructor parent agar bagian data umum diinisialisasi
        parent::__construct($nim, $nama);
    }

    public function info(): string
    {
        return $this->getNim() . ' - ' . $this->getNama() . ' / Beasiswa: ' . $this->jenisBeasiswa;
    }
}

$mhs = new MahasiswaBeasiswaKhusus('2530521015', 'Siti Nurhaliza', 'Prestasi Akademik');
$output = $mhs->info();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contoh 2 - Constructor Chaining | PBO Pertemuan 06</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 text-slate-800 p-4 md:p-8 font-sans min-h-screen">
    <div class="max-w-4xl mx-auto space-y-6">

        <?php renderNavPertemuan("06", "Contoh 2 - Constructor Chaining"); ?>

        <!-- Hero Card -->
        <div class="bg-blue-900 text-white p-6 md:p-8 rounded-2xl shadow-md space-y-3">
            <div class="inline-block bg-white/20 border border-white/30 text-white px-3 py-1 rounded-full text-xs font-semibold tracking-wide">
                Percobaan 6.2 &bull; Modul Inheritance
            </div>
            <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">Constructor Parent & Child</h1>
            <p class="text-blue-200 text-sm md:text-base leading-relaxed">
                Ketika subclass mendefinisikan konstruktor sendiri, panggilan eksplisit <code>parent::__construct()</code> mutlak diperlukan agar atribut dasar pada parent dapat diinisialisasi dengan sempurna.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                <h2 class="text-base font-bold text-slate-900 border-l-4 border-blue-800 pl-3">Sintaks Constructor Chaining</h2>
                <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 font-mono text-xs text-slate-700 leading-relaxed overflow-x-auto">
                    <pre>&lt;?php
class MahasiswaInduk {
    public function __construct(
        private string $nim, 
        private string $nama
    ) {}
}

class MahasiswaBeasiswaKhusus extends MahasiswaInduk {
    public function __construct(
        string $nim, 
        string $nama, 
        private string $jenisBeasiswa
    ) {
        parent::__construct($nim, $nama); // Delegasi ke parent
    }

    public function info(): string {
        return $this-&gt;getNama() . ' / ' . $this-&gt;jenisBeasiswa;
    }
}</pre>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                <h2 class="text-base font-bold text-slate-900 border-l-4 border-emerald-600 pl-3">Hasil Evaluasi Objek</h2>
                
                <div class="p-4 bg-blue-50 border border-blue-200 rounded-xl space-y-2">
                    <span class="text-xs font-semibold text-blue-900 block">Keluaran Informasi Lengkap:</span>
                    <span class="text-base font-mono font-bold text-blue-900"><?php echo htmlspecialchars($output); ?></span>
                </div>

                <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-600 leading-relaxed space-y-2">
                    <h3 class="font-bold text-slate-800">Apa Akibat Jika Lupa Memanggil parent::__construct()?</h3>
                    <p>
                        Jika panggilan <code>parent::__construct()</code> dihilangkan, properti <code>$nim</code> dan <code>$nama</code> pada class parent tidak terinisialisasi. Pada PHP 8+, pemanggilan <code>getNim()</code> akan memicu <em>Error: Typed property MahasiswaInduk::$nim must not be accessed before initialization</em>.
                    </p>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <?php renderFooterLaboratorium(); ?>
    </div>
</body>
</html>
