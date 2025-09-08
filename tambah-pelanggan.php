<?php
session_start();
require 'functions.php';
cekLogin();
// if ($_SESSION['level'] !== 'admin') {
//     header('Location: index.php');
//     exit;
// }

if (isset($_POST['tambah'])) {
    $nama = $_POST['NamaPelanggan'];
    $alamat = $_POST['Alamat'];
    $telepon = $_POST['NomorTelepon'];
    $query = "INSERT INTO pelanggan (NamaPelanggan, Alamat, Nomortelepon) VALUES ('" . mysqli_real_escape_string($conn, $nama) . "', '" . mysqli_real_escape_string($conn, $alamat) . "', '" . mysqli_real_escape_string($conn, $telepon) . "')";
    if (mysqli_query($conn, $query)) {
        header("Location: login.php");
        exit;
    } else {
        die('Query Error: ' . mysqli_error($conn));
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Pelanggan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Tambah Pelanggan</h1>
    <?php if (isset($error)) echo '<p style="color:red">' . $error . '</p>'; ?>
    <form action="" method="post">
        <label for="nama">Nama:</label><br>
        <input type="text" name="NamaPelanggan" id="NamaPelanggan" required><br><br>
        <label for="alamat">Alamat:</label><br>
        <input type="text" name="Alamat" id="Alamat" required><br><br>
        <label for="telepon">Telepon:</label><br>
        <input type="text" name="NomorTelepon" id="NomorTelepon" required><br><br>
        <button type="submit" name="tambah">Tambah</button>
    </form>
    <br>
    <a href="halaman-admin.php">Kembali</a>
</body>
</html>
