<?php
namespace Toko\Produk;

require_once __DIR__ . '/ProdukInterface.php';

class Produk implements ProdukInterface
{
    private $kode;
    private $nama;
    private $harga;
    private $stok;

    // Constant
    const PAJAK = 0.11;

    public function __construct($kode, $nama, $harga, $stok)
    {
        $this->kode = $kode;
        $this->nama = $nama;
        $this->harga = max(0, (float)$harga);
        $this->stok = max(0, (int)$stok);
    }

    public function getKode() { return $this->kode; }
    public function getNama() { return $this->nama; }
    public function getHarga() { return $this->harga; }
    public function getStok() { return $this->stok; }

    public function setKode($kode) { $this->kode = trim($kode); }
    public function setNama($nama) { $this->nama = trim($nama); }
    public function setHarga($harga) { if ($harga >= 0) $this->harga = (float)$harga; }
    public function setStok($stok) { if ($stok >= 0) $this->stok = (int)$stok; }

    public function hitungHargaPajak()
    {
        return $this->harga * (1 + self::PAJAK);
    }

    public static function hitungPajak($harga)
    {
        return max(0, (float)$harga) * self::PAJAK;
    }

    public function getJenis() { return 'Umum'; }
    public function getGaransi() { return 0; }
}
