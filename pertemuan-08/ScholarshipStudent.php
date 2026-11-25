<?php
declare(strict_types=1);

require_once __DIR__ . '/Student.php';

/**
 * Class ScholarshipStudent (Mahasiswa Jalur Penerima Beasiswa)
 * 
 * Subclass konkret dari Student yang menerapkan diskon persentase terhadap base fee.
 * Melakukan validasi defensif rentang diskon (0 - 100%) pada constructor.
 */
class ScholarshipStudent extends Student
{
    public function __construct(
        string $id,
        string $name,
        float $baseFee,
        private float $discountPercent
    ) {
        if ($discountPercent < 0 || $discountPercent > 100) {
            throw new InvalidArgumentException('Invalid discount: diskon harus berada di antara rentang 0% sampai 100%.');
        }
        parent::__construct($id, $name, $baseFee);
    }

    public function getDiscountPercent(): float
    {
        return $this->discountPercent;
    }

    /**
     * Implementasi Overriding calculateFee()
     * Menghitung biaya setelah dipotong persentase beasiswa.
     */
    public function calculateFee(): float
    {
        return $this->baseFee * (1 - $this->discountPercent / 100);
    }

    /**
     * Implementasi Overriding summary()
     * Memanfaatkan parent::summary() lalu menyisipkan label [Scholarship].
     */
    public function summary(): string
    {
        return parent::summary() . ' [Scholarship]';
    }

    public function getCategory(): string
    {
        return 'Beasiswa';
    }

    public function toArray(): array
    {
        $data = parent::toArray();
        $data['discountPercent'] = $this->discountPercent;
        $data['details'] = 'Potongan beasiswa: ' . $this->discountPercent . '%';
        return $data;
    }
}
