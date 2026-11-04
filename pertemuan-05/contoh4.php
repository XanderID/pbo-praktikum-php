<?php
declare(strict_types=1);

// Contoh 4: Validasi Dua Aturan Bisnis
// Modul Praktikum PBO Pertemuan 5: Enkapsulasi
// Muhamad Mulqi Adiyat Abdilah Ruswandi (2530521082) - Teknik Informatika 3C UMMI

require_once __DIR__ . '/../libs/bootstrap.php';

class MahasiswaMultiValidasi
{
    private string $nama;
    private int $semester;

    public function __construct(string $nama, int $semester)
    {
        // Constructor mendelegasikan inisialisasi ke setter untuk DRY (Don't Repeat Yourself)
        $this->setNama($nama);
        $this->setSemester($semester);
    }

    public function setNama(string $nama): void
    {
        $namaBersih = trim($nama);
        if (mb_strlen($namaBersih) < 3) {
            throw new InvalidArgumentException("Nama mahasiswa minimal terdiri dari 3 karakter.");
        }
        $this->nama = $namaBersih;
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function setSemester(int $nilai): void
    {
        if ($nilai < 1 || $nilai > 14) {
            throw new InvalidArgumentException("Semester harus berupa angka antara 1 sampai 14.");
        }
        $this->semester = $nilai;
    }

    public function getSemester(): int
    {
        return $this->semester;
    }
}

// Uji masukan dengan spasi tepi (sanitasi trim & mb_strlen)
$m = new MahasiswaMultiValidasi("   Siti Nurhaliza   ", 4);
$namaTersimpan = $m->getNama();
$semesterTersimpan = $m->getSemester();

// Uji penolakan nama terlalu pendek
$galatNama = "";
try {
    $m->setNama("Al");
} catch (InvalidArgumentException $e) {
    $galatNama = $e->getMessage();
}

// Uji penolakan semester di atas batas 14
$galatSemester = "";
try {
    $m->setSemester(18);
} catch (InvalidArgumentException $e) {
    $galatSemester = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contoh 4 - Validasi Aturan Bisnis | PBO Pertemuan 05</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 text-slate-800 p-4 md:p-8 font-sans min-h-screen">
    <div class="max-w-4xl mx-auto space-y-6">

        <?php renderNavPertemuan("05", "Contoh 4 - Validasi Dua Aturan Bisnis"); ?>

        <!-- Hero Card -->
        <div class="bg-blue-900 text-white p-6 md:p-8 rounded-2xl shadow-md space-y-3">
            <div class="inline-block bg-white/20 border border-white/30 text-white px-3 py-1 rounded-full text-xs font-semibold tracking-wide">
                Percobaan 5.4 &bull; Modul Enkapsulasi
            </div>
            <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">Konsolidasi Validasi Bisnis</h1>
            <p class="text-blue-200 text-sm md:text-base leading-relaxed">
                Penerapan sanitasi string trim(), pengukuran multibyte mb_strlen(), serta rentang numerik semester. Seluruh logika validasi dipusatkan pada setter dan dipanggil ulang oleh konstruktor.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                <h2 class="text-base font-bold text-slate-900 border-l-4 border-blue-800 pl-3">Pengujian Masukan Valid</h2>
                
                <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 space-y-3 text-xs">
                    <div>
                        <span class="text-slate-500 block">Masukan Awal (Dengan Spasi Luar):</span>
                        <code class="font-bold text-slate-800">"&nbsp;&nbsp;&nbsp;Siti Nurhaliza&nbsp;&nbsp;&nbsp;"</code>, Semester <code>4</code>
                    </div>
                    <div>
                        <span class="text-slate-500 block">Hasil Setelah Sanitasi & Simpan:</span>
                        <code class="font-bold text-blue-900 text-sm">"<?php echo htmlspecialchars($namaTersimpan); ?>"</code> (Panjang: <?php echo mb_strlen($namaTersimpan); ?> karakter)
                    </div>
                    <div>
                        <span class="text-slate-500 block">Semester Aktif:</span>
                        <code class="font-bold text-emerald-700 text-sm">Semester <?php echo $semesterTersimpan; ?></code>
                    </div>
                </div>

                <div class="p-3 bg-blue-50 border border-blue-200 rounded-xl text-xs text-blue-900 leading-relaxed">
                    <strong>Prinsip DRY:</strong> Karena constructor langsung memanggil <code>setNama()</code> dan <code>setSemester()</code>, aturan minimal 3 karakter dan rentang 1–14 tidak ditulis berulang dua kali.
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                <h2 class="text-base font-bold text-slate-900 border-l-4 border-rose-600 pl-3">Hasil Penolakan Data Tidak Valid</h2>
                
                <div class="space-y-3 text-xs">
                    <div class="p-3 bg-rose-50 border border-rose-200 rounded-xl">
                        <span class="font-bold text-rose-900 block">Uji 1: Nama Kurang dari 3 Karakter ("Al")</span>
                        <span class="text-rose-700 font-mono mt-1 block">Hasil: <?php echo htmlspecialchars($galatNama); ?></span>
                    </div>

                    <div class="p-3 bg-rose-50 border border-rose-200 rounded-xl">
                        <span class="font-bold text-rose-900 block">Uji 2: Semester di Luar Batas (18)</span>
                        <span class="text-rose-700 font-mono mt-1 block">Hasil: <?php echo htmlspecialchars($galatSemester); ?></span>
                    </div>
                </div>

                <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-600 leading-relaxed">
                    Objek selalu menjamin status dirinya berada dalam kondisi valid (*always valid state*) sebelum dan sesudah setiap method dipanggil.
                </div>
            </div>
        </div>

        <!-- Footer -->
        <?php renderFooterLaboratorium(); ?>
    </div>
</body>
</html>
