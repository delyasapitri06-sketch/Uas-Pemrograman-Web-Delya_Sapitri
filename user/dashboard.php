<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require '../config/database.php';

// 1. PROTEKSI: Arahkan ke luar folder jika belum login
if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php"); 
    exit();
}

$id_user = $_SESSION['id_user'];
$nama_user = isset($_SESSION['nama']) ? $_SESSION['nama'] : 'Sobat Centro';

/** * STATISTIK REAL-TIME */
$stat_pending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as jml FROM booking WHERE id_user = '$id_user' AND status = 'menunggu'"));
$stat_proses = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as jml FROM booking WHERE id_user = '$id_user' AND status = 'menunggu_konfirmasi'"));

include '../includes/header.php';
?>

<style>
    /* Menggunakan Font Outfit agar serasi dengan Invoice & Header */
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;900&display=swap');
    
    body { 
        background-color: #050505; 
        color: #e0e0e0; 
        font-family: 'Outfit', sans-serif; 
    }

    /* Animasi Halus */
    @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    @keyframes floating { 0% { transform: translateY(0px); } 50% { transform: translateY(-10px); } 100% { transform: translateY(0px); } }
    @keyframes borderGlow { 0% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } 100% { background-position: 0% 50%; } }

    .animate-in { animation: fadeInUp 0.6s ease-out forwards; }
    .delay-1 { animation-delay: 0.1s; opacity: 0; }
    .delay-2 { animation-delay: 0.2s; opacity: 0; }
    .delay-3 { animation-delay: 0.3s; opacity: 0; }
    .floating-icon { animation: floating 4s ease-in-out infinite; }

    /* Gaya Kartu Mewah (Gold Glow) */
    .glow-box { position: relative; z-index: 1; height: 100%; transition: 0.4s; }
    .glow-box::before {
        content: ""; position: absolute; top: -1px; left: -1px; right: -1px; bottom: -1px;
        z-index: -1; animation: borderGlow 6s linear infinite; opacity: 0.3; background-size: 400%;
    }
    
    /* Aksen Warna Berdasarkan Tema Gold */
    .glow-gold::before { background: linear-gradient(45deg, #c5a059, #111, #c5a059, #555); }
    .glow-blue::before { background: linear-gradient(45deg, #00d2ff, #111, #00d2ff, #004e92); }
    .glow-orange::before { background: linear-gradient(45deg, #ff9800, #111, #ff9800, #ff5722); }
    .glow-green::before { background: linear-gradient(45deg, #4caf50, #111, #4caf50, #00ff88); }

    .welcome-banner {
        background: linear-gradient(135deg, #0a0a0a 0%, #000000 100%);
        border: 1px solid rgba(197, 160, 89, 0.2); 
        padding: 50px 40px; margin-bottom: 40px;
        border-left: 5px solid #c5a059;
        box-shadow: 0 20px 40px rgba(0,0,0,0.6);
    }

    .card-menu {
        background: #0f0f0f; border: 1px solid rgba(255,255,255,0.03);
        padding: 40px 30px; transition: 0.4s;
        text-decoration: none !important; display: block; height: 100%;
    }

    .glow-box:hover { transform: translateY(-10px); }
    .glow-box:hover::before { opacity: 0.8; filter: brightness(1.2); }
    .glow-box:hover .card-menu { background: #151515; border-color: rgba(197, 160, 89, 0.4); }

    .icon-box { 
        width: 75px; height: 75px; border-radius: 0px; 
        display: flex; align-items: center; justify-content: center; 
        font-size: 2.2rem; margin-bottom: 30px;
        border: 1px solid rgba(197, 160, 89, 0.3);
    }

    .text-gold { color: #c5a059 !important; }
    .fw-black { font-weight: 900; letter-spacing: 1px; }
    .btn-action-text { font-size: 0.75rem; letter-spacing: 2px; text-transform: uppercase; }
</style>

<div class="container mb-5">
    <div class="welcome-banner animate-in">
        <div class="row align-items-center">
            <div class="col-md-8 text-center text-md-start">
                <h1 class="fw-black mb-1 text-uppercase">SALAM, <span class="text-gold"><?= htmlspecialchars($nama_user) ?></span></h1>
                <p class="text-white-50 fs-6 mb-0" style="letter-spacing: 1px;">Siapkan performa terbaik Anda di arena kami hari ini.</p>
            </div>
            <div class="col-md-4 text-md-end d-none d-md-block">
                <div class="small text-white-50" style="letter-spacing: 2px;">CENTRO ARENA ELITE</div>
                <div class="fw-bold text-gold"><?= date('l, d F Y') ?></div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-4">
            <div class="glow-box glow-gold animate-in delay-1">
                <a href="booking.php" class="card-menu">
                    <div class="icon-box floating-icon" style="background: rgba(197, 160, 89, 0.05); color: #c5a059;">
                        <i class="bi bi-calendar-plus"></i>
                    </div>
                    <h3 class="text-white fw-black text-uppercase h5">Pesan Arena</h3>
                    <p class="text-white-50 small mb-4">Pilih jadwal eksklusif dan amankan slot pertandingan Anda.</p>
                    <div class="btn-action-text text-gold fw-bold">Ambil Slot <i class="bi bi-chevron-right ms-1"></i></div>
                </a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="glow-box glow-blue animate-in delay-2">
                <a href="riwayat.php" class="card-menu">
                    <div class="icon-box floating-icon" style="background: rgba(0, 210, 255, 0.05); color: #00d2ff;">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <h3 class="text-white fw-black text-uppercase h5 d-flex align-items-center justify-content-between">
                        Riwayat
                        <?php if($stat_proses['jml'] > 0): ?>
                            <span class="badge bg-info text-dark" style="font-size: 0.6rem; border-radius: 0;"><?= $stat_proses['jml'] ?> PROSES</span>
                        <?php endif; ?>
                    </h3>
                    <p class="text-white-50 small mb-4">Pantau status verifikasi dan jadwal main yang sudah terdaftar.</p>
                    <div class="btn-action-text fw-bold" style="color:#00d2ff">Lihat Data <i class="bi bi-chevron-right ms-1"></i></div>
                </a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="glow-box <?= ($stat_pending['jml'] > 0) ? 'glow-orange' : 'glow-green' ?> animate-in delay-3">
                <?php if($stat_pending['jml'] > 0): ?>
                    <a href="riwayat.php" class="card-menu">
                        <div class="icon-box floating-icon" style="background: rgba(255, 152, 0, 0.05); color: #ff9800;">
                            <i class="bi bi-wallet2"></i>
                        </div>
                        <h3 class="text-white fw-black text-uppercase h5">Menunggu Pembayaran</h3>
                        <p class="text-white-50 small mb-4">Terdapat <b><?= $stat_pending['jml'] ?></b> tagihan yang memerlukan penyelesaian segera.</p>
                        <div class="btn-action-text fw-bold" style="color:#ff9800">Selesaikan <i class="bi bi-chevron-right ms-1"></i></div>
                    </a>
                <?php else: ?>
                    <div class="card-menu">
                        <div class="icon-box floating-icon" style="background: rgba(76, 175, 80, 0.05); color: #4caf50;">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h3 class="text-white fw-black text-uppercase h5">Status Aman</h3>
                        <p class="text-white-50 small mb-4">Seluruh transaksi lunas. Stamina Anda adalah fokus utama saat ini.</p>
                        <div class="btn-action-text text-success fw-bold">Verified <i class="bi bi-check2-all ms-1"></i></div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>