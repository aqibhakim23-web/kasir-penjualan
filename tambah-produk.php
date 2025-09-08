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
// if ($_SESSION['level'] !== 'admin') {
//     header('Location: index.php');
//     exit;
// }

// Ambil ID produk terakhir dari database dan buat ID baru otomatis
$id_produk_baru = '';
$result = mysqli_query($conn, "SELECT MAX(ProdukID) as max_id FROM produk");
$row = mysqli_fetch_assoc($result);
$id_produk_baru = $row ? $row['max_id'] + 1 : 1;

if (isset($_POST['tambah'])) {
    $nama_produk = $_POST['NamaProduk'];
    $harga = $_POST['Harga'];
    $stok = $_POST['Stok'];

    $insert = mysqli_query($conn, "INSERT INTO produk (NamaProduk, Harga, Stok) VALUES ('$nama_produk', '$harga', '$stok')");
    if ($insert) {
        $produk_id_baru = mysqli_insert_id($conn);
        header("Location: halaman-admin.php");
        exit;
    } else {
        $error = "Gagal menambah produk!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Tambah Produk</h2>
        <?php if (isset($error)): ?>
            <p style="color:red;"><?php echo $error; ?></p>
        <?php endif; ?>
        <form action="" method="post">
            <ul>
                <li>
                    <strong>ID Produk : <?php echo htmlspecialchars($id_produk_baru); ?></strong>
                </li>
                <li>
                    <label for="NamaProduk">Nama Produk</label>
                    <input type="text" name="NamaProduk" id="NamaProduk" required>
                </li>
                <li>
                    <label for="Harga">Harga</label>
                    <input type="number" name="Harga" id="Harga" required>
                </li>
                <li>
                    <label for="Stok">Stok</label>
                    <input type="number" name="Stok" id="Stok" required>
                </li>
                <li>
                    <button type="submit" name="tambah">Tambah Produk</button>
                </li>
            </ul>
        </form>
        <br>
        <a href="halaman-admin.php">Kembali</a>
    </div>
</body>
</html>