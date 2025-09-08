<?php
session_start();
require 'config.php';

function cekLogin()
{
    if (!isset($_SESSION["login"])) {
        header("Location: index.php");
        exit;
    }
}
cekLogin();

// Ambil data pelanggan dan produk
$pelanggan = mysqli_query($conn, "SELECT * FROM pelanggan");
$produk = mysqli_query($conn, "SELECT * FROM produk");

// Tambah ke keranjang
if (isset($_POST['add_cart'])) {
    $produk_id = $_POST['ProdukID'];
    $jumlah = $_POST['jumlah'];

    // Ambil data produk
    $q = mysqli_query($conn, "SELECT * FROM produk WHERE ProdukID='$produk_id'");
    $p = mysqli_fetch_assoc($q);

    // Simpan ke session cart
    $_SESSION['cart'][] = [
        'ProdukID' => $produk_id,
        'NamaProduk' => $p['NamaProduk'],
        'Harga' => $p['Harga'],
        'Jumlah' => $jumlah,
        'Subtotal' => $p['Harga'] * $jumlah
    ];
}

// Hapus item keranjang
if (isset($_GET['del'])) {
    $del = $_GET['del'];
    unset($_SESSION['cart'][$del]);
    $_SESSION['cart'] = array_values($_SESSION['cart']); // reindex
}

// Proses simpan transaksi
if (isset($_POST['simpan'])) {
    $pelangganid = $_POST['PelangganID'];
    $tanggal = date('Y-m-d');
    $total_harga = 0;

    // Insert ke tabel penjualan
    mysqli_query($conn, "INSERT INTO penjualan (TanggalPenjualan, TotalHarga, PelangganID) VALUES ('$tanggal','0', '$pelangganid')");
    $penjualan_id = mysqli_insert_id($conn);

    // Simpan detail keranjang ke detailpenjualan
    foreach ($_SESSION['cart'] as $item) {
        $total_harga += $item['Subtotal'];
        mysqli_query($conn, "INSERT INTO detailpenjualan (PenjualanID, ProdukID, Jumlahproduk, Subtotal) VALUES ('$penjualan_id', '{$item['ProdukID']}', '{$item['Jumlah']}', '{$item['Subtotal']}')");
    //    mysqli_query($conn, "UPDATE produk SET Stok = Stok -  $qty Where ProdukID= $produkID");
    
    }

    // Update total harga di penjualan
    mysqli_query($conn, "UPDATE penjualan SET TotalHarga='$total_harga' WHERE PenjualanID='$penjualan_id'");

    unset($_SESSION['cart']); // kosongkan keranjang
    $success = "Transaksi berhasil disimpan!";
}

