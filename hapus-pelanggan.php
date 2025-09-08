<?php
// filepath: c:\xampp\htdocs\kasir-penjualan\hapus-pelanggan.php
require 'config.php';

if (!isset($_GET['id'])) {
    header('Location: halaman-admin.php');
    exit;
}

$id = intval($_GET['id']);
mysqli_query($conn, "DELETE FROM pelanggan WHERE PelangganID = $id");

echo "<script>
    alert('Pelanggan berhasil dihapus!');
    window.location='halaman-admin.php';
</script>";