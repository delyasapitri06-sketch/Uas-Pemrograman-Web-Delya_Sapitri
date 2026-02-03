<?php
session_start();
require '../config/database.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit();
}

$id_user = $_SESSION['id_user'];

// Ambil riwayat booking user
$query = mysqli_query($conn, "SELECT b.*, l.nama_lapangan, l.jenis 
                              FROM booking b 
                              JOIN lapangan l ON b.id_lapangan = l.id_lapangan 
                              WHERE b.id_user = '$id_user' 
                              ORDER BY b.tanggal DESC, b.jam_mulai DESC");

include '../includes/header.php';
?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;700;900&display=swap');

    body { 
        background: #050505; 
        color: #e0e0e0; 
        font-family: 'Outfit', sans-serif; 
    }

    .header-section {
        border-left: 4px solid #c5a059;
        padding-left: 20px;
        margin-bottom: 40px;
    }

    /* Table Styling */
    .table-luxury {
        background: #111;
        border: 1px solid #222;
        border-collapse: separate;
        border-spacing: 0;
        width: 100%;
        overflow: hidden;
    }

    .table-luxury thead {
        background: #1a1a1a;
    }

    .table-luxury th {
        color: #c5a059;
        text-transform: uppercase;
        letter-spacing: 2px;
        font-size: 0.75rem;
        padding: 20px;
        border-bottom: 1px solid #333;
        font-weight: 800;
    }

    .table-luxury td {
        padding: 20px;
        border-bottom: 1px solid #1a1a1a;
        vertical-align: middle;
        font-size: 0.9rem;
    }

    .table-luxury tr:hover {
        background: rgba(197, 160, 89, 0.02);
    }

    /* Status Badge Luxury */
    .badge-status {
        padding: 6px 12px;
        font-size: 0.7rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1px;
        border-radius: 0px;
    }

    .status-menunggu { background: rgba(197, 160, 89, 0.1); color: #c5a059; border: 1px solid #c5a059; }
    .status-lunas { background: rgba(40, 167, 69, 0.1); color: #28a745; border: 1px solid #28a745; }
    .status-batal { background: rgba(220, 53, 69, 0.1); color: #dc3545; border: 1px solid #dc3545; }

    /* Action Buttons */
    .btn-action {
        padding: 8px 16px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        text-decoration: none;
        transition: 0.3s;
        display: inline-block;
        border-radius: 0px;
    }

    .btn-pay { background: #c5a059; color: #000 !important; }
    .btn-pay:hover { background: #e4be77; transform: translateY(-2px); }

    .btn-details { border: 1px solid #444; color: #fff !important; }
    .btn-details:hover { border-color: #c5a059; color: #c5a059 !important; }

    .empty-state {
        padding: 100px 0;
        text-align: center;
        border: 1px dashed #333;
    }
</style>

<div class="container mt-5 pt-5 mb-5">
    <div class="header-section animate__animated animate__fadeInLeft">
        <h6 class="text-gold mb-1" style="color: #c5a059; letter-spacing: 3px;">MEMBER AREA</h6>
        <h2 class="fw-900 text-white text-uppercase m-0" style="letter-spacing: 1px;">Riwayat Reservasi</h2>
    </div>

    <div class="table-responsive animate__animated animate__fadeInUp">
        <?php if (mysqli_num_rows($query) > 0): ?>
            <table class="table-luxury">
                <thead>
                    <tr>
                        <th>Ref Code</th>
                        <th>Lapangan</th>
                        <th>Jadwal Main</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($query)): 
                        $status_class = "status-" . strtolower($row['status']);
                    ?>
                    <tr>
                        <td class="fw-bold text-white"><?= $row['kode_booking']; ?></td>
                        <td>
                            <div class="fw-bold text-white text-uppercase" style="font-size: 0.85rem;"><?= $row['nama_lapangan']; ?></div>
                            <small class="text-white-50"><?= $row['jenis']; ?> Court</small>
                        </td>
                        <td>
                            <div class="text-white"><?= date('d M Y', strtotime($row['tanggal'])); ?></div>
                            <small class="text-gold" style="color: #c5a059;"><?= substr($row['jam_mulai'], 0, 5); ?> WIB</small>
                        </td>
                        <td class="fw-bold text-white">Rp <?= number_format($row['total_harga'], 0, ',', '.'); ?></td>
                        <td>
                            <span class="badge-status <?= $status_class; ?>">
                                <?= $row['status']; ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <?php if ($row['status'] == 'belum'): ?>
                                <a href="pembayaran.php?id=<?= $row['id_booking']; ?>" class="btn-action btn-pay">Bayar Sekarang</a>
                            <?php else: ?>
                                <a href="invoice.php?id=<?= $row['id_booking']; ?>" class="btn-action btn-details">Detail Slip</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty-state">
                <i class="bi bi-calendar-x text-white-50" style="font-size: 3rem;"></i>
                <h5 class="text-white mt-3">Belum ada reservasi</h5>
                <p class="text-white-50">Silakan pilih lapangan dan tentukan jadwal main Anda.</p>
                <a href="../index.php" class="btn-action btn-pay mt-2">Cari Lapangan</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>