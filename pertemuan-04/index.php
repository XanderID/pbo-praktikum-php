<?php
declare(strict_types=1);

// Berkas utama aplikasi CRUD Mahasiswa berbasis OOP
// Modul Praktikum PBO Pertemuan 4: Constructor, Destructor, & Overloading
// Muhamad Mulqi Adiyat Abdilah Ruswandi (2530521082) - Teknik Informatika 3C UMMI

// Class harus dimuat sebelum session_start agar objek tersimpan dapat dipulihkan sempurna
require_once __DIR__ . '/Mahasiswa.php';
require_once __DIR__ . '/DataMahasiswa.php';
require_once __DIR__ . '/../libs/bootstrap.php';

session_start();

function sanitasi(mixed $nilai): string
{
    return htmlspecialchars((string)$nilai, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Inisialisasi repositori dengan data session
$repo = new DataMahasiswa($_SESSION['pbo4_mahasiswa'] ?? []);

// Ambil dan bersihkan notifikasi flash
$pesanSukses = $_SESSION['pbo4_flash_sukses'] ?? '';
$pesanGalat  = $_SESSION['pbo4_flash_galat'] ?? '';
unset($_SESSION['pbo4_flash_sukses'], $_SESSION['pbo4_flash_galat']);

$daftarAgama = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'];
$daftarProdi = [
    'Teknik Informatika' => 'Teknik Informatika (Fakultas Sains dan Teknologi)',
    'Sistem Informasi'   => 'Sistem Informasi (Fakultas Sains dan Teknologi)',
    'Teknik Sipil'       => 'Teknik Sipil (Fakultas Sains dan Teknologi)',
    'Pendidikan TI'      => 'Pendidikan Teknologi Informasi (FKIP)'
];

// Inisialisasi token CSRF
if (empty($_SESSION['pbo4_csrf'])) {
    $_SESSION['pbo4_csrf'] = bin2hex(random_bytes(32));
}

// Penanganan Request Formulir POST (Tambah, Ubah, Hapus)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $tokenPost = (string)($_POST['csrf_token'] ?? '');
        if (!hash_equals($_SESSION['pbo4_csrf'], $tokenPost)) {
            throw new InvalidArgumentException("Token keamanan formulir tidak valid. Silakan muat ulang halaman.");
        }

        $aksi = (string)($_POST['aksi'] ?? '');

        if ($aksi === 'hapus') {
            $nimHapus = trim((string)($_POST['nim'] ?? ''));
            if (!$repo->hapus($nimHapus)) {
                throw new InvalidArgumentException("Data mahasiswa dengan NIM {$nimHapus} tidak ditemukan.");
            }
            $_SESSION['pbo4_flash_sukses'] = "Data mahasiswa dengan NIM {$nimHapus} berhasil dihapus dari sistem.";
        } elseif (in_array($aksi, ['tambah', 'ubah'], true)) {
            $nimLama     = trim((string)($_POST['nim_lama'] ?? ''));
            $nimBaru     = trim((string)($_POST['nim'] ?? ''));
            $nama        = trim((string)($_POST['nama'] ?? ''));
            $fakultas    = trim((string)($_POST['fakultas'] ?? 'Sains dan Teknologi'));
            $prodi       = trim((string)($_POST['prodi'] ?? 'Teknik Informatika'));
            $asalSekolah = trim((string)($_POST['asal_sekolah'] ?? 'Belum diisi'));
            $semesterRaw = filter_var($_POST['semester'] ?? 1, FILTER_VALIDATE_INT);
            $hobi        = trim((string)($_POST['hobi'] ?? '-'));
            $agama       = trim((string)($_POST['agama'] ?? 'Islam'));
            $ukuranJaket = trim((string)($_POST['ukuran_jaket'] ?? ''));

            if ($semesterRaw === false || $semesterRaw < 1 || $semesterRaw > 14) {
                throw new InvalidArgumentException("Semester harus berupa bilangan bulat antara 1 sampai 14.");
            }

            // Instansiasi Objek Mahasiswa melalui Constructor
            $mhsBaru = new Mahasiswa(
                nim: $nimBaru,
                nama: $nama,
                fakultas: $fakultas !== '' ? $fakultas : 'Sains dan Teknologi',
                prodi: $prodi,
                asalSekolah: $asalSekolah !== '' ? $asalSekolah : 'Belum diisi',
                semester: (int)$semesterRaw,
                hobi: $hobi !== '' ? $hobi : '-',
                agama: $agama
            );

            // Menerapkan Property Overloading (__set) untuk atribut dinamis tambahan
            if ($ukuranJaket !== '') {
                $mhsBaru->ukuranJaket = $ukuranJaket;
            }

            if ($aksi === 'tambah') {
                if (!$repo->tambah($mhsBaru)) {
                    throw new InvalidArgumentException("NIM {$nimBaru} sudah terdaftar. Gunakan NIM yang unik.");
                }
                $_SESSION['pbo4_flash_sukses'] = "Data mahasiswa {$nama} ({$nimBaru}) berhasil ditambahkan melalui constructor.";
            } else {
                if (!$repo->ubah($nimLama, $mhsBaru)) {
                    throw new InvalidArgumentException("Gagal memperbarui data. NIM baru sudah digunakan atau data lama tidak ditemukan.");
                }
                $_SESSION['pbo4_flash_sukses'] = "Perubahan data mahasiswa {$nama} berhasil disimpan.";
            }
        } else {
            throw new InvalidArgumentException("Operasi aksi formulir tidak dikenal.");
        }

        // Simpan pembaruan state repositori ke session
        $_SESSION['pbo4_mahasiswa'] = $repo->semua();
        header("Location: index.php");
        exit;
    } catch (Throwable $e) {
        $_SESSION['pbo4_flash_galat'] = $e->getMessage();
        header("Location: index.php" . (!empty($_POST['nim_lama']) ? '?edit=' . urlencode($_POST['nim_lama']) : ''));
        exit;
    }
}

