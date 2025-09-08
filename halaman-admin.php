<?php
session_start();

require 'functions.php';
cekLogin();

// Hanya admin yang boleh masuk
if ($_SESSION['level'] !== 'admin') {
    header("Location: login.php"); // Ganti ke logout
    exit;
}
$nama = isset($_SESSION['nama']) ? $_SESSION['nama'] : '';

// Ambil data admin dari database
$admins = query("SELECT * FROM admin");
// Ambil data produk dari database
$produk = query("SELECT * FROM produk");
// Tambahkan baris berikut untuk mengambil data pelanggan
$pelanggan = query("SELECT * FROM pelanggan");
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Document</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <h1>Hiiiiiii <strong><?php echo htmlspecialchars($nama); ?></strong>:v</h1>
  <h1>Admin </h1>
  <a href="logout.php">Keluar</a>
  <br><a href="registrasi.php">Registrasi</a><br>
  <a href="tambah-produk.php">tambahin produk </a><br>
  <a href="tambah-pelanggan.php">Tambah pelanggan</a>
  <br><a href="transaksi.php">Transaksi</a><br>

  <h2>Daftar Karyawan</h2>
  <table border ="1" cellpadding="8" cellspacing="0">
    <tr>
      <th>No</th>
      <th>NIP</th>
      <th>Nama</th>
      <th>Alamat</th>
      <th>Level</th>
    </tr>
    <?php $no = 1; foreach ($admins as $admin): ?>
    <tr>
      <td><?php echo $no++; ?></td>
      <td><?php echo htmlspecialchars($admin['NIK']); ?></td>
      <td><?php echo htmlspecialchars($admin['nama']); ?></td>
      <td><?php echo htmlspecialchars($admin['alamat']); ?></td>
      <td><?php echo htmlspecialchars($admin['level']); ?></td>
    </tr>
    <?php endforeach; ?>
  </table>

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