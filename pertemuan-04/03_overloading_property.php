<?php
declare(strict_types=1);

// Percobaan C: Property Overloading (__get, __set, __isset, __unset)
// Modul Praktikum PBO Pertemuan 4
// Muhamad Mulqi Adiyat Abdilah Ruswandi (2530521082) - Teknik Informatika 3C UMMI

require_once __DIR__ . '/../libs/bootstrap.php';

class MahasiswaDinamis
{
    private array $atributTambahan = [];

    // Daftar atribut dinamis yang diizinkan untuk mencegah polusi data (whitelisting)
    private const ATRIBUT_DIIZINKAN = ['hobi', 'asalSekolah', 'agama', 'ukuranJaket', 'minatRiset'];

    public function __construct(
        public string $nim,
        public string $nama,
        public int $semester = 1
    ) {}

    public function __set(string $kunci, mixed $nilai): void
    {
        if (!in_array($kunci, self::ATRIBUT_DIIZINKAN, true)) {
            throw new InvalidArgumentException("Atribut '{$kunci}' tidak diizinkan dalam daftar atribut dinamis.");
        }
        $this->atributTambahan[$kunci] = $nilai;
    }

    public function __get(string $kunci): mixed
    {
        if (!array_key_exists($kunci, $this->atributTambahan)) {
            throw new OutOfBoundsException("Atribut '{$kunci}' belum didefinisikan pada objek.");
        }
        return $this->atributTambahan[$kunci];
    }

    public function __isset(string $kunci): bool
    {
        return isset($this->atributTambahan[$kunci]);
    }

    public function __unset(string $kunci): void
    {
        unset($this->atributTambahan[$kunci]);
    }

    public function getSemuaAtributDinamis(): array
    {
        return $this->atributTambahan;
    }
}

// Inisialisasi Objek Mahasiswa Dinamis
$mhs = new MahasiswaDinamis("2530521082", "Muhamad Mulqi Adiyat Abdilah Ruswandi", 3);

// Langkah 1: Menulis properti dinamis via __set()
$mhs->hobi = "Pengembangan Aplikasi Web";
$mhs->ukuranJaket = "L";
$mhs->minatRiset = "Kecerdasan Buatan & Arsitektur Cloud";

// Langkah 2: Membaca properti dinamis via __get()
$bacaHobi = $mhs->hobi;
$bacaJaket = $mhs->ukuranJaket;

// Langkah 3: Memeriksa keberadaan properti via __isset()
$cekAdaJaket = isset($mhs->ukuranJaket);
$cekAdaAsal = isset($mhs->asalSekolah); // Belum diisi -> false

// Langkah 4: Menghapus salah satu properti dinamis via __unset()
$mhsUjiUnset = clone $mhs;
unset($mhsUjiUnset->ukuranJaket);
$cekSetelahUnset = isset($mhsUjiUnset->ukuranJaket);

