<?php
declare(strict_types=1);

require_once __DIR__ . '/Student.php';

/**
 * Class RegularStudent (Mahasiswa Jalur Reguler)
 * 
 * Subclass konkret dari Student yang mengimplementasikan perhitungan biaya kuliah reguler
 * tanpa potongan beasiswa (biaya yang dibayar sama dengan base fee penuh).
 */
class RegularStudent extends Student
{
    public function __construct(string $id, string $name, float $baseFee)
    {
        parent::__construct($id, $name, $baseFee);
    }

    /**
     * Implementasi Overriding calculateFee()
     * Mengembalikan nominal baseFee penuh.
     */
    public function calculateFee(): float
    {
        return $this->baseFee;
    }

    /**
     * Implementasi Overriding summary()
     * Memanfaatkan parent::summary() dan menambahkan identifikasi status.
     */
    public function summary(): string
    {
        return parent::summary();
    }

    public function getCategory(): string
    {
        return 'Reguler';
    }

    public function toArray(): array
    {
        $data = parent::toArray();
        $data['details'] = 'UKT Penuh tanpa potongan';
        return $data;
    }
}
