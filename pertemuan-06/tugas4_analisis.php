<?php
declare(strict_types=1);

// Tugas 4: Analisis Kritis Hubungan IS-A vs HAS-A (Komposisi)
// Modul Praktikum PBO Pertemuan 6: Inheritance (Pewarisan Class)
// Muhamad Mulqi Adiyat Abdilah Ruswandi (2530521082) - Teknik Informatika 3C UMMI

require_once __DIR__ . '/../libs/bootstrap.php';

$analisisHubungan = [
    [
        'relasi' => 'Mahasiswa — MahasiswaBeasiswa',
        'tipe' => 'IS-A (Inheritance)',
        'penjelasan' => 'MahasiswaBeasiswa secara konseptual adalah seorang Mahasiswa. Ia memiliki seluruh atribut identitas dasar mahasiswa (NIM, Nama, Prodi, Semester), namun memiliki aturan pembiayaan khusus bersubsidi. Sangat tepat menggunakan extends Mahasiswa.',
        'status' => 'Tepat IS-A'
    ],
    [
        'relasi' => 'Mahasiswa — Alamat',
        'tipe' => 'HAS-A (Komposisi)',
        'penjelasan' => 'Mahasiswa bukanlah Alamat, melainkan mahasiswa "memiliki" (has-a) data alamat tempat tinggal. Jika Alamat diwariskan via extends, terjadi perancuan makna objek (LSP violation). Seharusnya class Mahasiswa memiliki properti bertipe objek Alamat ($alamat).',
        'status' => 'Tepat HAS-A'
    ],
    [
        'relasi' => 'Mahasiswa — KartuPerpustakaan',
        'tipe' => 'HAS-A (Asosiasi / Komposisi)',
        'penjelasan' => 'Kartu perpustakaan adalah dokumen pendukung yang dipegang oleh mahasiswa, bukan jenis varian dari manusia/mahasiswa. Hubungan tepatnya adalah agregasi/komposisi di mana objek Mahasiswa memegang referensi objek KartuPerpustakaan.',
        'status' => 'Tepat HAS-A'
    ],
    [
        'relasi' => 'Mahasiswa — MahasiswaReguler',
        'tipe' => 'IS-A (Inheritance)',
        'penjelasan' => 'MahasiswaReguler adalah jenis nyata dari Mahasiswa yang menempuh perkuliahan umum dengan skema UKT standar institusi. Memenuhi prinsip substitusi Liskov (LSP) sehingga tepat dimodelkan sebagai class MahasiswaReguler extends Mahasiswa.',
        'status' => 'Tepat IS-A'
    ]
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tugas 4 - Analisis IS-A vs HAS-A | PBO Pertemuan 06</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 text-slate-800 p-4 md:p-8 font-sans min-h-screen">
    <div class="max-w-4xl mx-auto space-y-6">

        <?php renderNavPertemuan("06", "Tugas 4 - Analisis IS-A vs HAS-A"); ?>

        <!-- Hero Card -->
        <div class="bg-blue-900 text-white p-6 md:p-8 rounded-2xl shadow-md space-y-3">
            <div class="inline-block bg-white/20 border border-white/30 text-white px-3 py-1 rounded-full text-xs font-semibold tracking-wide">
                Tugas 4 &bull; Modul Inheritance
            </div>
            <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">Kajian Relasi Objek: IS-A vs HAS-A</h1>
            <p class="text-blue-200 text-sm md:text-base leading-relaxed">
                Evaluasi arsitektural untuk membedakan kapan sebuah relasi harus dimodelkan melalui pewarisan class (*inheritance / is-a*) dan kapan harus diselesaikan menggunakan komposisi (*composition / has-a*).
            </p>
        </div>

        <!-- Tabel Analisis 4 Studi Kasus -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <h2 class="text-base font-bold text-slate-900 border-l-4 border-blue-800 pl-3">Evaluasi 4 Skenario Relasi Modul</h2>
            <div class="space-y-3">
                <?php foreach ($analisisHubungan as $item): ?>
                    <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 space-y-2">
                        <div class="flex flex-wrap justify-between items-center gap-2">
                            <span class="font-bold text-slate-900 text-sm"><?php echo htmlspecialchars($item['relasi']); ?></span>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold <?php echo str_contains($item['tipe'], 'IS-A') ? 'bg-blue-100 text-blue-900 border border-blue-200' : 'bg-emerald-100 text-emerald-800 border border-emerald-200'; ?>">
                                <?php echo htmlspecialchars($item['tipe']); ?>
                            </span>
                        </div>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            <?php echo htmlspecialchars($item['penjelasan']); ?>
                        </p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Kasus Desain Keliru dan Solusinya -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <h2 class="text-base font-bold text-slate-900 border-l-4 border-rose-600 pl-3">Studi Kasus Antipattern: Pewarisan yang Keliru</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs">
                <div class="p-4 bg-rose-50 border border-rose-200 rounded-xl space-y-2">
                    <span class="font-bold text-rose-900 block">Desain Keliru (Misused Inheritance):</span>
                    <pre class="font-mono bg-white p-2.5 rounded border border-rose-200 text-slate-800 overflow-x-auto">// KELIRU: Memakai extends hanya
// demi menggunakan fungsi validasi
class Mahasiswa extends ValidatorForm {
    public string $nim;
    public string $nama;
}</pre>
                    <p class="text-rose-800 leading-relaxed">
                        <strong>Masalah:</strong> Mahasiswa bukanlah jenis dari FormValidator (*violates is-a rule*). Pewarisan ini mengotori antarmuka Mahasiswa dengan method-method form validator yang tidak relevan dengan entitas akademik.
                    </p>
                </div>

                <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl space-y-2">
                    <span class="font-bold text-emerald-900 block">Solusi Benar (Composition / HAS-A):</span>
                    <pre class="font-mono bg-white p-2.5 rounded border border-emerald-200 text-slate-800 overflow-x-auto">// BENAR: Mahasiswa mendelegasikan
// validasi ke instance Validator
class Mahasiswa {
    public function __construct(
        private string $nim,
        private string $nama,
        private ValidatorForm $validator
    ) {
        $this-&gt;validator-&gt;validasiNim($nim);
    }
}</pre>
                    <p class="text-emerald-800 leading-relaxed">
                        <strong>Keuntungan:</strong> Prinsip *Favor Composition over Inheritance* terpenuhi. Mahasiswa tetap fokus sebagai entitas data, sedangkan urusan validasi dikomposisikan secara modular.
                    </p>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <?php renderFooterLaboratorium(); ?>
    </div>
</body>
</html>
