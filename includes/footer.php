<?php 
// LOGIKA DINAMIS: Deteksi folder agar link tidak 404
$current_dir = dirname($_SERVER['PHP_SELF']);
$base_url = (basename($current_dir) == 'user' || basename($current_dir) == 'admin') ? "../" : "";
?>

<style>
    :root {
        --gold: #c5a059;
        --dark-obsidian: #050505;
        --soft-gold: #e4be77;
    }

    .main-footer {
        background: var(--dark-obsidian);
        border-top: 1px solid rgba(197, 160, 89, 0.2); 
        padding: 80px 0 30px;
        margin-top: 80px;
        position: relative;
        z-index: 1000;
        font-family: 'Outfit', sans-serif;
    }

    .footer-logo {
        font-size: 1.8rem;
        font-weight: 900;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .footer-link {
        color: rgba(255, 255, 255, 0.5);
        text-decoration: none;
        transition: 0.3s;
        display: block;
        margin-bottom: 12px;
        font-weight: 400;
        font-size: 0.9rem;
        letter-spacing: 1px;
    }

    .footer-link:hover {
        color: var(--gold);
        padding-left: 10px;
    }

    .social-icon {
        width: 45px;
        height: 45px;
        background: rgba(197, 160, 89, 0.05);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 0px; 
        color: var(--gold);
        margin-right: 12px;
        transition: 0.3s;
        text-decoration: none;
        border: 1px solid rgba(197, 160, 89, 0.2);
    }

    .social-icon:hover {
        background: var(--gold);
        color: black;
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(197, 160, 89, 0.2);
    }

    .footer-bottom {
        border-top: 1px solid rgba(197, 160, 89, 0.1);
        padding-top: 30px;
        margin-top: 60px;
        color: rgba(255, 255, 255, 0.3);
        font-size: 0.75rem;
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .footer-heading {
        color: #fff;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 2px;
        margin-bottom: 25px;
        font-size: 1rem;
    }

    .contact-info i {
        color: var(--gold);
        font-size: 1.2rem;
    }
</style>

<footer class="main-footer">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-4">
                <div class="footer-logo mb-4 text-white">
                    CENTRO <span style="color: var(--gold);">ARENA</span>
                </div>
                <p class="text-white-50 mb-4 pe-lg-5" style="line-height: 1.8; font-size: 0.9rem;">
                    Penyedia layanan arena olahraga eksklusif dengan fasilitas premium. Kami mengutamakan kualitas arena dan pengalaman berkelas bagi setiap pelanggan kami.
                </p>
                <div class="d-flex">
                    <a href="https://instagram.com/dlysptr01" target="_blank" class="social-icon"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="social-icon"><i class="bi bi-facebook"></i></a>
                    <a href="https://wa.me/6285777918674?text=Halo%20Admin%20Centro%20Arena,%20saya%20ingin%20tanya%20seputar%20booking%20lapangan." target="_blank" class="social-icon">
                        <i class="bi bi-whatsapp"></i>
                    </a>
                    <a href="#" class="social-icon"><i class="bi bi-youtube"></i></a>
                </div>
            </div>

            <div class="col-lg-2 col-md-4">
                <h5 class="footer-heading">Navigasi</h5>
                <a href="<?= $base_url ?>index.php" class="footer-link">Home</a>
                <a href="<?= $base_url ?>index.php#lapangan" class="footer-link">Arena</a>
                
                <?php if (isset($_SESSION['id_user'])): ?>
                    <a href="<?= $base_url ?>user/dashboard.php" class="footer-link">Dashboard</a>
                    <a href="<?= $base_url ?>user/riwayat.php" class="footer-link">Riwayat</a>
                <?php else: ?>
                    <a href="<?= $base_url ?>login.php" class="footer-link">Login</a>
                    <a href="<?= $base_url ?>register.php" class="footer-link">Daftar</a>
                <?php endif; ?>
            </div>

            <div class="col-lg-3 col-md-4">
                <h5 class="footer-heading">Operational</h5>
                <p class="text-white-50 mb-2 small" style="letter-spacing: 1px;">SETIAP HARI:</p>
                <p class="fw-bold mb-4" style="color: var(--gold); letter-spacing: 1px;">08:00 AM - 23:00 PM</p>
                <h5 class="footer-heading" style="margin-bottom: 10px; font-size: 0.8rem;">Lokasi Arena</h5>
                <p class="text-white-50 small" style="line-height: 1.6;">Jl. Duri Kosambi No. 29, Cengkareng Timur, Kota Jakarta, Indonesia</p>
            </div>

            <div class="col-lg-3 col-md-4 contact-info">
                <h5 class="footer-heading">Hubungi Kami</h5>
                <div class="d-flex align-items-start mb-4">
                    <i class="bi bi-envelope-paper me-3 mt-1"></i>
                    <div>
                        <p class="mb-0 text-white small fw-bold">Email Support</p>
                        <p class="text-white-50 small">concierge@centroarena.id</p>
                    </div>
                </div>
                <div class="d-flex align-items-start">
                    <i class="bi bi-telephone-outbound me-3 mt-1"></i>
                    <div>
                        <p class="mb-0 text-white small fw-bold">Hotline</p>
                        <a href="https://wa.me/6285777918674" target="_blank" class="text-white-50 small text-decoration-none">
                            +62 857-7791-8674
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-bottom text-center">
            <p class="mb-0">
                &copy; <?= date('Y'); ?> CENTRO ARENA LUXURY. ALL RIGHTS RESERVED. 
                <span class="mx-2">|</span> 
                CRAFTED WITH <i class="bi bi-suit-heart-fill mx-1" style="color: var(--gold);"></i> FOR CHAMPIONS.
            </p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>