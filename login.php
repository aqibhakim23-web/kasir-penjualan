<?php
session_start();
require 'functions.php';


// Inisialisasi variabel $nik agar tidak undefined
$nik = '';
// Cek session
if (isset($_SESSION["login"])) {
    if ($_SESSION['level'] === 'admin') {
        header("Location: halaman-admin.php");
        exit;
    } elseif ($_SESSION['level'] === 'pegawai') {
        header("Location: halaman-pegawai.php");
        exit;
    }
}

// Proses login
if (isset($_POST["login"])) 
    // Ambil data dari form login
    $nik = isset($_POST["NIK"]) ? $_POST["NIK"] : '';
    $password = isset($_POST["Password"]) ? $_POST["Password"] : '';

    // Query ke tabel admin
    $result = mysqli_query($conn, "SELECT * FROM admin WHERE NIK = '" . mysqli_real_escape_string($conn, $nik) . "'");
    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        if ($password === $row['password']) {
            $_SESSION["login"] = true;
            $_SESSION["user_id"] = $row["id"];
            $_SESSION['NIK'] = $row['NIK'];     
            $_SESSION['nama'] = $row['nama'];
            $_SESSION['level'] = $row['level'];
            if ($row['level'] === 'admin') {
                header("Location: halaman-admin.php");
                exit;
            } else {
                header("Location: halaman-pegawai.php");
                exit;
            }
        }
    }
    // Jika tidak ditemukan di admin, cek di pegawai
    $result2 = mysqli_query($conn, "SELECT * FROM admin WHERE NIK = '" . mysqli_real_escape_string($conn, $nik) . "'");
    if (mysqli_num_rows($result2) === 1) {
        $row = mysqli_fetch_assoc($result2);
        if ($password === $row['password']) {
            $_SESSION["login"] = true;
            $_SESSION["user_id"] = $row["id"];
            $_SESSION['NIK'] = $row['nik'];     
            $_SESSION['nama'] = $row['nama'];
            $_SESSION['level'] = $row['level'];
            if ($row['level'] === 'admin') {
                header("Location: halaman-admin.php");
                exit;
            } else {
                header("Location: halaman-pegawai.php");
                exit;
            }
        }
    }
    $error = true;


?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h1>Login</h1>

        <?php if (isset($error) && isset($_POST['login'])) : ?>
            <p class="error-message">WADUH DUH DUH DUHHHH NIK/PW SLH !!! </p>
        <?php endif; ?>

        <form action="" method="post">
            <ul>
                <li>
                    <label for="NIK">NIK</label>
                    <input type="text" name="NIK" id="NIK" autocomplete="off" required>
                </li>
                <li>
                    <label for="Password">Password</label>
                    <input type="password" name="Password" id="Password" required>
                </li>
                <li>
                    <button type="submit" name="login">Login</button>
                </li>
            </ul>
        </form>

    </div>
</body>

</html>
