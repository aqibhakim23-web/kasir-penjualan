<?php
// filepath: c:\xampp\htdocs\kasir-penjualan\edit-pelanggan.php
require 'config.php';

// if (!isset($_GET['id'])) {
//     header('Location: halaman-admin.php');
//     exit;
// }

$id = intval($_GET['id']);
$q = mysqli_query($conn, "SELECT * FROM pelanggan WHERE PelangganID = $id");
$data = mysqli_fetch_assoc($q);

if (isset($_POST['simpan'])) {
    $nama = $_POST['NamaPelanggan'];
    $alamat = $_POST['Alamat'];
    $telepon = $_POST['NomorTelepon'];

    mysqli_query($conn, "UPDATE pelanggan SET NamaPelanggan='$nama', Alamat='$alamat', NomorTelepon='$telepon' WHERE PelangganID=$id");
    echo "<script>
        alert('Data pelanggan berhasil diubah!');
        window.location='halaman-admin.php';
    </script>";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Pelanggan</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="form-container">
    <h1>Edit Pelanggan</h1>
    <form method="post">
         <ul>
                <li>
                    <label>Nama Pelanggan:</label><br>
                    <input type="text" name="NamaPelanggan" value="<?php echo htmlspecialchars($data['NamaPelanggan']); ?>" required><br>
                    </li>
                 <li>
                  <label>Alamat:</label><br>
                  <input type="text" name="Alamat" value="<?php echo htmlspecialchars($data['Alamat']); ?>" required><br>
                 </li>
                 <li>
                     <label>No. Telepon:</label><br>
                     <input type="text" name="NomorTelepon" value="<?php echo htmlspecialchars($data['NomorTelepon']); ?>" required><br>
                    </li>
                <li>
                     <button type="submit" name="simpan">Simpan</button>
                     </li>
                    </ul>
                 </form>
                  <br>
                   <a href="halaman-admin.php">Kembali</a>
                </div>
            </body>
            </html>