// Langkah 5: Pengujian pelemparan eksepsi saat mengakses atribut tak diizinkan
$pesanEksepsi = "";
try {
    $mhs->passwordRahasia = "123456"; // Tidak terdaftar di whitelist
} catch (InvalidArgumentException $e) {
    $pesanEksepsi = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>03 - Overloading Property | PBO Pertemuan 4</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 text-slate-800 p-4 md:p-8 font-sans min-h-screen">
    <div class="max-w-4xl mx-auto space-y-6">

        <?php renderNavPertemuan("04", "Property Overloading"); ?>

        <!-- Hero Card -->
        <div class="bg-blue-900 text-white p-6 md:p-8 rounded-2xl shadow-md space-y-3">
            <div class="inline-block bg-white/20 border border-white/30 text-white px-3 py-1 rounded-full text-xs font-semibold tracking-wide">
                Percobaan 4.3: Magic Methods Properti
            </div>
            <h1 class="text-xl md:text-3xl font-extrabold tracking-tight">Overloading Property pada PHP</h1>
            <p class="text-xs md:text-sm text-blue-200 leading-relaxed max-w-2xl">
                Memahami konsep akses properti dinamis menggunakan 4 magic methods utama (__set, __get, __isset, __unset) 
                serta menerapkan pembatasan atribut (whitelisting) untuk menjaga kejelasan arsitektur kelas.
            </p>
        </div>

        <!-- Perbedaan Overloading PHP vs Bahasa Tradisional -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-3">
            <h2 class="text-base font-bold text-blue-900 border-b border-slate-100 pb-2">Perbedaan Fundamental Overloading</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs text-slate-600">
                <div class="bg-slate-50 border border-slate-200 p-4 rounded-xl space-y-1.5">
                    <span class="font-bold text-slate-900 block text-sm">Overloading Tradisional (Java / C++)</span>
                    <p class="leading-relaxed">
                        Mendefinisikan beberapa method dengan <strong>nama yang sama</strong> tetapi memiliki 
                        <strong>signature parameter</strong> (jumlah atau tipe data) yang berbeda. 
                        Ditentukan pada fase kompilasi (compile-time polymorphism).
                    </p>
                </div>
                <div class="bg-blue-50 border border-blue-200 p-4 rounded-xl space-y-1.5">
                    <span class="font-bold text-blue-900 block text-sm">Overloading Versi PHP (Magic Methods)</span>
                    <p class="text-blue-900 leading-relaxed">
                        PHP tidak mendukung multiple signature. Overloading pada PHP adalah <strong>pembuatan properti atau method secara dinamis saat runtime</strong> 
                        ketika kode mengakses member yang tidak dideklarasikan atau tidak dapat diakses (private/protected).
                    </p>
                </div>
            </div>
        </div>

        <!-- Tabel Pembuktian 4 Magic Methods -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <h3 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-2">Demonstrasi 4 Magic Methods Properti</h3>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-slate-100 text-slate-700">
                            <th class="p-3 rounded-l-lg">Magic Method</th>
                            <th class="p-3">Sintaks Pemicu</th>
                            <th class="p-3">Nilai yang Diproses</th>
                            <th class="p-3 rounded-r-lg">Hasil Pengujian</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-mono">
                        <tr>
                            <td class="p-3 font-bold text-blue-900">__set($kunci, $nilai)</td>
                            <td class="p-3 text-slate-600">$mhs->hobi = "Pengembangan Web";</td>
                            <td class="p-3 text-slate-800">Menulis ke array internal</td>
                            <td class="p-3"><span class="bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded text-[11px] font-semibold">Tersimpan</span></td>
                        </tr>
                        <tr>
                            <td class="p-3 font-bold text-blue-900">__get($kunci)</td>
                            <td class="p-3 text-slate-600">echo $mhs->hobi;</td>
                            <td class="p-3 text-slate-800">Mengambil dari array internal</td>
                            <td class="p-3 font-sans font-medium text-slate-900"><?php echo htmlspecialchars((string)$bacaHobi); ?></td>
                        </tr>
                        <tr>
                            <td class="p-3 font-bold text-blue-900">__isset($kunci)</td>
                            <td class="p-3 text-slate-600">isset($mhs->ukuranJaket)</td>
                            <td class="p-3 text-slate-800">Cek keberadaan kunci</td>
                            <td class="p-3 font-sans font-medium text-emerald-700"><?php echo $cekAdaJaket ? "True (Kunci Ada)" : "False"; ?></td>
                        </tr>
                        <tr>
                            <td class="p-3 font-bold text-blue-900">__unset($kunci)</td>
                            <td class="p-3 text-slate-600">unset($mhs->ukuranJaket);</td>
                            <td class="p-3 text-slate-800">Hapus elemen dari array</td>
                            <td class="p-3 font-sans font-medium text-rose-700"><?php echo $cekSetelahUnset ? "Masih Ada" : "Terhapus (False)"; ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pengujian Proteksi Keamanan Whitelist -->
        <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-3">
            <h3 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-2">Pengujian Whitelisting & Proteksi Data</h3>
            <p class="text-xs text-slate-600 leading-relaxed">
                Menghindari risiko penyimpanan atribut liar secara tak terbatas. Pengujian dilakukan dengan sengaja menulis 
                properti tidak dikenal: <code>$mhs->passwordRahasia = '123456'</code>.
            </p>
            <div class="bg-rose-50 border border-rose-200 p-3.5 rounded-xl text-xs space-y-1">
                <span class="font-bold text-rose-900 block">Eksepsi Berhasil Ditangkap:</span>
                <p class="font-mono text-rose-800"><?php echo htmlspecialchars($pesanEksepsi); ?></p>
                <p class="text-slate-600 mt-1">Status: Sistem berhasil menolak penulisan atribut yang tidak terdaftar di konstanta izin.</p>
            </div>
        </div>

        <!-- Tombol Aksi Bawah -->
        <div class="flex justify-between items-center pt-2">
            <a href="02_destructor.php" class="text-xs font-semibold text-blue-700 hover:text-blue-900">Kembali ke Percobaan Destructor</a>
            <a href="04_overloading_method.php" class="bg-blue-800 hover:bg-blue-900 text-white font-semibold text-xs px-4 py-2 rounded-xl transition">
                Lanjut ke Overloading Method (__call)
            </a>
        </div>

    </div>
</body>
</html>