// Ambil riwayat transaksi
$transaksi = mysqli_query($conn, "
    SELECT p.PenjualanID, p.TanggalPenjualan, pl.NamaPelanggan, p.TotalHarga
    FROM penjualan p
    JOIN pelanggan pl ON p.PelangganID = pl.PelangganID
    
");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Transaksi</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h2>Tambah ke Keranjang</h2>
        <form action="" method="post">
            <ul>
                <li>
                    <label for="ProdukID">Produk</label>
                    <input list="produk_list" name="ProdukID" id="ProdukID" required placeholder="Cari produk...">
<datalist id="produk_list">
    <?php
    $produk_list = mysqli_query($conn, "SELECT * FROM produk");
    while ($pr = mysqli_fetch_assoc($produk_list)): ?>
        <option value="<?php echo $pr['ProdukID'] . ' - ' . $pr['NamaProduk']; ?>">
        </option>
    <?php endwhile; ?>
</datalist>

                </li>
                <li>
                    <label for="jumlah">Jumlah</label>
                    <input type="number" name="jumlah" id="jumlah" min="1" required>
                </li>
                <li>
                    <button type="submit" name="add_cart">Tambah ke Keranjang</button>
                </li>
            </ul>
        </form>
        <br>
        <h2>Keranjang Belanja</h2>
        <table border="1" cellpadding="8" cellspacing="0">
            <tr>
                <th>No</th>
                <th>Produk</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
               
            </tr>
            <?php
            $total = 0;
            if (!empty($_SESSION['cart'])):
                foreach ($_SESSION['cart'] as $i => $item):
                    $total += $item['Subtotal'];
                    ?>
                    <tr>
                        <td><?php echo $i + 1; ?></td>
                        <td><?php echo htmlspecialchars($item['NamaProduk']); ?></td>
                        <td><?php echo number_format($item['Harga'], 0, ',', '.'); ?></td>
                        <td><?php echo $item['Jumlah']; ?></td>
                        <td><?php echo number_format($item['Subtotal'], 0, ',', '.'); ?></td>
                    </tr>
                <?php endforeach; endif; ?>
            <tr>
                <td colspan="4" align="right"><b>Total</b></td>
                <td colspan="2"><b><?php echo number_format($total, 0, ',', '.'); ?></b></td>
            </tr>
        </table>
        <br>
        <form action="" method="post">
            <label for="PelangganID">Pelanggan</label>
            <input list="pelanggan_list" name="PelangganID" id="PelangganID" required placeholder="Cari pelanggan...">
<datalist id="pelanggan_list">
    <?php
    $pelanggan2 = mysqli_query($conn, "SELECT * FROM pelanggan");
    while ($pl = mysqli_fetch_assoc($pelanggan2)): ?>
        <option value="<?php echo $pl['PelangganID']; ?>">
            <?php echo htmlspecialchars($pl['NamaPelanggan']); ?>
        </option>
    <?php endwhile; ?>
</datalist>

            <button type="submit" name="simpan" <?php echo empty($_SESSION['cart']) ? 'disabled' : ''; ?>>Simpan
                Transaksi</button>
        </form>
        <?php if (isset($success)): ?>
            <p style="color:green;"><?php echo $success; ?></p>
        <?php endif; ?>
        <br>
        <h2>Riwayat Transaksi</h2>
        <table border="1" cellpadding="8" cellspacing="0">
            <tr>
                <th>ID Transaksi</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Produk</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
                <th>Total Transaksi</th>
                <th>Aksi</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($transaksi)): ?>
                <?php
                $detail = mysqli_query($conn, "SELECT pr.NamaProduk, dp.Jumlahproduk, dp.Subtotal FROM detailpenjualan dp JOIN produk pr ON dp.ProdukID = pr.ProdukID WHERE dp.PenjualanID='{$row['PenjualanID']}'");
                $produk_list = [];
                $jumlah_list = [];
                $subtotal_list = [];
                while ($d = mysqli_fetch_assoc($detail)) {
                    $produk_list[] = $d['NamaProduk'];
                    $jumlah_list[] = $d['Jumlahproduk'];
                    $subtotal_list[] = number_format($d['Subtotal'], 0, ',', '.');
                }
                ?>
                <!-- <?= $i = 1; ?> -->
                <tr>
                    <td> <?php echo $row['PenjualanID'] ?> </td>
                    <td><?php echo $row['TanggalPenjualan']; ?></td>
                    <td><?php echo $row['NamaPelanggan']; ?></td>
                    <td><?php echo implode('<br>', $produk_list); ?></td>
                    <td><?php echo implode('<br>', $jumlah_list); ?></td>
                    <td><?php echo implode('<br>', $subtotal_list); ?></td>
                    <td><?php echo number_format($row['TotalHarga'], 0, ',', '.'); ?></td>
                    <td>
                        <a href="hapus-transaksi.php?id=<?php echo $row['PenjualanID']; ?>" onclick="return confirm('Yakin hapus transaksi ini?')">Hapus</a>
                        |
                        <a href="invoice.php?id=<?php echo $row['PenjualanID']; ?>" target="_blank">Cetak</a>
                    </td>
                </tr>
               <!-- <?= $i++; ?> -->
            <?php endwhile; ?>
        </table>
        <br>
        <a href="halaman-admin.php">Kembali</a>
    </div>
</body>

</html>