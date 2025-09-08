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

if (!isset($_GET['id'])) {
    header("Location: halaman-admin.php");
    exit;
}

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM produk WHERE ProdukID ='$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    header("Location: halaman-admin.php");
    exit;
}

if (isset($_POST['edit'])) {
    $nama_produk = $_POST['NamaProduk'];
    $harga = $_POST['Harga'];
    $stok = $_POST['Stok'];

    $update = mysqli_query($conn, "UPDATE produk SET NamaProduk='$nama_produk', Harga='$harga', Stok='$stok' WHERE ProdukID='$id'");
    if ($update) {
        header("Location: halaman-admin.php");
        exit;
    } else {
        $error = "Gagal mengedit produk!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Produk</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h2>Edit Produk</h2>
        <?php if (isset($error)): ?>
            <p style="color:red;"><?php echo $error; ?></p>
        <?php endif; ?>
        <form action="" method="post">
            <ul>
                <li>
                    <label for="NamaProduk">Nama Produk</label>
                    <input type="text" name="NamaProduk" id="NamaProduk"
                        value="<?php echo htmlspecialchars($data['NamaProduk']); ?>" required>
                </li>
                <li>
                    <label for="Harga">Harga</label>
                    <input type="number" name="Harga" id="Harga" value="<?php echo htmlspecialchars($data['Harga']); ?>"
                        required>
                </li>
                <li>
                    <label for="Stok">Stok</label>
                    <input type="number" name="Stok" id="Stok" value="<?php echo htmlspecialchars($data['Stok']); ?>"
                        required>
                </li>
                <li>
                    <button type="submit" name="edit">Simpan Perubahan</button>
                </li>
            </ul>
        </form>
        <br>
        <a href="halaman-admin.php">Kembali</a>
    </div>
</body>

</html>