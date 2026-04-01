<?php
require_once 'Pembayaran.php';
require_once 'cetak.php';

class VirtualAccount extends Pembayaran implements Cetak {
    public function prosesPembayaran() {
        if ($this->validasi()) {
            return "Menunggu pembayaran Virtual Account sebesar Rp " . number_format($this->jumlah);
        }
        return "Nominal VA tidak valid";
    }

    public function cetakStruk() {
        return "Struk Virtual Account: Rp " . number_format($this->jumlah) . " | Status: Pending";
    }
}