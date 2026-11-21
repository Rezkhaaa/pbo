<?php
namespace Toko\Produk;

class Produk {
    // Property menggunakan private
    private $kode;
    private $nama;
    private $harga;
    private $stok;

    // Constant
    const PAJAK = 0.11;

    // Constructor
    public function __construct($kode, $nama, $harga, $stok) {
        $this->kode = $kode;
        $this->nama = $nama;
        $this->harga = $harga;
        $this->stok = $stok;
    }

    // Getter
    public function getKode() {
        return $this->kode;
    }

    public function getNama() {
        return $this->nama;
    }

    public function getHarga() {
        return $this->harga;
    }

    public function getStok() {
        return $this->stok;
    }

    // Setter
    public function setKode($kode) {
        $this->kode = $kode;
    }

    public function setNama($nama) {
        $this->nama = $nama;
    }

    public function setHarga($harga) {
        if ($harga >= 0) {
            $this->harga = $harga;
        }
    }

    public function setStok($stok) {
        if ($stok >= 0) {
            $this->stok = $stok;
        }
    }

    // Destructor
    public function __destruct() {
        echo "<br>Objek produk " . $this->nama . " telah dihapus.";
    }

    // Method menghitung harga setelah pajak
    public function hitungHargaPajak() {
        return $this->harga + ($this->harga * self::PAJAK);
    }

    // Static method menghitung pajak
    public static function hitungPajak($harga) {
        return $harga * self::PAJAK;
    }

    // Method menampilkan informasi produk
    public function tampilkanProduk() {
        echo "Kode Produk: " . $this->getKode() . "<br>";
        echo "Nama Produk: " . $this->getNama() . "<br>";

        echo "Harga: Rp" .
            number_format($this->getHarga(), 0, ',', '.') . "<br>";

        echo "Stok: " . $this->getStok() . "<br>";
        echo "Pajak: " . (self::PAJAK * 100) . "%<br>";

        echo "Nominal Pajak: Rp" .
            number_format(
                self::hitungPajak($this->getHarga()),
                0, ',', '.'
            ) . "<br>";

        echo "Total harga setelah pajak: Rp" .
            number_format(
                $this->hitungHargaPajak(),
                0, ',', '.'
            ) . "<br>";
    }
}
