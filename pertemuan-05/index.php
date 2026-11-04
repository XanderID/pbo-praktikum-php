<?php
declare(strict_types=1);

// Berkas Utama Dashboard CRUD Mahasiswa berbasis Enkapsulasi
// Modul Praktikum PBO Pertemuan 5: Enkapsulasi (Encapsulation)
// Muhamad Mulqi Adiyat Abdilah Ruswandi (2530521082) - Teknik Informatika 3C UMMI

// Kelas model dan repositori wajib dimuat sebelum session_start untuk serialisasi objek
require_once __DIR__ . '/Mahasiswa.php';
require_once __DIR__ . '/DataMahasiswa.php';
require_once __DIR__ . '/../libs/bootstrap.php';

session_start();

function aman(mixed $nilai): string
{
    return htmlspecialchars((string)$nilai, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Inisialisasi repositori dengan data tersimpan di sesi
$repo = new DataMahasiswa($_SESSION['pbo5_mahasiswa'] ?? []);

// Ambil pesan notifikasi flash
$pesanSukses = $_SESSION['pbo5_flash_sukses'] ?? '';
$pesanGalat  = $_SESSION['pbo5_flash_galat'] ?? '';
unset($_SESSION['pbo5_flash_sukses'], $_SESSION['pbo5_flash_galat']);

$daftarAgama = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'];
$daftarProdi = [
    'Teknik Informatika' => 'Teknik Informatika (Fakultas Sains dan Teknologi)',
    'Sistem Informasi'   => 'Sistem Informasi (Fakultas Sains dan Teknologi)',
    'Teknik Sipil'       => 'Teknik Sipil (Fakultas Sains dan Teknologi)',
    'Pendidikan TI'      => 'Pendidikan Teknologi Informasi (FKIP)'
];

// Inisialisasi CSRF Token
if (empty($_SESSION['pbo5_csrf'])) {
    $_SESSION['pbo5_csrf'] = bin2hex(random_bytes(32));
}

// Penanganan Request Formulir POST (Tambah, Ubah, Hapus, Reset)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $tokenPost = (string)($_POST['csrf_token'] ?? '');
        if (!hash_equals($_SESSION['pbo5_csrf'], $tokenPost)) {
            throw new InvalidArgumentException("Token verifikasi keamanan formulir tidak valid.");
        }

        $aksi = (string)($_POST['aksi'] ?? '');

        if ($aksi === 'hapus') {
            $nimHapus = trim((string)($_POST['nim'] ?? ''));
            if (!$repo->hapus($nimHapus)) {
                throw new InvalidArgumentException("Data mahasiswa dengan NIM {$nimHapus} tidak ditemukan.");
            }
            $_SESSION['pbo5_mahasiswa'] = $repo->semua();
            $_SESSION['pbo5_flash_sukses'] = "Data mahasiswa dengan NIM {$nimHapus} berhasil dihapus dari sistem.";
            header('Location: index.php');
            exit;
        } elseif ($aksi === 'reset') {
            $repo->reset();
            $_SESSION['pbo5_mahasiswa'] = $repo->semua();
            $_SESSION['pbo5_flash_sukses'] = "Repositori data mahasiswa berhasil di-reset ke data bawaan simulasi.";
            header('Location: index.php');
            exit;
        } elseif (in_array($aksi, ['tambah', 'ubah'], true)) {
            $nimLama     = trim((string)($_POST['nim_lama'] ?? ''));
            $nimInput    = trim((string)($_POST['nim'] ?? ''));
            $nama        = trim((string)($_POST['nama'] ?? ''));
            $fakultas    = trim((string)($_POST['fakultas'] ?? 'Sains dan Teknologi'));
            $prodi       = trim((string)($_POST['prodi'] ?? 'Teknik Informatika'));
            $asalSekolah = trim((string)($_POST['asal_sekolah'] ?? 'Belum diisi'));
            $hobi        = trim((string)($_POST['hobi'] ?? '-'));
            $agama       = trim((string)($_POST['agama'] ?? 'Islam'));

            // Validasi semester dengan filter_var integer
            $semesterRaw = filter_var($_POST['semester'] ?? null, FILTER_VALIDATE_INT);
            if ($semesterRaw === false || $semesterRaw < 1 || $semesterRaw > 14) {
                throw new InvalidArgumentException("Semester harus berupa bilangan bulat valid antara 1 sampai 14.");
            }

            if ($aksi === 'tambah') {
                $mhsBaru = new Mahasiswa(
                    nim: $nimInput,
                    nama: $nama,
                    fakultas: $fakultas !== '' ? $fakultas : 'Sains dan Teknologi',
                    prodi: $prodi,
                    asalSekolah: $asalSekolah !== '' ? $asalSekolah : 'Belum diisi',
                    semester: (int)$semesterRaw,
                    hobi: $hobi !== '' ? $hobi : '-',
                    agama: $agama
                );

                if (!$repo->tambah($mhsBaru)) {
                    throw new InvalidArgumentException("NIM {$nimInput} sudah terdaftar dalam sistem. Gunakan NIM yang unik.");
                }
                $_SESSION['pbo5_flash_sukses'] = "Mahasiswa " . $mhsBaru->getNama() . " (" . $mhsBaru->getNim() . ") berhasil ditambahkan dengan enkapsulasi.";
            } else {
                // Mode Ubah: Memperbarui objek pada NIM yang sama (NIM read-only)
                $mhsExisting = $repo->cari($nimLama);
                if ($mhsExisting === null) {
                    throw new InvalidArgumentException("Data mahasiswa lama tidak ditemukan.");
                }

                // Buat objek baru dengan NIM yang tetap sama
                $mhsUpdated = new Mahasiswa(
                    nim: $nimLama,
                    nama: $nama,
                    fakultas: $fakultas,
                    prodi: $prodi,
                    asalSekolah: $asalSekolah,
                    semester: (int)$semesterRaw,
                    hobi: $hobi,
                    agama: $agama
                );

                if (!$repo->ubah($nimLama, $mhsUpdated)) {
                    throw new InvalidArgumentException("Gagal memperbarui data mahasiswa.");
                }
                $_SESSION['pbo5_flash_sukses'] = "Pembaruan data mahasiswa " . $mhsUpdated->getNama() . " berhasil disimpan.";
            }

            $_SESSION['pbo5_mahasiswa'] = $repo->semua();
            header('Location: index.php');
            exit;
        }
    } catch (InvalidArgumentException $e) {
        $pesanGalat = $e->getMessage();
    } catch (\Throwable $e) {
        $pesanGalat = "Terjadi kesalahan sistem: " . $e->getMessage();
    }
}

