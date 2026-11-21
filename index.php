
<?php

// Memanggil file class Produk
require_once __DIR__ . '/Produk/produk.php';

// Menggunakan namespace dan class Produk
use Toko\Produk\Produk;

// Membuat objek menggunakan constructor
$produk1 = new Produk("P001", "Laptop", 10000000, 5);

// Menampilkan informasi produk
echo "<h2>Informasi Produk</h2>";
$produk1->tampilkanProduk();

echo "<hr>";

// Contoh penggunaan Getter
echo "<h2>Contoh Getter</h2>";

echo "Kode Produk: " . $produk1->getKode() . "<br>";
echo "Nama Produk: " . $produk1->getNama() . "<br>";
echo "Harga: Rp" .
    number_format($produk1->getHarga(), 0, ',', '.') . "<br>";
echo "Stok: " . $produk1->getStok() . "<br>";

echo "<hr>";

// Contoh penggunaan Setter
echo "<h2>Contoh Setter</h2>";

$produk1->setKode("P002");
$produk1->setNama("Komputer");
$produk1->setHarga(12000000);
$produk1->setStok(10);

echo "Kode Baru: " . $produk1->getKode() . "<br>";
echo "Nama Baru: " . $produk1->getNama() . "<br>";
echo "Harga Baru: Rp" .
    number_format($produk1->getHarga(), 0, ',', '.') . "<br>";
echo "Stok Baru: " . $produk1->getStok() . "<br>";

echo "<hr>";

// Contoh Static Method
echo "<h2>Contoh Static Method</h2>";

echo "Pajak: Rp" .
    number_format(
        Produk::hitungPajak(10000000),
        0, ',', '.'
    );

// Menghapus objek
unset($produk1);

?>
