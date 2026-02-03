<?php 
session_start();
require '../config/database.php';

// 1. PROTEKSI ADMIN
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

// 2. LOGIKA UPDATE STATUS
if (isset($_GET['aksi']) && isset($_GET['id'])) {
    $id_booking = $_GET['id'];
    $status_baru = ($_GET['aksi'] == 'setuju') ? 'dikonfirmasi' : 'batal';
    
    mysqli_query($conn, "UPDATE booking SET status = '$status_baru' WHERE id_booking = '$id_booking'");
    echo "<script>alert('Status Berhasil Diperbarui!'); window.location='konfirmasi.php';</script>";
}

// 3. LOGIKA FILTER WIDGET
$filter = isset($_GET['filter']) ? $_GET['filter'] : 'semua';
$where_sql = "";
if ($filter == 'menunggu') {
    $where_sql = "WHERE b.status = 'menunggu' OR b.status = 'menunggu konfirmasi' OR b.status = 'menunggu_konfirmasi'";
} elseif ($filter == 'berhasil') {
    $where_sql = "WHERE b.status = 'dikonfirmasi' OR b.status = 'berhasil'";
} elseif ($filter == 'batal') {
    $where_sql = "WHERE b.status = 'batal'";
}

// 4. QUERY DATA
$query = mysqli_query($conn, "SELECT b.*, l.nama_lapangan, u.nama AS nama_pelanggan 
                              FROM booking b 
                              JOIN lapangan l ON b.id_lapangan = l.id_lapangan 
                              JOIN users u ON b.id_user = u.id_user 
                              $where_sql
                              ORDER BY b.id_booking ASC");

// 5. HITUNG STATISTIK (Badge Notif)
$res_pending = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as jml FROM booking WHERE status LIKE 'menunggu%'"));
$res_berhasil = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as jml FROM booking WHERE status = 'dikonfirmasi' OR status = 'berhasil'"));
$res_batal = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as jml FROM booking WHERE status = 'batal'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pusat Verifikasi | Centro Arena</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --cyber-blue: #00f2ff;
            --electric-violet: #7000ff;
            --deep-space: #060912;
            --card-bg: #0f172a;
            --neon-border: rgba(0, 242, 255, 0.15);
        }

        body { 
            background-color: var(--deep-space); 
            color: #f1f5f9; 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            overflow-x: hidden; 
        }

        /* SIDEBAR */
        .sidebar-admin { 
            background: var(--card-bg); 
            min-height: 100vh; 
            border-right: 1px solid var(--neon-border); 
            position: fixed; 
            width: 260px; 
            z-index: 100; 
            padding-top: 2rem;
        }

        .brand-logo {
            font-weight: 800; color: #fff; padding: 10px 25px; display: block; font-size: 1.5rem; text-decoration: none;
        }

        .brand-logo span { background: linear-gradient(to right, var(--cyber-blue), var(--electric-violet)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }

        .nav-link { 
            color: #94a3b8 !important; transition: 0.3s all; padding: 12px 25px; margin: 4px 15px; border-radius: 12px; display: flex; align-items: center; font-weight: 500; text-decoration: none;
        }
        
        .nav-link:hover { color: var(--cyber-blue) !important; background: rgba(0, 242, 255, 0.05); }
        .nav-link.active { 
            color: #fff !important; background: linear-gradient(45deg, rgba(0, 242, 255, 0.2), transparent); border-left: 4px solid var(--cyber-blue);
        }

        .main-content { margin-left: 260px; padding: 40px; animation: fadeIn 0.8s ease-out; }

        /* WIDGET STATS */
        .card-stat { 
            background: var(--card-bg); border-radius: 24px; border: 1px solid var(--neon-border); position: relative; overflow: hidden; height: 100%; transition: 0.4s; display: block; text-decoration: none !important;
        }
        .card-stat:hover { transform: translateY(-8px); border-color: var(--cyber-blue); box-shadow: 0 10px 30px rgba(0, 242, 255, 0.1); }
        
        .stat-pending { border-bottom: 4px solid #f59e0b; }
        .stat-success { border-bottom: 4px solid #10b981; }
        .stat-batal { border-bottom: 4px solid #ef4444; }

        .icon-bg { position: absolute; right: -10px; bottom: -10px; font-size: 5rem; opacity: 0.05; color: #fff; }

        /* TABLE CUSTOM */
        .table-card { 
            background: var(--card-bg); border-radius: 24px; border: 1px solid var(--neon-border); overflow: hidden; padding: 10px;
        }
        .table thead th { background: rgba(255,255,255,0.02); border: none; padding: 20px; color: #94a3b8; font-size: 0.75rem; letter-spacing: 1px; }
        .table tbody td { padding: 20px; border-color: rgba(255,255,255,0.05); vertical-align: middle; }

        .img-proof { 
            width: 50px; height: 50px; object-fit: cover; border-radius: 12px; border: 2px solid var(--cyber-blue); cursor: pointer; transition: 0.3s;
        }
        .img-proof:hover { transform: scale(1.15) rotate(3deg); box-shadow: 0 0 15px var(--cyber-blue); }

        /* BUTTONS */
        .btn-approve { background: #10b981; color: white; border: none; font-weight: 700; border-radius: 10px; }
        .btn-approve:hover { background: #059669; color: white; }
        .btn-reject { border: 1px solid #ef4444; color: #ef4444; font-weight: 600; border-radius: 10px; }
        .btn-reject:hover { background: #ef4444; color: white; }

        .modal-content { background: var(--card-bg); border: 1px solid var(--neon-border); border-radius: 30px; color: white; }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

<div class="sidebar-admin">
    <a href="dashboard.php" class="brand-logo mb-5">CENTRO<span>ARENA</span></a>
    <div class="nav flex-column">
        <a href="dashboard.php" class="nav-link"><i class="bi bi-grid-1x2-fill me-3"></i> RINGKASAN</a>
        <a href="lapangan.php" class="nav-link"><i class="bi bi-dribbble me-3"></i> DAFTAR ARENA</a>
        <a href="konfirmasi.php" class="nav-link active justify-content-between">
            <div class="d-flex align-items-center"><i class="bi bi-patch-check-fill me-3"></i> PERSETUJUAN</div>
            <?php if($res_pending['jml'] > 0): ?>
                <span class="badge bg-danger rounded-pill" style="font-size: 0.6rem;"><?= $res_pending['jml'] ?></span>
            <?php endif; ?>
        </a>
        <a href="laporan.php" class="nav-link"><i class="bi bi-bar-chart-line-fill me-3"></i> LAPORAN</a>
        <div class="mt-auto mb-4">
            <hr style="border-color: rgba(255,255,255,0.05); margin: 20px 15px;">
            <a href="../logout.php" class="nav-link text-danger"><i class="bi bi-box-arrow-right me-3"></i> KELUAR</a>
        </div>
    </div>
</div>

<div class="main-content">
    <div class="mb-5">
        <h2 class="fw-800 text-white mb-1">PUSAT <span class="text-info">VERIFIKASI</span></h2>
        <p class="text-white-50 small">Proses pembayaran masuk dan validasi keaslian transaksi.</p>
    </div>

    <div class="row mb-5 g-4">
        <div class="col-md-4">
            <a href="konfirmasi.php?filter=menunggu" class="card-stat stat-pending p-4">
                <div class="text-warning small fw-bold mb-2">MENUNGGU TINJAUAN</div>
                <h3 class="m-0 fw-800"><?= $res_pending['jml'] ?> <span class="fs-6 fw-normal text-white-50">Pesanan</span></h3>
                <i class="bi bi-clock-history icon-bg"></i>
            </a>
        </div>
        <div class="col-md-4">
            <a href="konfirmasi.php?filter=berhasil" class="card-stat stat-success p-4">
                <div class="text-success small fw-bold mb-2">TERVALIDASI</div>
                <h3 class="m-0 fw-800"><?= $res_berhasil['jml'] ?> <span class="fs-6 fw-normal text-white-50">Berhasil</span></h3>
                <i class="bi bi-shield-check icon-bg"></i>
            </a>
        </div>
        <div class="col-md-4">
            <a href="konfirmasi.php?filter=batal" class="card-stat stat-batal p-4">
                <div class="text-danger small fw-bold mb-2">DITOLAK</div>
                <h3 class="m-0 fw-800"><?= $res_batal['jml'] ?> <span class="fs-6 fw-normal text-white-50">Dibatalkan</span></h3>
                <i class="bi bi-x-octagon icon-bg"></i>
            </a>
        </div>
    </div>

    <div class="table-card shadow-lg">
        <div class="table-responsive">
            <table class="table table-dark table-hover mb-0 align-middle">
                <thead>
                    <tr>
                        <th class="ps-4">PELANGGAN & REFERENSI</th>
                        <th>DETAIL JADWAL</th>
                        <th class="text-center">BUKTI BAYAR</th>
                        <th>TOTAL HARGA</th>
                        <th class="text-center">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($query) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($query)): ?>
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-white"><?= htmlspecialchars($row['nama_pelanggan']) ?></div>
                                <code class="text-info" style="font-size: 0.75rem;">REF: <?= $row['kode_booking'] ?></code>
                            </td>
                            <td>
                                <div class="small text-white fw-600"><?= date('D, d M Y', strtotime($row['tanggal'])) ?></div>
                                <div class="text-white-50" style="font-size: 0.8rem;"><i class="bi bi-clock me-1"></i><?= $row['jam_mulai'] ?> WIB</div>
                            </td>
                            <td class="text-center">
                                <?php if($row['bukti_bayar']): ?>
                                    <img src="../assets/images/<?= $row['bukti_bayar'] ?>" class="img-proof shadow" data-bs-toggle="modal" data-bs-target="#modalDetail<?= $row['id_booking'] ?>">
                                <?php else: ?>
                                    <span class="badge bg-secondary opacity-50">Tanpa Lampiran</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="text-info fw-800">IDR <?= number_format($row['total_harga'], 0, ',', '.') ?></div>
                            </td>
                            <td class="text-center">
                                <?php if(strpos($row['status'], 'menunggu') !== false): ?>
                                    <div class="d-flex gap-2 justify-content-center">
                                        <a href="konfirmasi.php?aksi=setuju&id=<?= $row['id_booking'] ?>" class="btn btn-approve btn-sm px-3 py-2" onclick="return confirm('Verifikasi pembayaran ini?')">SETUJUI</a>
                                        <a href="konfirmasi.php?aksi=tolak&id=<?= $row['id_booking'] ?>" class="btn btn-reject btn-sm px-3 py-2" onclick="return confirm('Tolak pembayaran ini?')">TOLAK</a>
                                    </div>
                                <?php else: ?>
                                    <?php 
                                        $status_label = ($row['status']=='dikonfirmasi' || $row['status']=='berhasil') ? 'Sukses' : 'Batal';
                                        $badge_class = ($row['status']=='dikonfirmasi' || $row['status']=='berhasil') ? 'text-success border-success' : 'text-danger border-danger';
                                    ?>
                                    <span class="badge border <?= $badge_class ?> bg-transparent px-3 py-2 text-uppercase" style="letter-spacing: 1px;">
                                        <?= $status_label ?>
                                    </span>
                                <?php endif; ?>
                            </td>
                        </tr>

                        <div class="modal fade" id="modalDetail<?= $row['id_booking'] ?>" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header border-0 p-4 pb-0">
                                        <h5 class="fw-bold m-0">TRANSAKSI <span class="text-info">#<?= $row['kode_booking'] ?></span></h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <img src="../assets/images/<?= $row['bukti_bayar'] ?>" class="w-100 rounded-4 shadow-lg border border-secondary mb-4">
                                        <div class="bg-black bg-opacity-30 p-4 rounded-4 border border-white border-opacity-10">
                                            <div class="mb-3">
                                                <div class="small text-white-50">Fasilitas Arena</div>
                                                <div class="fw-bold text-info fs-5 text-uppercase"><?= $row['nama_lapangan'] ?></div>
                                            </div>
                                            <div class="row g-3">
                                                <div class="col-6 border-end border-white border-opacity-10">
                                                    <div class="small text-white-50">Nama Member</div>
                                                    <div class="fw-600 text-white"><?= $row['nama_pelanggan'] ?></div>
                                                </div>
                                                <div class="col-6">
                                                    <div class="small text-white-50">Jumlah Transfer</div>
                                                    <div class="fw-600 text-info">IDR <?= number_format($row['total_harga'], 0, ',', '.') ?></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center py-5 text-white-50 italic">Tidak ada permintaan verifikasi ditemukan pada kategori ini.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>