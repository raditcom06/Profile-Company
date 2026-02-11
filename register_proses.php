<?php
include "koneksi.php";

if (isset($_POST['register'])) {
    // Ambil data dari form
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $email    = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = md5($_POST['password']); // Menggunakan MD5 agar cocok dengan login_proses

    // Cek apakah email sudah terdaftar
    $cek_email = mysqli_query($koneksi, "SELECT * FROM tb_login WHERE email='$email'");
    if (mysqli_num_rows($cek_email) > 0) {
        echo "<script>alert('Email sudah digunakan!'); window.location='register.php';</script>";
    } else {
        // Simpan ke tabel tb_login
        $input = mysqli_query($koneksi, "INSERT INTO tb_login (username, password, email) VALUES ('$username', '$password', '$email')");

        if ($input) {
            header("location: register.php?pesan=berhasil");
        } else {
            echo "Gagal mendaftar: " . mysqli_error($koneksi);
        }
    }
} else {
    header("location: register.php");
}
?>