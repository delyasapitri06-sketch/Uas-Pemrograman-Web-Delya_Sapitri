<?php
session_start();
require '../config/database.php'; 
include '../includes/header.php'; 

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

$query = mysqli_query($conn, "SELECT b.*, l.nama_lapangan, l.jenis 
                              FROM booking b
                              JOIN lapangan l ON b.id_lapangan = l.id_lapangan 
                              WHERE b.id_user = '$id_user' 
                              ORDER BY b.id_booking DESC");
?>

<style>
    /* Menggunakan Font Outfit agar serasi dengan tema Luxury */
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;900&display=swap');
    
    body { background-color: #050505; color: #e0e0e0; font-family: 'Outfit', sans-serif; overflow-x: hidden; }
    
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .riwayat-header { padding: 60px 0 40px; animation: fadeInUp 0.8s ease-out forwards; }
    
    .riwayat-title { 
        font-size: 3rem; 
        font-weight: 900; 
        text-transform: uppercase; 
        letter-spacing: 2px; 
    }
    
    .riwayat-title span { 
        color: #c5a059; /* Warna Gold */
    }
    
    .history-card {
        background: #0f0f0f;
        border: 1px solid rgba(197, 160, 89, 0.1);
        border-radius: 0px; /* Kotak tajam untuk kesan formal/luxury */
        padding: 30px;
        margin-bottom: 20px;
        transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        opacity: 0; 
        animation: fadeInUp 0.6s ease-out forwards;
        position: relative;
        overflow: hidden;
    }

    .history-card::before {
        content: "";
        position: absolute;
        top: 0; left: 0; width: 4px; height: 100%;
        background: #c5a059;
        opacity: 0;
        transition: 0.3s;
    }

    .history-card:hover {
        transform: translateY(-8px);
        background: #151515;
        border-color: #c5a059;
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
    }

    .history-card:hover::before {
        opacity: 1;
    }

    /* Update Badge Status Tema Gold */
    .status-badge { 
        padding: 5px 15px; 
        font-weight: 700; 
        font-size: 0.65rem; 
        text-transform: uppercase; 
        letter-spacing: 1px;
        border-radius: 0;
    }
    
    .status-gold { background: #c5a059; color: #000; }
    .status-pending { background: #333; color: #c5a059; border: 1px solid #c5a059; }
    .status-default { background: #222; color: #fff; border: 1px solid #444; }
    
    .price-tag { 
        font-size: 1.5rem; 
        font-weight: 800; 
        color: #c5a059; 
        margin-top: 20px;
        letter-spacing: 1px;
    }

    .btn-outline-gold {
        border: 1px solid #c5a059;
        color: #c5a059;
        border-radius: 0;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 1px;
        transition: 0.3s;
    }

    .btn-outline-gold:hover {
        background: #c5a059;
        color: #000;
    }

    .booking-code {
        font-size: 0.75rem;
        letter-spacing: 2px;
        color: #666;
    }
</style>

<div class="container riwayat-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-4 mb-5">
        <div>
            <h1 class="riwayat-title">HISTORY <span>BOOKING</span></h1>
            <p class="text-white-50" style="letter-spacing: 1px;">Manajemen reservasi eksklusif Anda.</p>
        </div>
        <a href="dashboard.php" class="btn btn-outline-gold px-4 shadow-sm">KEMBALI KE PANEL</a>
    </div>

    <div class="row g-4 mt-2">
        <?php 
        if(mysqli_num_rows($query) > 0): 
            $delay = 0.1; 
            while($row = mysqli_fetch_assoc($query)): 
                $tgl = $row['tanggal'];
                $jam_mulai_raw = $row['jam_mulai'];
                $mulai = date('H:i', strtotime($jam_mulai_raw));
                $selesai = date('H:i', strtotime($jam_mulai_raw . ' +1 hour'));
                
                $total = $row['total_harga'];
                $status = strtolower($row['status']);

                // LOGIKA WARNA BADGE TEMA GOLD
                if ($status == 'menunggu' || $status == 'menunggu konfirmasi') {
                    $badge_class = 'status-pending';
                } elseif ($status == 'dikonfirmasi' || $status == 'lunas') {
                    $badge_class = 'status-gold'; 
                } else {
                    $badge_class = 'status-default'; 
                }
            ?>
            <div class="col-md-6">
                <div class="history-card" style="animation-delay: <?= $delay; ?>s;">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="booking-code fw-bold">REF ID: <?= $row['kode_booking']; ?></div>
                        <span class="status-badge <?= $badge_class; ?>">
                            <?= $row['status']; ?>
                        </span>
                    </div>
                    
                    <h3 class="fw-bold mb-4 text-uppercase" style="letter-spacing: 1px; color: #fff;"><?= $row['nama_lapangan']; ?></h3>
                    
                    <div class="row g-0">
                        <div class="col-5 border-end border-secondary">
                            <div class="text-white-50 small mb-1" style="text-transform: uppercase; font-size: 0.6rem; letter-spacing: 1px;">Schedule</div>
                            <div class="fw-bold text-white"><?= date('d M Y', strtotime($tgl)); ?></div>
                        </div>
                        <div class="col-7 ps-4">
                            <div class="text-white-50 small mb-1" style="text-transform: uppercase; font-size: 0.6rem; letter-spacing: 1px;">Session Time</div>
                            <div class="fw-bold" style="color: #c5a059;"><?= $mulai; ?> - <?= $selesai; ?> WIB</div>
                        </div>
                    </div>
                    
                    <div class="price-tag">IDR <?= number_format($total, 0, ',', '.'); ?></div>
                </div>
            </div>
            <?php 
                $delay += 0.1; 
            endwhile; 
            ?>
        <?php else: ?>
            <div class="col-12 text-center py-5" style="animation: fadeInUp 0.8s forwards;">
                <i class="bi bi-calendar-x text-white-50 mb-3" style="font-size: 3rem;"></i>
                <p class="text-white-50" style="letter-spacing: 2px;">BELUM ADA REKAM DATA BOOKING.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>