<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | GawaiStore</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f5f5f7;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            padding: 40px;
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        .brand-logo {
            font-weight: 800;
            font-size: 1.5rem;
            text-align: center;
            margin-bottom: 30px;
            color: #000;
        }
        .form-control {
            border-radius: 12px;
            padding: 12px 15px;
            border: 1px solid #d2d2d7;
            background-color: #fbfbfd;
        }
        .form-control:focus {
            border-color: #0071e3;
            box-shadow: 0 0 0 4px rgba(0,113,227,0.1);
        }
        .input-group-text {
            background-color: #fbfbfd;
            border-radius: 0 12px 12px 0;
            border-left: none;
            cursor: pointer;
        }
        .password-field {
            border-right: none;
        }
        .btn-login {
            background-color: #000;
            color: #fff;
            border: none;
            padding: 12px;
            border-radius: 12px;
            font-weight: 600;
            width: 100%;
            transition: 0.3s;
        }
        .btn-login:hover {
            background-color: #222;
            transform: translateY(-2px);
        }
        .register-text {
            text-align: center;
            margin-top: 25px;
            font-size: 0.9rem;
            color: #86868b;
        }
        .register-text a {
            color: #0071e3;
            text-decoration: none;
            font-weight: 600;
        }
        .register-text a:hover { text-decoration: underline; }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            text-decoration: none;
            color: #86868b;
            font-size: 0.8rem;
        }
        .back-link:hover { color: #000; }
    </style>
</head>
<body>

<div class="login-card">
    <div class="brand-logo">GAWAISTORE</div>
    
    <h5 class="fw-bold text-center mb-4">Masuk ke Akun Anda</h5>

    <?php 
    if(isset($_GET['pesan'])){
        if($_GET['pesan'] == "gagal"){
            echo "<div class='alert alert-danger py-2 small text-center' role='alert'><i class='bi bi-exclamation-circle me-2'></i>Email atau Password salah!</div>";
        } else if($_GET['pesan'] == "belum_login"){
            echo "<div class='alert alert-warning py-2 small text-center' role='alert'>Silahkan login terlebih dahulu.</div>";
        } else if($_GET['pesan'] == "berhasil_daftar"){
            echo "<div class='alert alert-success py-2 small text-center' role='alert'><i class='bi bi-check-circle me-2'></i>Registrasi Berhasil! Silahkan Login.</div>";
        }
    }
    ?>

    <form action="login_proses.php" method="POST" autocomplete="off">
        <div class="mb-3">
            <label class="form-label small fw-600">Alamat Email</label>
            <input type="email" name="email" class="form-control" placeholder="nama@email.com" required>
        </div>
        
        <div class="mb-4">
            <label class="form-label small fw-600">Kata Sandi</label>
            <div class="input-group">
                <input type="password" name="password" id="passwordInput" class="form-control password-field" placeholder="••••••••" required>
                <span class="input-group-text" onclick="togglePassword()">
                    <i class="bi bi-eye" id="eyeIcon"></i>
                </span>
            </div>
        </div>

        <button type="submit" name="login" class="btn btn-login shadow-sm">Masuk Sekarang</button>
    </form>

    <div class="register-text">
        Belum punya akun? <a href="register.php">Daftar Sekarang</a>
    </div>

    <a href="index.php" class="back-link">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Beranda
    </a>
</div>

<script>
    // Fungsi untuk menyembunyikan/menampilkan password
    function togglePassword() {
        const passwordInput = document.getElementById('passwordInput');
        const eyeIcon = document.getElementById('eyeIcon');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            passwordInput.type = 'password';
            eyeIcon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>