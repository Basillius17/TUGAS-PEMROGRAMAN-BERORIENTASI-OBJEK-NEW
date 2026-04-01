<?php
require_once 'Pembayaran.php';
require_once 'cetak.php';

// Penggunaan Class QRIS yang mewarisi Pembayaran dan mengimplementasikan Cetak
class QRIS extends Pembayaran implements Cetak {

    public function prosesPembayaran() {
        if ($this->validasi()) {
            return "Pembayaran melalui QRIS sebesar Rp {$this->jumlah} berhasil dilakukan.";
        }
        return "Pembayaran QRIS gagal: Nominal harus lebih dari 0.";
    }

    public function cetakStruk() {
        return "Struk Pembayaran QRIS: Rp {$this->jumlah} | Status: LUNAS";
    }
}
?>