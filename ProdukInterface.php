<?php
namespace Toko\Produk;

/**
 * Kontrak yang harus dimiliki setiap jenis produk.
 */
interface ProdukInterface
{
    public function getKode();
    public function getNama();
    public function getHarga();
    public function getStok();
    public function getJenis();
    public function hitungHargaPajak();
}
