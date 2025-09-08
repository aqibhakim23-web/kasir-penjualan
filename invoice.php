<?php
// filepath: c:\laragon\www\abby\agustus\Kasir-Abby-main\invoice.php
include 'functions.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Ambil data penjualan
$q = mysqli_query($conn, "
    SELECT p.*, pl.NamaPelanggan
    FROM penjualan p
    JOIN pelanggan pl ON p.PelangganID = pl.PelangganID
    WHERE p.PenjualanID = $id
");
$penjualan = mysqli_fetch_assoc($q);

if (!$penjualan) {
    echo "Transaksi tidak ditemukan!";
    exit;
}

// Ambil detail produk
$q_detail = mysqli_query($conn, "
    SELECT pr.NamaProduk, pr.Harga, dp.JumlahProduk, dp.Subtotal
    FROM detailpenjualan dp
    JOIN produk pr ON dp.ProdukID = pr.ProdukID
    WHERE dp.PenjualanID = $id
");

$sub_total = 0;
$details = [];
while ($d = mysqli_fetch_assoc($q_detail)) {
    $sub_total += $d['Subtotal'];
    $details[] = $d;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice #<?php echo $penjualan['PenjualanID']; ?></title>
        <style>
            body { font-family: Arial, sans-serif; background: #fff; }
            .invoice-box { max-width: 800px; margin: auto; padding: 30px; border: 1px solid #eee; background: #fff; }
            .top { display: flex; justify-content: space-between; align-items: center; }
            .top h1 { font-size: 2.5rem; margin: 0; }
            .top .brand { text-align: right; }
            .brand { font-size: 1.5rem; font-weight: bold; }
            .subtitle { font-size: 1rem; color: #555; }
            hr { margin: 20px 0; }
            .info { display: flex; justify-content: space-between; margin-bottom: 20px; }
            .info .left, .info .right { width: 48%; }
            .info b { font-size: 1rem; }
            table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
            table th, table td { border: 1px solid #ddd; padding: 8px; text-align: left; }
            table th { background: #f5f5f5; }
            .total-row td { font-weight: bold; }
            .signature { margin-top: 40px; text-align: right; }
            .signature img { height: 50px; }
            .thanks { margin-top: 30px; font-weight: bold; }
            @media print {
                .print-btn { display: none; }
            }
        </style>
</head>
<body>
<div class="invoice-box">
    <div class="top">
        <h1>INVOICE</h1>
        <div class="brand">
            MADURA CAK MAD<br>
            <span class="subtitle">Sembako buka 25 jam</span>
        </div>
    </div>
    <hr>
    <div class="info">
        <div class="left">
            <b>KEPADA :</b><br>
            <?php echo htmlspecialchars($penjualan['NamaPelanggan']); ?><br>
        </div>
        <div class="right">
            <b>NO STRUK :</b> <?php echo 'INV' . str_pad($penjualan['PenjualanID'], 5, '0', STR_PAD_LEFT); ?><br>
            <b>TANGGAL :</b> <?php
                // Tanggal format: 10.01.2023-10:11:07
                $tgl = $penjualan['TanggalPenjualan'];
                // Jika ada jam, ambil dari field lain, jika tidak, pakai jam sekarang
                $jam = date('H:i:s');
                echo date('d.m.Y', strtotime($tgl)) . '-' . $jam;
            ?>
        </div>
    </div>
    <table>
        <tr>
            <th>KETERANGAN</th>
            <th>HARGA</th>
            <th>JML</th>
            <th>TOTAL</th>
        </tr>
        <?php foreach ($details as $d): ?>
        <tr>
            <td><?php echo htmlspecialchars($d['NamaProduk']); ?></td>
            <td>RP <?php echo number_format($d['Harga'], 0, ',', '.'); ?></td>
            <td><?php echo $d['JumlahProduk']; ?></td>
            <td>RP <?php echo number_format($d['Subtotal'], 0, ',', '.'); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    <div style="display:flex;justify-content:space-between;">
        <div>
            <b>PEMBAYARAN :</b><br>
            Nama : Bujang el sintong<br>
            No Rek : 897-775-32
        </div>
        <div>
            <table style="width:auto;">
                <tr class="total-row">
                    <td>SUB TOTAL :</td>
                    <td>RP <?php echo number_format($sub_total, 0, ',', '.'); ?></td>
                </tr>
            </table>
        </div>
    </div>
    <div class="thanks">
        TERIMAKASIH ATAS PEMBELIAN ANDA
    </div>
    <div class="signature">

    </div>
    <button class="print-btn" onclick="window.print()">Print Invoice</button>
</div>
</body>
</html>