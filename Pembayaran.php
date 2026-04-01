<?php
// Penggunaan Abstrak Class
abstract class Pembayaran {
    protected $jumlah;

    public function __construct($jumlah) {
        $this->jumlah = $jumlah;
    }

    // method wajib yang harus ada di child class
    abstract public function prosesPembayaran();

    // method umum (opsional/reusable)
    public function validasi() {
        return $this->jumlah > 0;
    }
}
?>