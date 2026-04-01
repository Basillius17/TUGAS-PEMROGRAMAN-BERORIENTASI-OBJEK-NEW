<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Pembayaran OOP</title>
    <style>
        body { font-family: sans-serif; margin: 40px; background: #f4f4f4; }
        .container { background: white; padding: 20px; border-radius: 8px; max-width: 500px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .result { margin-top: 20px; padding: 15px; border-left: 5px solid #2ecc71; background: #eefdf5; }
        label, select, input { display: block; width: 100%; margin-bottom: 10px; }
        button { background: #3498db; color: white; border: none; padding: 10px; cursor: pointer; width: 100%; }
    </style>
</head>
<body>

<div class="container">
    <h2>Kasir Pembayaran</h2>
    <form method="POST">
        <label>Total Harga (Rp):</label>
        <input type="number" name="total_bayar" required placeholder="Contoh: 100000">

        <label>Metode Pembayaran:</label>
        <select name="metode">
            <option value="TransferBank">Transfer Bank</option>
            <option value="EWallet">E-Wallet</option>
            <option value="QRIS">QRIS</option>
            <option value="VirtualAccount">Virtual Account</option>
            <option value="COD">Cash on Delivery (COD)</option>
        </select>

        <button type="submit" name="bayar">Proses Sekarang</button>
    </form>

    <?php
    if (isset($_POST['bayar'])) {
        require_once 'TransferBank.php';
        require_once 'Ewallet.php';
        require_once 'Qris.php';
        require_once 'VirtualAccount.php';
        require_once 'Cod.php';

        $nominalAsli = $_POST['total_bayar'];
        $metode = $_POST['metode'];

        // Logika Diskon 10% & Pajak 11%
        $diskon = 0.10 * $nominalAsli;
        $setelahDiskon = $nominalAsli - $diskon;
        $pajak = 0.11 * $setelahDiskon;
        $totalAkhir = $setelahDiskon + $pajak;

        // Inisialisasi Objek berdasarkan pilihan form (Polimorfisme)
        $pembayaran = null;
        switch ($metode) {
            case 'TransferBank': $pembayaran = new TransferBank($totalAkhir); break;
            case 'EWallet':      $pembayaran = new EWallet($totalAkhir); break;
            case 'QRIS':         $pembayaran = new QRIS($totalAkhir); break;
            case 'VirtualAccount': $pembayaran = new VirtualAccount($totalAkhir); break;
            case 'COD':          $pembayaran = new COD($totalAkhir); break;
        }

        if ($pembayaran) {
            echo "<div class='result'>";
            echo "<strong>Rincian Biaya:</strong><br>";
            echo "Harga Awal: Rp " . number_format($nominalAsli) . "<br>";
            echo "Diskon (10%): -Rp " . number_format($diskon) . "<br>";
            echo "Pajak (11%): +Rp " . number_format($pajak) . "<br>";
            echo "<strong>Total Akhir: Rp " . number_format($totalAkhir) . "</strong>";
            echo "<hr>";
            echo "<strong>Status:</strong><br>";
            echo $pembayaran->prosesPembayaran() . "<br>";
            echo "<em>" . $pembayaran->cetakStruk() . "</em>";
            echo "</div>";
        }
    }
    ?>
</div>

</body>
</html>