// Mode Edit jika terdapat query string ?edit=NIM
$nimEdit = trim((string)($_GET['edit'] ?? ''));
$objekEdit = $nimEdit !== '' ? $repo->cari($nimEdit) : null;
$sedangEdit = ($objekEdit !== null);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pertemuan 04 - Constructor, Destructor, & Overloading | PBO PHP</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 text-slate-800 font-sans min-h-screen p-4 md:p-8">
    <div class="max-w-6xl mx-auto space-y-8">

        <?php renderNavPertemuan("04", "Constructor, Destructor, & Overloading"); ?>

        <!-- Header Banner Utama -->
        <header class="bg-blue-900 text-white rounded-2xl p-6 md:p-10 shadow-lg space-y-4">
            <div class="flex flex-wrap justify-between items-center gap-2">
                <span class="inline-block bg-white/20 border border-white/30 text-white px-3 py-1 rounded-full text-xs font-semibold tracking-wide">
                    Modul Praktikum 04: Pemrograman Berorientasi Objek
                </span>
                <span class="text-xs text-blue-200">
                    Engine: PHP <?php echo $phpVersion; ?> | Session Storage
                </span>
            </div>

            <div class="space-y-1">
                <h1 class="text-2xl md:text-4xl font-extrabold tracking-tight">Constructor, Destructor, & Overloading</h1>
                <p class="text-blue-200 text-sm md:text-base leading-relaxed max-w-3xl">
                    Implementasi siklus hidup objek pada PHP 8+: inisialisasi awal melalui constructor property promotion, 
                    pelepasan memori via destructor, serta manipulasi properti dan method dinamis menggunakan magic methods 
                    dalam studi kasus CRUD Mahasiswa.
                </p>
            </div>

            <div class="pt-4 border-t border-blue-800 flex flex-wrap gap-4 text-xs md:text-sm text-blue-200">
                <span><strong>Nama:</strong> <?php echo $namaMahasiswa; ?></span>
                <span><strong>NIM:</strong> <?php echo $nimMahasiswa; ?></span>
                <span><strong>Kelas:</strong> <?php echo $kelasMahasiswa; ?></span>
                <span><strong>Dosen:</strong> <?php echo $dosenPengampu; ?></span>
            </div>
        </header>

        <!-- Menu Navigasi Modul Percobaan & Studi Kasus -->
        <section class="space-y-3">
            <div class="flex justify-between items-center">
                <h2 class="text-lg font-bold text-slate-900 border-l-4 border-blue-800 pl-3">Modul Percobaan & Analisis Konsep</h2>
                <span class="text-xs text-slate-500 font-medium">5 Modul Praktikum Terpadu</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                
                <a href="01_constructor.php" class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm hover:shadow-md hover:border-blue-300 transition flex flex-col justify-between space-y-3">
                    <div>
                        <span class="bg-blue-100 text-blue-800 text-[10px] font-bold px-2 py-0.5 rounded uppercase">Percobaan 4.1</span>
                        <h3 class="font-bold text-slate-900 text-sm mt-1">Constructor & Nilai Default</h3>
                        <p class="text-xs text-slate-500 mt-1">Property promotion, nilai default semester, dan validasi tipe ketat.</p>
                    </div>
                    <span class="text-xs font-semibold text-blue-800">Buka Percobaan Constructor</span>
                </a>

                <a href="02_destructor.php" class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm hover:shadow-md hover:border-blue-300 transition flex flex-col justify-between space-y-3">
                    <div>
                        <span class="bg-blue-100 text-blue-800 text-[10px] font-bold px-2 py-0.5 rounded uppercase">Percobaan 4.2</span>
                        <h3 class="font-bold text-slate-900 text-sm mt-1">Destructor & Siklus Hidup</h3>
                        <p class="text-xs text-slate-500 mt-1">Pelepasan memori heap, pengaruh referensi ganda, dan beda destructor vs CRUD.</p>
                    </div>
                    <span class="text-xs font-semibold text-blue-800">Buka Percobaan Destructor</span>
                </a>

                <a href="03_overloading_property.php" class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm hover:shadow-md hover:border-blue-300 transition flex flex-col justify-between space-y-3">
                    <div>
                        <span class="bg-blue-100 text-blue-800 text-[10px] font-bold px-2 py-0.5 rounded uppercase">Percobaan 4.3</span>
                        <h3 class="font-bold text-slate-900 text-sm mt-1">Property Overloading</h3>
                        <p class="text-xs text-slate-500 mt-1">Implementasi magic methods __set, __get, __isset, __unset dan whitelist.</p>
                    </div>
                    <span class="text-xs font-semibold text-blue-800">Buka Overloading Property</span>
                </a>

                <a href="04_overloading_method.php" class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm hover:shadow-md hover:border-blue-300 transition flex flex-col justify-between space-y-3">
                    <div>
                        <span class="bg-blue-100 text-blue-800 text-[10px] font-bold px-2 py-0.5 rounded uppercase">Percobaan 4.4</span>
                        <h3 class="font-bold text-slate-900 text-sm mt-1">Method Overloading</h3>
                        <p class="text-xs text-slate-500 mt-1">Method dispatching dengan __call(), __callStatic(), dan BadMethodCallException.</p>
                    </div>
                    <span class="text-xs font-semibold text-blue-800">Buka Overloading Method</span>
                </a>

                <a href="05_studi_kasus_buku.php" class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm hover:shadow-md hover:border-blue-300 transition flex flex-col justify-between space-y-3">
                    <div>
                        <span class="bg-emerald-100 text-emerald-800 text-[10px] font-bold px-2 py-0.5 rounded uppercase">Latihan Mandiri 2-5</span>
                        <h3 class="font-bold text-slate-900 text-sm mt-1">Studi Kasus Kelas Buku</h3>
                        <p class="text-xs text-slate-500 mt-1">Penerapan terpadu constructor, destructor, dan overloading metadata katalog buku.</p>
                    </div>
                    <span class="text-xs font-semibold text-emerald-800">Buka Kasus Kelas Buku</span>
                </a>

                <a href="demo_konsep.php" class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm hover:shadow-md hover:border-blue-300 transition flex flex-col justify-between space-y-3">
                    <div>
                        <span class="bg-slate-100 text-slate-700 text-[10px] font-bold px-2 py-0.5 rounded uppercase">Live Console</span>
                        <h3 class="font-bold text-slate-900 text-sm mt-1">Uji Cepat Konsol Konsep</h3>
                        <p class="text-xs text-slate-500 mt-1">Pemeriksaan beruntun alur constructor, overloading, dan destructor.</p>
                    </div>
                    <span class="text-xs font-semibold text-slate-700">Buka Live Console</span>
                </a>

            </div>
        </section>

        <!-- Notifikasi Pesan Flash -->
        <?php if ($pesanSukses !== ''): ?>
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl text-xs md:text-sm font-semibold flex items-center justify-between">
                <span><?php echo sanitasi($pesanSukses); ?></span>
                <span class="text-emerald-600 text-xs font-bold uppercase">Berhasil</span>
            </div>
        <?php endif; ?>

        <?php if ($pesanGalat !== ''): ?>
            <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 rounded-xl text-xs md:text-sm font-semibold flex items-center justify-between">
                <span><?php echo sanitasi($pesanGalat); ?></span>
                <span class="text-rose-600 text-xs font-bold uppercase">Peringatan</span>
            </div>
        <?php endif; ?>

        <!-- Section Formulir Tambah / Ubah Mahasiswa -->
        <section class="bg-white p-6 md:p-8 rounded-2xl border border-slate-200 shadow-sm space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-4">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">
                        <?php echo $sedangEdit ? "Perbarui Data Mahasiswa" : "Tambah Mahasiswa Baru (Instansiasi Objek)"; ?>
                    </h2>
                    <p class="text-xs text-slate-500">
                        <?php echo $sedangEdit ? "Memperbarui nilai atribut pada objek yang tersimpan." : "Data form diteruskan ke __construct() untuk validasi awal sebelum disimpan ke repositori."; ?>
                    </p>
                </div>
                <?php if ($sedangEdit): ?>
                    <a href="index.php" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs px-3.5 py-1.5 rounded-lg transition self-start sm:self-auto">
                        Batalkan Edit
                    </a>
                <?php endif; ?>
            </div>

            <form method="POST" action="index.php" class="space-y-4">
                <input type="hidden" name="csrf_token" value="<?php echo sanitasi($_SESSION['pbo4_csrf']); ?>">
                <input type="hidden" name="aksi" value="<?php echo $sedangEdit ? 'ubah' : 'tambah'; ?>">
                <input type="hidden" name="nim_lama" value="<?php echo sanitasi($objekEdit?->nim ?? ''); ?>">

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                    
                    <!-- NIM -->
                    <div>
                        <label for="nim" class="block font-semibold text-slate-700 mb-1">Nomor Induk Mahasiswa (NIM): *</label>
                        <input type="text" id="nim" name="nim" required maxlength="20"
                               value="<?php echo sanitasi($objekEdit?->nim ?? ''); ?>"
                               placeholder="Contoh: 2530521082"
                               class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>

                    <!-- Nama Lengkap -->
                    <div class="md:col-span-2">
                        <label for="nama" class="block font-semibold text-slate-700 mb-1">Nama Lengkap Mahasiswa: *</label>
                        <input type="text" id="nama" name="nama" required maxlength="100"
                               value="<?php echo sanitasi($objekEdit?->nama ?? ''); ?>"
                               placeholder="Contoh: Muhamad Mulqi Adiyat Abdilah Ruswandi"
                               class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>

                    <!-- Program Studi -->
                    <div>
                        <label for="prodi" class="block font-semibold text-slate-700 mb-1">Program Studi: *</label>
                        <select id="prodi" name="prodi" required
                                class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            <?php foreach ($daftarProdi as $pKode => $pLabel): ?>
                                <option value="<?php echo sanitasi($pKode); ?>" <?php echo ($objekEdit?->prodi ?? 'Teknik Informatika') === $pKode ? 'selected' : ''; ?>>
                                    <?php echo sanitasi($pLabel); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Fakultas (Nilai Default Didukung) -->
                    <div>
                        <label for="fakultas" class="block font-semibold text-slate-700 mb-1">Fakultas: (Default Terisi)</label>
                        <input type="text" id="fakultas" name="fakultas"
                               value="<?php echo sanitasi($objekEdit?->fakultas ?? 'Sains dan Teknologi'); ?>"
                               class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>

                    <!-- Semester -->
                    <div>
                        <label for="semester" class="block font-semibold text-slate-700 mb-1">Semester Aktif: (1 - 14) *</label>
                        <input type="number" id="semester" name="semester" min="1" max="14" required
                               value="<?php echo (int)($objekEdit?->semester ?? 3); ?>"
                               class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>

                    <!-- Agama -->
                    <div>
                        <label for="agama" class="block font-semibold text-slate-700 mb-1">Agama: *</label>
                        <select id="agama" name="agama" required
                                class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            <?php foreach ($daftarAgama as $agm): ?>
                                <option value="<?php echo sanitasi($agm); ?>" <?php echo ($objekEdit?->agama ?? 'Islam') === $agm ? 'selected' : ''; ?>>
                                    <?php echo sanitasi($agm); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Asal Sekolah -->
                    <div>
                        <label for="asal_sekolah" class="block font-semibold text-slate-700 mb-1">Asal Sekolah:</label>
                        <input type="text" id="asal_sekolah" name="asal_sekolah"
                               value="<?php echo sanitasi($objekEdit?->asalSekolah ?? 'SMK Negeri 1 Sukabumi'); ?>"
                               placeholder="Contoh: SMA / SMK Asal"
                               class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>

                    <!-- Hobi Utama -->
                    <div>
                        <label for="hobi" class="block font-semibold text-slate-700 mb-1">Hobi / Minat:</label>
                        <input type="text" id="hobi" name="hobi"
                               value="<?php echo sanitasi($objekEdit?->hobi ?? 'Coding & Jaringan'); ?>"
                               class="w-full bg-slate-50 border border-slate-300 rounded-lg p-2.5 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>

                    <!-- Atribut Dinamis Tambahan (Uji Property Overloading __set) -->
                    <div class="md:col-span-3 bg-blue-50/70 p-3.5 rounded-xl border border-blue-200">
                        <label for="ukuran_jaket" class="block font-bold text-blue-900 mb-1">
                            Atribut Dinamis: Ukuran Jaket Almamater (Diuji via Property Overloading __set)
                        </label>
                        <p class="text-[11px] text-blue-700 mb-2">
                            Nilai ini tidak dideklarasikan sebagai properti kelas publik, melainkan disimpan secara dinamis ke array internal objek Mahasiswa.
                        </p>
                        <input type="text" id="ukuran_jaket" name="ukuran_jaket"
                               value="<?php echo sanitasi($objekEdit?->ukuranJaket ?? 'L'); ?>"
                               placeholder="Contoh: S, M, L, XL, XXL"
                               class="w-full bg-white border border-blue-300 rounded-lg p-2 focus:ring-2 focus:ring-blue-500 focus:outline-none font-semibold text-blue-900">
                    </div>

                </div>

                <div class="pt-2 flex justify-end gap-3">
                    <?php if ($sedangEdit): ?>
                        <a href="index.php" class="bg-slate-200 hover:bg-slate-300 text-slate-800 font-bold text-xs py-2.5 px-5 rounded-xl transition">
                            Batal
                        </a>
                    <?php endif; ?>
                    <button type="submit" class="bg-blue-800 hover:bg-blue-900 text-white font-bold text-xs py-2.5 px-6 rounded-xl transition shadow-sm">
                        <?php echo $sedangEdit ? "Simpan Perubahan Data" : "Instansiasi & Simpan Mahasiswa"; ?>
                    </button>
                </div>
            </form>
        </section>

        <!-- Tabel Koleksi Data Mahasiswa -->
        <section class="bg-white p-6 md:p-8 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-3">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Koleksi Objek Mahasiswa Aktif</h2>
                    <p class="text-xs text-slate-500">Objek Mahasiswa tersimpan pada repositori DataMahasiswa (Session Storage).</p>
                </div>
                <span class="bg-blue-100 text-blue-900 font-bold text-xs px-3 py-1 rounded-full self-start sm:self-auto">
                    Total: <?php echo $repo->total(); ?> Record
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-slate-100 text-slate-700">
                            <th class="p-3 rounded-l-lg">NIM</th>
                            <th class="p-3">Nama Lengkap</th>
                            <th class="p-3">Prodi & Fakultas</th>
                            <th class="p-3 text-center">Semester</th>
                            <th class="p-3">Asal Sekolah</th>
                            <th class="p-3">Agama</th>
                            <th class="p-3">Atribut Dinamis (__get)</th>
                            <th class="p-3 rounded-r-lg text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php if ($repo->total() === 0): ?>
                            <tr>
                                <td colspan="8" class="p-6 text-center text-slate-400">
                                    Belum ada objek mahasiswa dalam repositori session.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($repo->semua() as $mhs): ?>
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="p-3 font-mono font-bold text-blue-900">
                                        <?php echo sanitasi($mhs->nim); ?>
                                    </td>
                                    <td class="p-3 font-semibold text-slate-900">
                                        <?php echo sanitasi($mhs->nama); ?>
                                    </td>
                                    <td class="p-3 text-slate-600">
                                        <?php echo sanitasi($mhs->prodi); ?>
                                        <div class="text-[10px] text-slate-400"><?php echo sanitasi($mhs->fakultas); ?></div>
                                    </td>
                                    <td class="p-3 text-center">
                                        <span class="bg-blue-50 text-blue-800 font-bold px-2 py-0.5 rounded text-[11px] border border-blue-200">
                                            Smt <?php echo (int)$mhs->semester; ?>
                                        </span>
                                    </td>
                                    <td class="p-3 text-slate-600">
                                        <?php echo sanitasi($mhs->asalSekolah); ?>
                                    </td>
                                    <td class="p-3 text-slate-600">
                                        <?php echo sanitasi($mhs->agama); ?>
                                    </td>
                                    <td class="p-3 text-slate-700">
                                        <?php
                                        // Membaca atribut dinamis via __get
                                        $jaket = $mhs->ukuranJaket ?? '-';
                                        $riset = $mhs->minatRiset ?? null;
                                        ?>
                                        <span class="bg-slate-100 px-2 py-0.5 rounded text-[11px] font-mono border border-slate-200">
                                            Jaket: <?php echo sanitasi((string)$jaket); ?>
                                        </span>
                                        <?php if ($riset): ?>
                                            <div class="text-[10px] text-blue-700 mt-0.5 font-medium">
                                                Riset: <?php echo sanitasi((string)$riset); ?>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="p-3 text-center">
                                        <div class="flex items-center justify-center gap-1.5">
                                            <a href="index.php?edit=<?php echo urlencode($mhs->nim); ?>" 
                                               class="bg-blue-100 hover:bg-blue-200 text-blue-900 font-semibold text-[11px] px-2.5 py-1 rounded transition">
                                                Ubah
                                            </a>
                                            <form method="POST" action="index.php" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data mahasiswa <?php echo sanitasi($mhs->nama); ?>?');" class="inline">
                                                <input type="hidden" name="csrf_token" value="<?php echo sanitasi($_SESSION['pbo4_csrf']); ?>">
                                                <input type="hidden" name="aksi" value="hapus">
                                                <input type="hidden" name="nim" value="<?php echo sanitasi($mhs->nim); ?>">
                                                <button type="submit" class="bg-rose-100 hover:bg-rose-200 text-rose-800 font-semibold text-[11px] px-2.5 py-1 rounded transition">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="pt-2 text-[11px] text-slate-400 border-t border-slate-100 flex justify-between items-center">
                <span>Catatan: Penyimpanan data menggunakan PHP Session sebagai media simulasi siklus hidup objek praktikum.</span>
                <span class="font-mono">PBO-04 / CRUD Mahasiswa</span>
            </div>
        </section>

    </div>
</body>
</html>
