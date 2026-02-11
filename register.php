<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Admin Baru | GawaiStore</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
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
        .register-card {
            width: 100%;
            max-width: 400px;
            padding: 40px;
            background: #ffffff;
            border-radius: 24px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        .btn-register {
            background-color: #0071e3;
            color: #fff;
            border: none;
            padding: 12px;
            border-radius: 12px;
            font-weight: 600;
            width: 100%;
            transition: 0.3s;
        }
        .btn-register:hover { background-color: #0077ed; }
        .login-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            text-decoration: none;
            color: #86868b;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

<div class="register-card">
    <h4 class="fw-bold text-center mb-4">Buat Akun Admin</h4>

    <?php 
    if(isset($_GET['pesan'])){
        if($_GET['pesan'] == "berhasil"){
            echo "<div class='alert alert-success py-2 small text-center'>Registrasi Berhasil! Silakan Login.</div>";
        }
    }
    ?>

    <form action="register_proses.php" method="POST">
        <div class="mb-3">
            <label class="form-label small fw-600">Username</label>
            <input type="text" name="username" class="form-control" placeholder="Contoh: admin_gawai" required>
        </div>

        <div class="mb-3">
            <label class="form-label small fw-600">Email</label>
            <input type="email" name="email" class="form-control" placeholder="admin@mail.com" required>
        </div>
        
        <div class="mb-4">
            <label class="form-label small fw-600">Password</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>

        <button type="submit" name="register" class="btn btn-register">Daftar Sekarang</button>
    </form>

    <a href="login.php" class="login-link">Sudah punya akun? Masuk di sini</a>
</div>

</body>
</html>