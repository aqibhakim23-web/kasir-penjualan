<?php
// session_start();
require 'functions.php';

// Ambil NIK terakhir dari database dan buat NIK baru otomatis
$nik_baru = '';
$result = mysqli_query($conn, "SELECT MAX(CAST(NIK as UNSIGNED)) as max_nik FROM admin");
if ($row = mysqli_fetch_assoc($result)) {
    $last_nik = $row['max_nik'];
    if ($last_nik) {
        $nik_baru = strval($last_nik + 1);
    } else {
        $nik_baru = '1';
    }

}

if (isset($_POST["register"])) {
  $_POST['nik'] = $nik_baru; // Pastikan nik yang dikirim adalah nik otomatis
  if (tambah($_POST) > 0) {
    echo "<script>
    alert('Data berhasil didaftarkan!');
    document.location.href='halaman-admin.php';
    </script>";
  } else {
    echo "<script>
    alert('Registrasi gagal!');
    </script>";
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Registrasi</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <h1>Registrasi</h1>
    <?php if (isset($error)) echo '<p style="color:red">' . $error . '</p>'; ?>
    <?php if (isset($success)) echo '<p style="color:green">' . $success . '</p>'; ?>
    <form action="" method="post">
        <label for="nik">NIK:</label><br>
        <input type="text" name="nik" id="nik" value="<?= htmlspecialchars($nik_baru); ?>" readonly><br><br>
        <label for="nama">Nama:</label><br>
        <input type="text" name="nama" id="nama" required><br><br>
        <label for="alamat">Alamat:</label><br>
        <input type="text" name="alamat" id="alamat" required><br><br>
        <label for="password">Password:</label><br>
        <input type="password" name="password" id="password" required><br><br>
        <label for="level">Level:</label><br>
        <select name="level" id="level" required>
            <option value="">--Pilih Level--</option>
            <option value="admin">Admin</option>
            <option value="pegawai">Pegawai</option>
        </select><br><br>
        <button type="submit" name="register">Registrasi</button>
    </form>
    <a href="halaman-admin.php">Kembali</a>
</body>
</html>
