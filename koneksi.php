<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_gadget"; // Sesuaikan dengan screenshot phpMyAdmin kamu

$koneksi = mysqli_connect($host, $user, $pass, $db);

if (mysqli_connect_errno()) {
    echo "Koneksi database gagal : " . mysqli_connect_error();
}
?>