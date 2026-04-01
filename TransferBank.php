<?php
require_once 'Pembayaran.php';
require_once 'cetak.php';

// Penggunaan Class Transfer Bank dengan Pewarisan (extends) dan Interface (implements)
class TransferBank extends Pembayaran implements Cetak {
    
    public function prosesPembayaran() {
        if ($this->validasi()) {
            return "Transfer Bank sebesar Rp {$this->jumlah} berhasil";
        }
        return "Jumlah tidak valid";
    }

    public function cetakStruk() {
        return "Struk Transfer Bank: Rp {$this->jumlah}";
    }
}
?>