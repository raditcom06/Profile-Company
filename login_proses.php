<?php
session_start();
include "koneksi.php";

if (isset($_POST['login'])) {
    $email    = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = md5($_POST['password']); 

    $query = mysqli_query($koneksi, "SELECT * FROM tb_login WHERE email='$email' AND password='$password'");
    $cek   = mysqli_num_rows($query);

    if ($cek > 0) {
        $data = mysqli_fetch_assoc($query);
        
        // Simpan data ke session
        $_SESSION['status']   = "login";
        $_SESSION['email']    = $data['email'];
        $_SESSION['username'] = $data['username'];
        $_SESSION['level']    = $data['level']; 

        // --- PERBAIKAN DI SINI ---
        // Kita arahkan SEMUA (Admin maupun User) ke index.php halaman depan
        header("location: index.php?pesan=berhasil_login");
        // -------------------------
        
    } else {
        header("location: login.php?pesan=gagal");
    }
}
?>