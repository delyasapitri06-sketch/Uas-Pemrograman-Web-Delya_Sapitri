<?php
session_start();
require '../config/database.php';

// 1. Proteksi Halaman
if (!isset($_SESSION['id_user']) || !isset($_GET['id'])) {
    header("Location: riwayat.php");
    exit();
}

$id_booking = mysqli_real_escape_string($conn, $_GET['id']);
$id_user = $_SESSION['id_user'];

// 2. Query Data Booking & Lapangan saja (Menghindari error kolom di tabel user)
$query_text = "SELECT b.*, l.nama_lapangan, l.harga_per_jam, l.jenis 
               FROM booking b 
               JOIN lapangan l ON b.id_lapangan = l.id_lapangan 
               WHERE b.id_booking = '$id_booking' AND b.id_user = '$id_user'";

$query = mysqli_query($conn, $query_text);
$data = mysqli_fetch_assoc($query);

// 3. Jika data tidak ditemukan
if (!$data) {
    echo "<script>alert('Data invoice tidak ditemukan!'); window.location='riwayat.php';</script>";
    exit();
}

// 4. Fallback Nama User dari Session
$nama_pelanggan = isset($_SESSION['nama']) ? $_SESSION['nama'] : (isset($_SESSION['nama_user']) ? $_SESSION['nama_user'] : 'Pelanggan Setia');

include '../includes/header.php';
?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800;900&display=swap');

    body { 
        background: #050505; 
        color: #e0e0e0; 
        font-family: 'Outfit', sans-serif; 
    }

    .invoice-wrapper {
        max-width: 800px;
        margin: 80px auto;
        padding: 20px;
    }

    .invoice-card {
        background: #111;
        border: 1px solid #c5a059;
        position: relative;
        padding: 40px;
        box-shadow: 0 20px 50px rgba(0,0,0,0.7);
    }

    /* Efek Potongan Kertas Digital */
    .invoice-card::after {
        content: "";
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 12px;
        background-image: linear-gradient(-45deg, #050505 6px, transparent 0), 
                          linear-gradient(45deg, #050505 6px, transparent 0);
        background-size: 12px 12px;
    }

    .brand-logo {
        font-weight: 900;
        font-size: 1.8rem;
        letter-spacing: 4px;
        color: #fff;
    }

    .text-gold { color: #c5a059 !important; }
    
    .status-stamp {
        position: absolute;
        top: 120px;
        right: 40px;
        transform: rotate(-15deg);
        border: 4px solid;
        padding: 10px 25px;
        font-weight: 900;
        text-transform: uppercase;
        opacity: 0.15;
        font-size: 3.5rem;
        pointer-events: none;
        z-index: 0;
    }

    .stamp-lunas { color: #28a745; border-color: #28a745; }
    .stamp-menunggu { color: #c5a059; border-color: #c5a059; }

    .info-label {
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 2px;
        color: #c5a059;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .total-box {
        background: #0a0a0a;
        padding: 25px;
        border-left: 4px solid #c5a059;
        margin-top: 30px;
    }

    @media print {
        .no-print { display: none !important; }
        body { background: #fff !important; color: #000 !important; }
        .invoice-card { border: 1px solid #000; box-shadow: none; background: #fff !important; padding: 20px; }
        .text-white, .brand-logo, h3, h4 { color: #000 !important; }
        .invoice-card::after { display: none; }
    }
</style>

<div class="container invoice-wrapper">
    <div class="invoice-card animate__animated animate__fadeIn">
        
        <?php if ($data['status'] == 'lunas'): ?>
            <div class="status-stamp stamp-lunas">LUNAS</div>
        <?php else: ?>
            <div class="status-stamp stamp-menunggu"><?= strtoupper($data['status']); ?></div>
        <?php endif; ?>

        <div class="row align-items-center mb-5 border-bottom border-secondary pb-4">
            <div class="col-md-6">
                <div class="brand-logo">CENTRO<span class="text-gold">ARENA</span></div>
                <p class="text-white-50 small mb-0">Premium Sports Reservation</p>
            </div>
            <div class="col-md-6 text-md-end">
                <h2 class="fw-900 text-white mb-0">INVOICE</h2>
                <p class="text-gold fw-bold mb-0">#<?= $data['kode_booking']; ?></p>
            </div>
        </div>

        <div class="row mb-5">
            <div class="col-6">
                <div class="info-label">Diterbitkan Untuk</div>
                <div class="text-white fw-bold text-uppercase fs-5"><?= $nama_pelanggan; ?></div>
                <div class="text-white-50 small">ID Member: #<?= $id_user; ?></div>
            </div>
            <div class="col-6 text-end">
                <div class="info-label">Jadwal Pertandingan</div>
                <div class="text-white fw-bold"><?= date('d F Y', strtotime($data['tanggal'])); ?></div>
                <div class="text-gold fw-bold"><?= substr($data['jam_mulai'], 0, 5); ?> WIB</div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-dark table-borderless">
                <thead>
                    <tr class="border-bottom border-secondary">
                        <th class="info-label py-3">Deskripsi</th>
                        <th class="info-label py-3 text-center">Durasi</th>
                        <th class="info-label py-3 text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="py-4">
                            <div class="text-white fw-bold text-uppercase"><?= $data['nama_lapangan']; ?></div>
                            <small class="text-white-50"><?= $data['jenis']; ?> Court Session</small>
                        </td>
                        <td class="py-4 text-center text-white">1 Jam</td>
                        <td class="py-4 text-end text-white fw-bold">Rp <?= number_format($data['harga_per_jam'], 0, ',', '.'); ?></td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="row justify-content-end mt-4">
            <div class="col-md-6">
                <div class="total-box">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-white-50 small">Status Konfirmasi:</span>
                        <span class="text-gold small fw-bold text-uppercase"><?= $data['status']; ?></span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-white fw-bold">TOTAL BAYAR</span>
                        <h3 class="text-white fw-900 mb-0">Rp <?= number_format($data['total_harga'], 0, ',', '.'); ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-5 pt-4 text-center border-top border-secondary">
            <p class="text-white-50 small mb-0">Harap datang 15 menit sebelum waktu kick-off.</p>
            <p class="text-gold fw-bold small" style="letter-spacing: 3px;">CENTRO ARENA • 2026</p>
        </div>
    </div>

    <div class="mt-4 d-flex justify-content-between no-print">
        <a href="riwayat.php" class="btn text-white-50 text-decoration-none small fw-bold">
            <i class="bi bi-chevron-left me-1"></i> RIWAYAT RESERVASI
        </a>
        <button onclick="window.print()" class="btn px-4 py-2" style="background: #c5a059; color: #000; font-weight: 800; border-radius: 0;">
            <i class="bi bi-printer-fill me-2"></i> CETAK INVOICE
        </button>
    </div>
</div>

<?php include '../includes/footer.php'; ?>