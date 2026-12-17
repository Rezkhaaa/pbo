<?php
namespace Toko\ProdukElektronik;

require_once __DIR__ . '/../Produk/produk.php';

use Toko\Produk\Produk;

class ProdukElektronik extends Produk
{
    private $garansi;

    public function __construct($kode, $nama, $harga, $stok, $garansi = 0)
    {
        parent::__construct($kode, $nama, $harga, $stok);
        $this->garansi = max(0, (int)$garansi);
    }

    // Override method dari class induk (polymorphism).
    public function getJenis() { return 'Elektronik'; }

    // Produk elektronik menggunakan implementasi perhitungan pajak
    // yang sama, tetapi dipanggil melalui objek dengan tipe berbeda.
    public function hitungHargaPajak()
    {
        return parent::hitungHargaPajak();
    }
    public function getGaransi() { return $this->garansi; }

    public function setGaransi($garansi)
    {
        if ($garansi >= 0) $this->garansi = (int)$garansi;
    }
}
