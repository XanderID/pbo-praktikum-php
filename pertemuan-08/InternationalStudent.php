<?php
declare(strict_types=1);

require_once __DIR__ . '/Student.php';

/**
 * Class InternationalStudent (Tugas 3 Praktikum 08)
 * 
 * Subclass konkret dari Student yang merepresentasikan mahasiswa asing / internasional.
 * Menghitung biaya kuliah dengan penambahan biaya visa / izin tinggal (visaFee)
 * serta penyesuaian koefisien valuta / administrasi internasional (exchangeRate).
 */
class InternationalStudent extends Student
{
    public function __construct(
        string $id,
        string $name,
        float $baseFee,
        private string $countryOfOrigin,
        private float $visaFee = 1500000.0,
        private float $exchangeRate = 1.0
    ) {
        $this->countryOfOrigin = trim($countryOfOrigin);
        if ($this->countryOfOrigin === '') {
            throw new InvalidArgumentException('Negara asal (country of origin) tidak boleh kosong.');
        }
        if ($visaFee < 0) {
            throw new InvalidArgumentException('Biaya visa tidak boleh bernilai negatif.');
        }
        if ($exchangeRate <= 0) {
            throw new InvalidArgumentException('Faktor kurs/administrasi harus lebih besar dari 0.');
        }
        parent::__construct($id, $name, $baseFee);
    }

    public function getCountryOfOrigin(): string
    {
        return $this->countryOfOrigin;
    }

    public function getVisaFee(): float
    {
        return $this->visaFee;
    }

    public function getExchangeRate(): float
    {
        return $this->exchangeRate;
    }

    /**
     * Implementasi Overriding calculateFee()
     * Formula: (baseFee + visaFee) * exchangeRate
     */
    public function calculateFee(): float
    {
        return ($this->baseFee + $this->visaFee) * $this->exchangeRate;
    }

    /**
     * Implementasi Overriding summary()
     * Memanfaatkan parent::summary() lalu menyisipkan label [International - Negara].
     */
    public function summary(): string
    {
        return parent::summary() . ' [International - ' . $this->countryOfOrigin . ']';
    }

    public function getCategory(): string
    {
        return 'Internasional';
    }

    public function toArray(): array
    {
        $data = parent::toArray();
        $data['countryOfOrigin'] = $this->countryOfOrigin;
        $data['visaFee'] = $this->visaFee;
        $data['exchangeRate'] = $this->exchangeRate;
        $data['details'] = 'Negara: ' . $this->countryOfOrigin . ' (Biaya Visa: Rp' . number_format($this->visaFee, 0, ',', '.') . ')';
        return $data;
    }
}
