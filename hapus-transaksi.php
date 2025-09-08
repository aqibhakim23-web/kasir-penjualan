<?php
// filepath: c:\xampp\htdocs\kasir-penjualan\hapus-transaksi.php
require 'config.php';

if (!isset($_GET['id'])) {
    header('Location: transaksi.php');
    exit;
}

$id = intval($_GET['id']);

// Hapus detail transaksi terlebih dahulu
mysqli_query($conn, "DELETE FROM detailpenjualan WHERE PenjualanID = $id");

// Hapus transaksi utama
mysqli_query($conn, "DELETE FROM penjualan WHERE PenjualanID = $id");

echo "<script>
    alert('Transaksi berhasil dihapus!');
    window.location='transaksi.php';
</script>";
