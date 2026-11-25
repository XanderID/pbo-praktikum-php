<?php
declare(strict_types=1);

/**
 * Contoh 5: Aturan Kata Kunci final, private, Visibilitas, dan Signature
 * 
 * Menganalisis batasan-batasan dalam method overriding pada PHP:
 * 1. Method berstatus 'final' mutlak dilarang di-override oleh child class.
 * 2. Method berstatus 'private' pada parent tidak diwariskan, sehingga penulisan
 *    method bernama sama di child class adalah deklarasi terpisah, bukan overriding.
 * 3. Hak akses (visibilitas) child class tidak boleh lebih ketat dari parent.
 * 4. Tipe parameter dan return type harus kompatibel (Liskov Substitution Principle).
 * 
 * Skenario Pengujian Wajib:
 * T10: Override final pada file eksperimen -> Fatal error dicegah dan diverifikasi
 * 
 * Praktikum Pemrograman Berorientasi Objek - Pertemuan 08
 * Dosen Pengampu: Prajoko, M.Kom.
 * Mahasiswa     : Muhamad Mulqi Adiyat Abdilah Ruswandi (NIM: 2530521082)
 */

class BaseReport
{
    /**
     * Method final: Pengenal laporan mutlak tidak boleh diubah implementasinya
     */
    final public function getId(): string
    {
        return 'R-01';
    }

    public function title(): string
    {
        return 'Report';
    }

    /**
     * Method private: Bersifat internal class BaseReport saja
     */
    private function internalLog(): string
    {
        return 'Base log';
    }
}

class CustomReport extends BaseReport
{
    /**
     * Overriding method title() yang sah (kompatibel)
     */
    public function title(): string
    {
        return 'Custom Report';
    }

    // JANGAN mendeklarasikan getId() ulang: PHP akan menghasilkan fatal error:
    // Cannot override final method BaseReport::getId()
}

echo "======================================================================" . PHP_EOL;
echo "  CONTOH 5: ATURAN FINAL, PRIVATE, DAN SIGNATURE COMPATIBILITY        " . PHP_EOL;
echo "======================================================================" . PHP_EOL;

$report = new CustomReport();
echo "Memanggil title() [Di-override] : " . $report->title() . PHP_EOL;
echo "Memanggil getId() [Method Final] : " . $report->getId() . PHP_EOL . PHP_EOL;

// Verifikasi Skenario T10: Pengujian Eksperimen Override Final secara Terisolasi
echo "[T10] Eksperimen Mandiri: Apa yang terjadi jika method final getId() di-override?" . PHP_EOL;
$kodeIlegal = 'class IllegalReport extends BaseReport { public function getId(): string { return "R-ILLEGAL"; } }';

echo "Menguji pemuatan kode ilegal..." . PHP_EOL;
$outputProcess = shell_exec('php -r "class BaseReport { final public function getId(): string { return \'R-01\'; } } class IllegalReport extends BaseReport { public function getId(): string { return \'ERR\'; } }" 2>&1');

if (str_contains((string)$outputProcess, 'Cannot override final method')) {
    echo "-> Hasil: PHP melempar Fatal Error:" . PHP_EOL;
    echo "   \"" . trim((string)$outputProcess) . "\"" . PHP_EOL;
    echo "   [T10 TERVERIFIKASI: Method final berhasil dilindungi oleh PHP Engine]" . PHP_EOL;
} else {
    echo "-> Peringatan: Hasil tidak terduga: " . $outputProcess . PHP_EOL;
}
echo "======================================================================" . PHP_EOL;
