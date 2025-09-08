<?php
session_start();
require 'config.php';

function cekLogin()
{
    if (!isset($_SESSION["login"])) {
        header("Location: login.php");
        exit;
    }

}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $delete = mysqli_query($conn, "DELETE FROM produk WHERE ProdukID ='$id'");
}

header("Location: halaman-admin.php");
exit;