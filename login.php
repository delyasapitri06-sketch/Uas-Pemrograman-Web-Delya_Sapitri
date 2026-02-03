<?php
session_start();
require 'config/database.php'; 

if (isset($_SESSION['id_user'])) {
    $redirect = ($_SESSION['role'] == 'admin') ? "admin/dashboard.php" : "user/dashboard.php";
    header("Location: $redirect");
    exit();
}

$error = '';

if (isset($_POST['login'])) {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");
    
    if (mysqli_num_rows($query) === 1) {
        $row = mysqli_fetch_assoc($query);
        if (password_verify($password, $row['password'])) {
            $_SESSION['id_user'] = $row['id_user'];
            $_SESSION['nama']    = $row['nama']; 
            $_SESSION['role']    = $row['role'];
            if ($row['role'] == 'admin') {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: user/dashboard.php");
            }
            exit();
        } else {
            $error = "Kata sandi salah!";
        }
    } else {
        $error = "Email tidak terdaftar!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk | CENTRO ARENA</title>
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
            height: 100vh; 
            display: flex; 
            align-items: center; 
            font-family: 'Outfit', sans-serif;
            margin: 0;
            overflow: hidden;
        }

        .brand-centro {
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

        .card-login { 
            background: rgba(10, 10, 10, 0.9); 
            backdrop-filter: blur(20px);
            border: 1px solid rgba(197, 160, 89, 0.2); 
            border-radius: 0px; 
            padding: 45px 35px; 
            width: 100%; 
            max-width: 400px; 
            margin: auto; 
            box-shadow: 0 25px 50px rgba(0,0,0,0.8);
            position: relative;
            animation: fadeInUp 0.8s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
        }

        .card-login::before {
            content: "";
            position: absolute;
            top: 0; left: 0; width: 100%; height: 3px;
            background: var(--gold);
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px) scale(0.95); }
            to { opacity: 1; transform: translateY(0) scale(1); }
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
            transform: translateX(5px);
        }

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
            margin-top: 10px;
        }

        .btn-gold:hover { 
            background: #e4be77; 
            transform: translateY(-3px); 
            box-shadow: 0 10px 20px rgba(197, 160, 89, 0.3); 
        }

        .btn-outline-gold {
            border: 1px solid rgba(197, 160, 89, 0.4);
            color: var(--gold);
            border-radius: 0px;
            font-weight: 700;
            font-size: 0.75rem;
            padding: 10px;
            text-decoration: none;
            display: block;
            transition: 0.3s;
            letter-spacing: 1px;
        }

        .btn-outline-gold:hover {
            background: rgba(197, 160, 89, 0.1);
            color: #fff;
            border-color: var(--gold);
        }

        .forgot-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: rgba(255, 255, 255, 0.3);
            text-decoration: none;
            font-size: 0.7rem;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .forgot-link:hover { color: var(--gold); }

        .error-box {
            background: rgba(255, 0, 0, 0.1);
            color: #ff6b6b;
            border: 1px solid rgba(255, 0, 0, 0.2);
            padding: 12px;
            margin-bottom: 25px;
            text-align: center;
            font-size: 0.8rem;
            font-weight: 600;
        }

        #togglePassword { cursor: pointer; color: var(--gold); }
        label { letter-spacing: 1px; text-transform: uppercase; font-size: 0.7rem !important; }
    </style>
</head>
<body>

<div class="card-login text-center" data-aos="zoom-in">
    <div class="mb-5">
        <span class="brand-centro">CENTRO</span>
        <span class="brand-sport">ARENA</span>
        <p class="text-white-50 mt-3" style="font-size: 0.6rem; letter-spacing: 3px;">SISTEM MANAJEMEN EKSKLUSIF</p>
    </div>

    <?php if($error): ?>
        <div class="error-box">
            <i class="bi bi-exclamation-circle-fill me-2"></i> <?= $error; ?>
        </div>
    <?php endif; ?>

    <form action="" method="POST" class="text-start">
        <div class="mb-3">
            <label class="small mb-1 text-white-50 ms-1">Alamat Email</label>
            <input type="email" name="email" class="form-control" placeholder="nama@email.com" required autocomplete="off">
        </div>
        
        <div class="mb-4">
            <label class="small mb-1 text-white-50 ms-1">Kata Sandi</label>
            <div class="position-relative">
                <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required style="padding-right: 45px;">
                <i class="bi bi-eye-slash position-absolute top-50 end-0 translate-middle-y me-3" id="togglePassword"></i>
            </div>
        </div>

        <button type="submit" name="login" class="btn btn-gold shadow">Masuk Ke Sistem</button>
        
        <div class="text-center mt-4">
            <p class="small mb-2" style="color: rgba(255,255,255,0.3); font-size: 0.65rem; letter-spacing: 1px; text-transform: uppercase;">Belum memiliki akun?</p>
            <a href="register.php" class="btn btn-outline-gold">
                DAFTAR AKUN BARU
            </a>
        </div>

        <a href="https://wa.me/6285694261056?text=Halo%20Admin,%20saya%20lupa%20password%20akun%20Centro%20Arena." target="_blank" class="forgot-link">
            Lupa Kata Sandi? Hubungi Admin
        </a>
    </form>
</div>

<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({ duration: 1000, once: true });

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