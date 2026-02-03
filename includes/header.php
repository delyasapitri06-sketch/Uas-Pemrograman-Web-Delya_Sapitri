<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// LOGIKA DINAMIS: Deteksi folder agar tidak 404
$base_url = (strpos($_SERVER['REQUEST_URI'], '/user/') !== false || strpos($_SERVER['REQUEST_URI'], '/admin/') !== false) ? "../" : "";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Centro Arena Luxury</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        :root {
            --gold: #c5a059;
            --dark: #050505;
        }

        body { 
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.9)), 
                        url('<?= $base_url ?>assets/images/lapangan-bg.jpg'); 
            background-size: cover; background-position: center; background-attachment: fixed;
            color: #e0e0e0; font-family: 'Outfit', sans-serif;
        }

        .navbar-centro {
            background: rgba(0,0,0,0.3); padding: 20px 0;
            transition: all 0.5s ease; position: fixed;
            width: 100%; top: 0; z-index: 9999;
            backdrop-filter: blur(5px);
            border-bottom: 1px solid rgba(197, 160, 89, 0.1);
        }
        
        .navbar-scrolled {
            background: rgba(5, 5, 5, 0.98) !important;
            padding: 12px 0;
            border-bottom: 1px solid var(--gold);
        }

        .nav-link { 
            color: rgba(255,255,255,0.8) !important; font-weight: 500; margin-left: 20px; 
            text-transform: uppercase; font-size: 0.75rem; transition: 0.3s;
            letter-spacing: 1.5px;
        }
        
        .nav-link:hover { color: var(--gold) !important; }

        /* Update Tombol Pink ke Emas */
        .btn-gold-nav { 
            background: var(--gold); color: #000 !important; padding: 10px 25px !important; 
            border-radius: 0px; text-decoration: none; font-weight: 800; 
            margin-left: 20px; transition: 0.3s; border: none;
            text-transform: uppercase; font-size: 0.75rem;
        }

        .btn-gold-nav:hover { 
            background: #e4be77; transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(197, 160, 89, 0.3);
        }

        /* Update Dropdown agar serasi */
        .dropdown-menu {
            background: #111 !important;
            border: 1px solid var(--gold) !important;
            border-radius: 0;
            margin-top: 15px !important;
            backdrop-filter: blur(15px);
        }
        
        .dropdown-item { 
            color: #fff !important; font-size: 0.8rem; padding: 12px 20px; 
            transition: 0.3s; font-weight: 500;
        }
        .dropdown-item:hover { background: var(--gold) !important; color: #000 !important; }

        .navbar-brand img {
            filter: drop-shadow(0 0 5px rgba(197, 160, 89, 0.5));
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-centro" id="mainNav">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="<?= $base_url ?>index.php">
            <img src="<?= $base_url ?>assets/images/logo-centro.png" alt="Logo" style="width: 45px; height: 45px; margin-right: 12px; object-fit: contain;">
            <span class="fw-bold text-white" style="letter-spacing: 2px;">CENTRO <span style="color: var(--gold);">ARENA</span></span>
        </a>
        
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <i class="bi bi-list text-white fs-1"></i>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <div class="ms-auto d-flex align-items-center navbar-nav">
                <a class="nav-link" href="<?= $base_url ?>index.php">Home</a>
                <a class="nav-link" href="<?= $base_url ?>index.php#lapangan">Booking</a>

                <?php if (isset($_SESSION['id_user'])): ?>
                    <a class="nav-link" href="<?= $base_url ?><?= $_SESSION['role'] ?>/dashboard.php" style="color: var(--gold) !important;">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>

                    <div class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-white fw-bold" href="javascript:void(0)" id="userDropdownTrigger" role="button">
                            <i class="bi bi-person-circle"></i> <?= strtoupper($_SESSION['nama']); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow" id="userDropdownContent">
                            <li><a class="dropdown-item" href="<?= (strpos($_SERVER['REQUEST_URI'], '/user/') !== false) ? 'riwayat.php' : 'user/riwayat.php' ?>"><i class="bi bi-clock-history me-2"></i> RIWAYAT</a></li>
                            <li><hr class="dropdown-divider border-secondary"></li>
                            <li><a class="dropdown-item text-danger fw-bold" href="<?= $base_url ?>logout.php"><i class="bi bi-power me-2"></i> LOGOUT</a></li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a class="nav-link" href="<?= $base_url ?>login.php">Login</a>
                    <a class="btn-gold-nav" href="<?= $base_url ?>register.php">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<div style="margin-top: 100px;"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    window.addEventListener('scroll', function() {
        const nav = document.getElementById('mainNav');
        if (window.scrollY > 50) {
            nav.classList.add('navbar-scrolled');
        } else {
            nav.classList.remove('navbar-scrolled');
        }
    });

    const trigger = document.getElementById('userDropdownTrigger');
    const menu = document.getElementById('userDropdownContent');

    if (trigger) {
        trigger.addEventListener('click', function(e) {
            e.stopPropagation();
            menu.classList.toggle('show');
        });
    }

    document.addEventListener('click', function() {
        if (menu && menu.classList.contains('show')) {
            menu.classList.remove('show');
        }
    });
</script>
</body>
</html>