// Mode Edit (Jika terdapat parameter nim pada query GET)
$nimEdit = trim((string)($_GET['edit'] ?? ''));
$dataEdit = ($nimEdit !== '') ? $repo->cari($nimEdit) : null;
$modeEdit = ($dataEdit !== null);

$koleksiMahasiswa = $repo->semua();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Mahasiswa Enkapsulasi - Modul Pertemuan 05</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 text-slate-800 p-4 md:p-8 font-sans min-h-screen">
    <div class="max-w-6xl mx-auto space-y-6">

        <?php renderNavPertemuan("05", "CRUD Mahasiswa - Enkapsulasi"); ?>

        <!-- Hero Card -->
        <header class="bg-blue-900 text-white p-6 md:p-8 rounded-2xl shadow-md space-y-3">
            <div class="flex flex-wrap justify-between items-center gap-2">
                <span class="bg-white/20 border border-white/30 text-white px-3 py-1 rounded-full text-xs font-semibold tracking-wide">
                    Tugas 3 &bull; Refactoring CRUD Enkapsulasi
                </span>
                <span class="text-xs text-blue-200">
                    Total Mahasiswa: <?php echo count($koleksiMahasiswa); ?> Orang
                </span>
            </div>
            <h1 class="text-2xl md:text-3xl font-extrabold tracking-tight">
                Sistem Manajemen Mahasiswa Terenkapsulasi
            </h1>
            <p class="text-blue-200 text-sm md:text-base leading-relaxed">
                Seluruh properti entitas dilindungi secara ketat melalui modifier <code>private</code>. Akses tampilan menggunakan <code>getter</code>, operasi pembaruan melalui <code>setter</code> dengan validasi defensif, dan NIM dikunci permanen (*immutable identifier*) saat mode edit.
            </p>
        </header>

        <!-- Menu Navigasi Modul 05 -->
        <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-sm flex flex-wrap gap-2 text-xs font-semibold">
            <span class="text-slate-400 py-1.5 px-2">Eksperimen Modul:</span>
            <a href="contoh1.php" class="bg-blue-50 text-blue-900 hover:bg-blue-100 py-1.5 px-3 rounded-lg border border-blue-200 transition">Contoh 1 (Public Bypass)</a>
            <a href="contoh2.php" class="bg-blue-50 text-blue-900 hover:bg-blue-100 py-1.5 px-3 rounded-lg border border-blue-200 transition">Contoh 2 (Getter & Setter)</a>
            <a href="contoh3.php" class="bg-blue-50 text-blue-900 hover:bg-blue-100 py-1.5 px-3 rounded-lg border border-blue-200 transition">Contoh 3 (Read-Only NIM)</a>
            <a href="contoh4.php" class="bg-blue-50 text-blue-900 hover:bg-blue-100 py-1.5 px-3 rounded-lg border border-blue-200 transition">Contoh 4 (Validasi Bisnis)</a>
            <a href="contoh5.php" class="bg-blue-50 text-blue-900 hover:bg-blue-100 py-1.5 px-3 rounded-lg border border-blue-200 transition">Contoh 5 (Rekening)</a>
            <a href="tugas1_produk.php" class="bg-slate-100 text-slate-800 hover:bg-slate-200 py-1.5 px-3 rounded-lg border border-slate-200 transition">Tugas 1 (Access Modifier)</a>
            <a href="tugas2_buku.php" class="bg-slate-100 text-slate-800 hover:bg-slate-200 py-1.5 px-3 rounded-lg border border-slate-200 transition">Tugas 2 (Stok Buku)</a>
            <a href="demo_konsep.php" class="bg-slate-100 text-slate-800 hover:bg-slate-200 py-1.5 px-3 rounded-lg border border-slate-200 transition">Demo Konsep CLI</a>
        </div>

        <!-- Alert Notifikasi Flash -->
        <?php if (!empty($pesanSukses)): ?>
            <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-900 rounded-xl text-sm font-semibold flex items-center justify-between">
                <span><?php echo aman($pesanSukses); ?></span>
                <span class="text-xs bg-emerald-200 text-emerald-900 px-2 py-0.5 rounded">Sukses</span>
            </div>
        <?php endif; ?>

        <?php if (!empty($pesanGalat)): ?>
            <div class="p-4 bg-rose-50 border border-rose-200 text-rose-900 rounded-xl text-sm font-semibold flex items-center justify-between">
                <span><?php echo aman($pesanGalat); ?></span>
                <span class="text-xs bg-rose-200 text-rose-900 px-2 py-0.5 rounded">Galat Validasi</span>
            </div>
        <?php endif; ?>

        <!-- Formulir Input & Edit Data Mahasiswa -->
        <section class="bg-white p-6 md:p-8 rounded-2xl border border-slate-200 shadow-sm space-y-6">
            <div class="flex justify-between items-center border-b border-slate-100 pb-4">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">
                        <?php echo $modeEdit ? 'Formulir Pembaruan Data Mahasiswa' : 'Formulir Tambah Data Mahasiswa'; ?>
                    </h2>
                    <p class="text-xs text-slate-500">
                        <?php echo $modeEdit ? 'Identitas NIM dikunci sebagai perlindungan konsistensi repositori' : 'Seluruh input divalidasi oleh gerbang enkapsulasi setter'; ?>
                    </p>
                </div>
                <?php if ($modeEdit): ?>
                    <a href="index.php" class="text-xs bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold py-1.5 px-3 rounded-lg transition border border-slate-200">
                        Batalkan Edit
                    </a>
                <?php endif; ?>
            </div>

            <form action="index.php" method="POST" class="space-y-4">
                <input type="hidden" name="csrf_token" value="<?php echo aman($_SESSION['pbo5_csrf']); ?>">
                <input type="hidden" name="aksi" value="<?php echo $modeEdit ? 'ubah' : 'tambah'; ?>">
                <?php if ($modeEdit): ?>
                    <input type="hidden" name="nim_lama" value="<?php echo aman($dataEdit->getNim()); ?>">
                <?php endif; ?>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- NIM -->
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-700 block">
                            NIM (Nomor Induk Mahasiswa) *
                            <?php if ($modeEdit): ?>
                                <span class="text-blue-700 font-normal">(Read-Only)</span>
                            <?php endif; ?>
                        </label>
                        <input type="text" name="nim" 
                               value="<?php echo aman($modeEdit ? $dataEdit->getNim() : ($_POST['nim'] ?? '')); ?>"
                               <?php echo $modeEdit ? 'readonly class="w-full bg-slate-100 text-slate-500 border border-slate-200 rounded-xl px-3.5 py-2 text-sm font-mono cursor-not-allowed"' : 'required class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2 text-sm font-mono focus:border-blue-800 focus:outline-none" placeholder="Contoh: 2530521082"'; ?>>
                    </div>

                    <!-- Nama Lengkap -->
                    <div class="space-y-1 md:col-span-2">
                        <label class="text-xs font-bold text-slate-700 block">Nama Mahasiswa (Min. 3 Karakter) *</label>
                        <input type="text" name="nama" required
                               value="<?php echo aman($modeEdit ? $dataEdit->getNama() : ($_POST['nama'] ?? '')); ?>"
                               class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2 text-sm focus:border-blue-800 focus:outline-none"
                               placeholder="Nama lengkap mahasiswa">
                    </div>

                    <!-- Program Studi -->
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-700 block">Program Studi *</label>
                        <select name="prodi" required class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2 text-sm focus:border-blue-800 focus:outline-none">
                            <?php 
                            $prodiAktif = $modeEdit ? $dataEdit->getProdi() : ($_POST['prodi'] ?? 'Teknik Informatika');
                            foreach ($daftarProdi as $kd => $lbl): ?>
                                <option value="<?php echo aman($kd); ?>" <?php echo $prodiAktif === $kd ? 'selected' : ''; ?>>
                                    <?php echo aman($lbl); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Semester -->
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-700 block">Semester (1 - 14) *</label>
                        <input type="number" name="semester" min="1" max="14" required
                               value="<?php echo aman($modeEdit ? (string)$dataEdit->getSemester() : ($_POST['semester'] ?? '1')); ?>"
                               class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2 text-sm focus:border-blue-800 focus:outline-none">
                    </div>

                    <!-- Agama -->
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-700 block">Agama (Whitelist) *</label>
                        <select name="agama" required class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2 text-sm focus:border-blue-800 focus:outline-none">
                            <?php 
                            $agamaAktif = $modeEdit ? $dataEdit->getAgama() : ($_POST['agama'] ?? 'Islam');
                            foreach ($daftarAgama as $agm): ?>
                                <option value="<?php echo aman($agm); ?>" <?php echo $agamaAktif === $agm ? 'selected' : ''; ?>>
                                    <?php echo aman($agm); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Asal Sekolah -->
                    <div class="space-y-1">
                        <label class="text-xs font-bold text-slate-700 block">Asal Sekolah</label>
                        <input type="text" name="asal_sekolah"
                               value="<?php echo aman($modeEdit ? $dataEdit->getAsalSekolah() : ($_POST['asal_sekolah'] ?? '')); ?>"
                               class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2 text-sm focus:border-blue-800 focus:outline-none"
                               placeholder="Contoh: SMK Negeri 1 Sukabumi">
                    </div>

                    <!-- Hobi / Minat -->
                    <div class="space-y-1 md:col-span-2">
                        <label class="text-xs font-bold text-slate-700 block">Hobi / Bidang Minat</label>
                        <input type="text" name="hobi"
                               value="<?php echo aman($modeEdit ? $dataEdit->getHobi() : ($_POST['hobi'] ?? '')); ?>"
                               class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2 text-sm focus:border-blue-800 focus:outline-none"
                               placeholder="Contoh: Pemrograman Web & Sistem Cerdas">
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                    <p class="text-[11px] text-slate-500">
                        * Bidang wajib diisi dan diperiksa oleh aturan validasi setter kelas Mahasiswa.
                    </p>
                    <button type="submit" class="bg-blue-800 hover:bg-blue-900 text-white font-bold text-xs md:text-sm py-2.5 px-6 rounded-xl transition shadow-sm">
                        <?php echo $modeEdit ? 'Simpan Perubahan Data' : 'Tambah Data Mahasiswa'; ?>
                    </button>
                </div>
            </form>
        </section>

        <!-- Tabel Koleksi Data Mahasiswa -->
        <section class="bg-white p-6 md:p-8 rounded-2xl border border-slate-200 shadow-sm space-y-4">
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2">
                <div>
                    <h2 class="text-lg font-bold text-slate-900 border-l-4 border-blue-800 pl-3">Daftar Mahasiswa Aktif</h2>
                    <p class="text-xs text-slate-500">Data bersumber dari sesi PHP dan dipanggil melalui method Getter</p>
                </div>
                <form action="index.php" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin me-reset seluruh data ke status simulasi awal?');">
                    <input type="hidden" name="csrf_token" value="<?php echo aman($_SESSION['pbo5_csrf']); ?>">
                    <input type="hidden" name="aksi" value="reset">
                    <button type="submit" class="text-xs bg-slate-100 hover:bg-slate-200 text-slate-600 font-semibold py-1.5 px-3 rounded-lg border border-slate-200 transition">
                        Reset Data Simulasi
                    </button>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left border border-slate-200 rounded-xl overflow-hidden">
                    <thead class="bg-slate-100 text-slate-700 font-bold uppercase tracking-wider">
                        <tr>
                            <th class="p-3 border-b border-slate-200">No.</th>
                            <th class="p-3 border-b border-slate-200">NIM</th>
                            <th class="p-3 border-b border-slate-200">Nama Mahasiswa</th>
                            <th class="p-3 border-b border-slate-200">Program Studi</th>
                            <th class="p-3 border-b border-slate-200 text-center">Semester</th>
                            <th class="p-3 border-b border-slate-200">Asal Sekolah</th>
                            <th class="p-3 border-b border-slate-200">Agama</th>
                            <th class="p-3 border-b border-slate-200 text-center">Aksi Operasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php if (empty($koleksiMahasiswa)): ?>
                            <tr>
                                <td colspan="8" class="p-6 text-center text-slate-400 font-medium">
                                    Belum ada data mahasiswa tersimpan di repositori sesi.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php 
                            $nomorUrut = 1;
                            foreach ($koleksiMahasiswa as $mhs): ?>
                                <tr class="hover:bg-slate-50 transition">
                                    <td class="p-3 text-slate-500 font-mono"><?php echo $nomorUrut++; ?></td>
                                    <td class="p-3 font-mono font-bold text-blue-900"><?php echo aman($mhs->getNim()); ?></td>
                                    <td class="p-3 font-bold text-slate-800">
                                        <?php echo aman($mhs->getNama()); ?>
                                        <span class="block text-[11px] font-normal text-slate-500">Minat: <?php echo aman($mhs->getHobi()); ?></span>
                                    </td>
                                    <td class="p-3 text-slate-700"><?php echo aman($mhs->getProdi()); ?></td>
                                    <td class="p-3 text-center">
                                        <span class="inline-block bg-blue-100 text-blue-900 font-bold px-2 py-0.5 rounded text-[11px]">
                                            Smt <?php echo aman((string)$mhs->getSemester()); ?>
                                        </span>
                                    </td>
                                    <td class="p-3 text-slate-600"><?php echo aman($mhs->getAsalSekolah()); ?></td>
                                    <td class="p-3 text-slate-600"><?php echo aman($mhs->getAgama()); ?></td>
                                    <td class="p-3 text-center">
                                        <div class="inline-flex items-center gap-1.5">
                                            <a href="index.php?edit=<?php echo urlencode($mhs->getNim()); ?>" 
                                               class="bg-blue-50 hover:bg-blue-100 text-blue-900 font-bold px-2.5 py-1 rounded-lg border border-blue-200 transition">
                                                Edit
                                            </a>
                                            <form action="index.php" method="POST" class="inline" onsubmit="return confirm('Hapus data mahasiswa <?php echo aman($mhs->getNama()); ?>?');">
                                                <input type="hidden" name="csrf_token" value="<?php echo aman($_SESSION['pbo5_csrf']); ?>">
                                                <input type="hidden" name="aksi" value="hapus">
                                                <input type="hidden" name="nim" value="<?php echo aman($mhs->getNim()); ?>">
                                                <button type="submit" class="bg-rose-50 hover:bg-rose-100 text-rose-800 font-bold px-2.5 py-1 rounded-lg border border-rose-200 transition">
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
        </section>

        <!-- Footer -->
        <?php renderFooterLaboratorium(); ?>
    </div>
</body>
</html>
