<?php
require_once 'Pembayaran.php';
require_once 'cetak.php';

class COD extends Pembayaran implements Cetak {
    public function prosesPembayaran() {
        return "Pesanan akan dikirim. Siapkan tunai sebesar Rp " . number_format($this->jumlah);
    }

    public function cetakStruk() {
        return "Struk COD: Rp " . number_format($this->jumlah) . " | Bayar di tempat";
    }
}