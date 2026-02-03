<?php
session_start();
require 'config/database.php'; 

$success = '';
$error = '';

if (isset($_POST['register'])) {
    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];
    $role     = 'user'; 

    $cek_email = mysqli_query($conn, "SELECT email FROM users WHERE email = '$email'");
    if (mysqli_num_rows($cek_email) > 0) {
        $error = "Email sudah terdaftar, silakan gunakan email lain!";
    } else {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $query = mysqli_query($conn, "INSERT INTO users (nama, email, password, role) VALUES ('$nama', '$email', '$password_hash', '$role')");

        if ($query) {
            $success = "Akun berhasil dibuat! Silakan login.";
        } else {
            $error = "Gagal mendaftar, silakan coba lagi.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun | Centro Arena Luxury</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --gold: #c5a059;
            --dark-obsidian: #050505;
        }

        body { 
            background: linear-gradient(rgba(0, 0, 0, 0.75), rgba(0, 0, 0, 0.9)), 
                        url('https://images.unsplash.com/photo-1574629810360-7efbbe195018?q=80&w=1920&auto=format&fit=crop'); 
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: #e0e0e0; 
            min-height: 100vh; 
            display: flex; 
            align-items: center; 
            font-family: 'Outfit', sans-serif;
            margin: 0;
            padding: 20px;
        }

        /* Update Branding sesuai tema Gold & Obsidian */
        .brand-trinity {
            font-weight: 900;
            font-size: 2.2rem;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #ffffff;
            display: block;
            line-height: 1;
        }

        .brand-sport {
            font-weight: 900;
            font-size: 2rem;
            letter-spacing: 5px;
            text-transform: uppercase;
            color: var(--gold);
            display: block;
            margin-top: 5px;
        }

        .card-register { 
            background: rgba(10, 10, 10, 0.9); 
            backdrop-filter: blur(20px);
            border: 1px solid rgba(197, 160, 89, 0.2); 
            border-radius: 0px; /* Kotak tajam luxury */
            padding: 45px 35px; 
            width: 100%; 
            max-width: 420px; 
            margin: auto; 
            box-shadow: 0 25px 50px rgba(0,0,0,0.8);
            position: relative;
        }

        .card-register::before {
            content: "";
            position: absolute;
            top: 0; left: 0; width: 100%; height: 3px;
            background: var(--gold);
        }

        .form-control { 
            background: rgba(255, 255, 255, 0.03) !important; 
            border: 1px solid rgba(255, 255, 255, 0.1) !important; 
            color: #ffffff !important; 
            border-radius: 0px; 
            padding: 12px 15px;
            transition: 0.4s;
            font-size: 0.9rem;
        }
        
        .form-control:focus { 
            border-color: var(--gold) !important; 
            box-shadow: none; 
            background: rgba(197, 160, 89, 0.05) !important;
        }

        /* Button Gold Luxury */
        .btn-gold { 
            background: var(--gold); 
            color: #000; 
            border-radius: 0px; 
            font-weight: 800; 
            padding: 14px; 
            border: none; 
            width: 100%; 
            text-transform: uppercase;
            letter-spacing: 2px;
            transition: 0.4s;
            font-size: 0.85rem;
        }

        .btn-gold:hover { 
            background: #e4be77; 
            transform: translateY(-3px); 
            box-shadow: 0 10px 20px rgba(197, 160, 89, 0.3); 
        }

        .login-link {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: rgba(255, 255, 255, 0.5);
            text-decoration: none;
            font-size: 0.75rem;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .login-link b { color: var(--gold); transition: 0.3s; }
        .login-link:hover b { color: #fff; }

        .msg-box { border-radius: 0px; padding: 12px; margin-bottom: 25px; text-align: center; font-size: 0.8rem; font-weight: 600; letter-spacing: 0.5px; }
        .error-style { background: rgba(255, 0, 0, 0.1); color: #ff6b6b; border: 1px solid rgba(255, 0, 0, 0.2); }
        .success-style { background: rgba(197, 160, 89, 0.1); color: var(--gold); border: 1px solid var(--gold); }

        #togglePassword { cursor: pointer; color: var(--gold); font-size: 1.1rem; }
        label { letter-spacing: 1px; text-transform: uppercase; font-size: 0.7rem !important; }
    </style>
</head>
<body>

<div class="card-register text-center" data-aos="zoom-in">
    <div class="mb-5">
        <span class="brand-trinity">CENTRO</span>
        <span class="brand-sport">ARENA</span>
        <p class="text-white-50 mt-3" style="font-size: 0.6rem; letter-spacing: 3px; text-transform: uppercase;">Bergabung dengan Member Eksklusif</p>
    </div>

    <?php if($error): ?>
        <div class="msg-box error-style"><?= $error; ?></div>
    <?php endif; ?>

    <?php if($success): ?>
        <div class="msg-box success-style"><?= $success; ?></div>
    <?php endif; ?>

    <form action="" method="POST" class="text-start">
        <div class="mb-3">
            <label class="small mb-1 text-white-50 ms-1">Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" placeholder="Masukkan Nama Anda" required>
        </div>

        <div class="mb-3">
            <label class="small mb-1 text-white-50 ms-1">Alamat Email</label>
            <input type="email" name="email" class="form-control" placeholder="email@contoh.com" required>
        </div>
        
        <div class="mb-4">
            <label class="small mb-1 text-white-50 ms-1">Kata Sandi</label>
            <div class="position-relative">
                <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required style="padding-right: 45px;">
                <i class="bi bi-eye-slash position-absolute top-50 end-0 translate-middle-y me-3" id="togglePassword"></i>
            </div>
        </div>

        <button type="submit" name="register" class="btn btn-gold shadow">Daftar Sekarang</button>
        
        <a href="login.php" class="login-link">
            Sudah memiliki akun? <b>Login di Sini</b>
        </a>
    </form>
</div>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 1000 });
    const togglePassword = document.querySelector('#togglePassword');
    const passwordInput = document.querySelector('#password');

    togglePassword.addEventListener('click', function () {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        this.classList.toggle('bi-eye');
        this.classList.toggle('bi-eye-slash');
    });
</script>

</body>
</html>