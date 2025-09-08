
<?php
// Koneksi ke databsae
$conn = mysqli_connect("localhost", "root", "", "toko_aqib");

// Global Query
function query($query)
{
    global $conn;

    //buka lemari
    $result = mysqli_query($conn, $query);
    $rows = [];

    //mengambil baju
    while ($row = mysqli_fetch_assoc($result)) {

        //$row baju yang belum di masukan ke dalam otak
        //$rows berisi baju yang di rapihkan dari row
        $rows[] = $row;
    }
    return $rows;
}

function cekLogin()
{
    // Cek apakah user sudah login
    if (!isset($_SESSION["login"])) {
        header("Location: login.php");
        exit;
    }
}
// Fungsi untuk menambah pegawai dari form registrasi
function tambah($data) {
    global $conn;
    $nik = mysqli_real_escape_string($conn, $data['nik']);
    $nama = mysqli_real_escape_string($conn, $data['nama']);
    $alamat = mysqli_real_escape_string($conn, $data['alamat']);
    $password = mysqli_real_escape_string($conn, $data['password']);
    $level = mysqli_real_escape_string($conn, $data['level']);

    // Cek NIK sudah ada
    $cek = mysqli_query($conn, "SELECT * FROM admin WHERE NIK = '$nik'");
    if (mysqli_num_rows($cek) > 0) {
        return 0; // NIK sudah terdaftar
    }

    $query = "INSERT INTO admin (NIK, nama, alamat, password, level) VALUES ('$nik', '$nama', '$alamat', '$password', '$level')";
    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);


    // Jika query gagal
    if (!$query) {
        die('Query Error: ' . mysqli_error($conn));
    }
}
// fungsi untuk mengubah data pegawai
function ubah($data) {
    // Pastikan koneksi global tersedia
    global $conn;
    $id = mysqli_real_escape_string($conn, $data['id']);
    $nik = mysqli_real_escape_string($conn, $data['NIK']);
    $nama = mysqli_real_escape_string($conn, $data['nama']);
    $alamat = mysqli_real_escape_string($conn, $data['alamat']);
    $password = mysqli_real_escape_string($conn, $data['password']);
    $level = mysqli_real_escape_string($conn, $data['level']);

    $query = "UPDATE admin SET NIK = '$nik', nama = '$nama', alamat = '$alamat', password = '$password', level = '$level' WHERE NIK = '$id'";
    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);

     // Jika query gagal
    if (!$query) {
        die('Query Error: ' . mysqli_error($conn));
}
}
function produk($data) {
    global $conn;
    $produkid = mysqli_real_escape_string($conn, $data['ProdukID']);
    $namaproduk = mysqli_real_escape_string($conn, $data['NamaProduk']);
    $harga = mysqli_real_escape_string($conn, $data['Harga']);
    $stok = mysqli_real_escape_string($conn, $data['Stok']);
    

    // Cek NIK sudah ada
    $cek = mysqli_query($conn, "SELECT * FROM produk WHERE ProdukID = '$nik'");
    if (mysqli_num_rows($cek) > 0) {
        return 0; // NIK sudah terdaftar
    }

    $query = "INSERT INTO produk (ProdukID, NamaProduk, Harga, Stok, ) VALUES ('$ProdukID', '$NamaProduk', '$Harga', '$Stok')";
    mysqli_query($conn, $query);
    return mysqli_affected_rows($conn);


    // Jika query gagal
    if (!$query) {
        die('Query Error: ' . mysqli_error($conn));
    }
}