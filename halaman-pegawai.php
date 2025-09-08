<?php
session_start();
    require 'functions.php';    
    ceklogin();

    //hanya pegawai yang bisa mengakses halaman ini
    if ($_SESSION["level"] !== "pegawai") {
        header("Location: index.php");
        exit;
    }

    // Ambil data pegawai dari database berdasarkan session user
    $nama = isset($_SESSION['nama']) ? $_SESSION['nama'] : '';
    $nik = '';
    if (isset($_SESSION['NIK'])) {
        // Query ke database untuk ambil NIK terbaru sesuai nama/ID
        $user_nama = mysqli_real_escape_string($conn, $nama);
        $result = mysqli_query($conn, "SELECT NIK FROM admin WHERE nama = '$user_nama' LIMIT 1");
        if ($row = mysqli_fetch_assoc($result)) {
            $nik = $row['NIK'];
        } else {
            $nik = $_SESSION['NIK']; // fallback ke session jika tidak ketemu
        }
    }
// Ambil data produk dari database
$produk = query("SELECT * FROM produk");
// Tambahkan baris berikut untuk mengambil data pelanggan
$pelanggan = query("SELECT * FROM pelanggan");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>pegawai</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
     <h1>Halaman Pegawai</h1>
    <p>NAMA : <strong><?php echo htmlspecialchars($nama); ?></strong></p>
    <p>NIK : <strong><?php echo htmlspecialchars($nik); ?></strong></p>
    <a href="logout.php">Logout</a>
    <br>
    <a href="transaksi.php">Transaksi</a>
    <br>
    <a href="tambah-pelanggan.php">Tambah pelanggan</a>
    <br>
    <a href="tambah-produk.php">Tambah produk</a>

      <h2>Daftar Produk</h2>
  <table border ="1" cellpadding="8" cellspacing="0">
    <tr>
      <th>No</th>
      <th>ID</th>
      <th>Nama Produk</th>
      <th>Harga</th>
      <th>Stok</th>
      <th>Aksi</th>
    </tr>
    <?php $no = 1; foreach ($produk as $p): ?>
    <tr>
      <td><?php echo $no++; ?></td>
      <td><?php echo htmlspecialchars($p['ProdukID']); ?></td>
      <td><?php echo htmlspecialchars($p['NamaProduk']); ?></td>
      <td><?php echo 'Rp ' . number_format($p['Harga'], 0, ',', '.'); ?></td>
      <td><?php echo htmlspecialchars($p['Stok']); ?></td>
      <td>
        <a href="edit-produk.php?id=<?php echo $p['ProdukID']; ?>">Edit</a>
        <a href="hapus-produk.php?id=<?php echo $p['ProdukID']; ?>" onclick="return confirm('Yakin ingin menghapus produk ini?');">Hapus</a>
        </td>
    </tr>
    <?php endforeach; ?>
  </table>
</body>
<h2>Daftar pelanggan</h2>
  <table border ="1" cellpadding="8" cellspacing="0">
    <tr>
      <th>No</th>
      <th>ID</th>
      <th>Nama Pelanggan</th>
      <th>Alamat</th>
      <th>No WA</th>
      <th>Aksi</th>
    </tr>
    <?php $no = 1; foreach ($pelanggan as $pl): ?>
    <tr>
      <td><?php echo $no++; ?></td>
      <td><?php echo htmlspecialchars($pl['PelangganID']); ?></td>
      <td><?php echo htmlspecialchars($pl['NamaPelanggan']); ?></td>
      <td><?php echo htmlspecialchars($pl['Alamat']); ?></td>
      <td><?php echo htmlspecialchars($pl['NomorTelepon']); ?></td>
      <td>
        <a href="edit-pelanggan.php?id=<?php echo $pl['PelangganID']; ?>">Edit</a>
        <a href="hapus-pelanggan.php?id=<?php echo $pl['PelangganID']; ?>" onclick="return confirm('Yakin ingin menghapus pelanggan ini?');">Hapus</a>
    </td>
    </tr>
    <?php endforeach; ?>
  </table>
</body>
</html>