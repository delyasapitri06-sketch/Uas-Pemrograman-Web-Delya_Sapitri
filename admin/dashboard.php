<?php 
session_start();
require '../config/database.php';

// 1. PROTEKSI ADMIN
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

date_default_timezone_set('Asia/Jakarta');
$jam_sekarang = date('H:i:s');
$tgl_sekarang = date('Y-m-d');

// 2. LOGIKA DATA STATISTIK
// Pendapatan hari ini
$q_hari = mysqli_query($conn, "SELECT SUM(total_harga) as total FROM booking WHERE LOWER(status) = 'dikonfirmasi' AND tanggal = '$tgl_sekarang'");
$res_hari = mysqli_fetch_assoc($q_hari);

// Pendapatan bulan ini
$bln_sekarang = date('m'); $thn_sekarang = date('Y');
$q_bulan = mysqli_query($conn, "SELECT SUM(total_harga) as total FROM booking WHERE LOWER(status) = 'dikonfirmasi' AND MONTH(tanggal) = '$bln_sekarang' AND YEAR(tanggal) = '$thn_sekarang'");
$res_bulan = mysqli_fetch_assoc($q_bulan);

// Total aset/pendapatan keseluruhan
$q_total = mysqli_query($conn, "SELECT SUM(total_harga) as total FROM booking WHERE LOWER(status) = 'dikonfirmasi'");
$res_total = mysqli_fetch_assoc($q_total);

// 3. QUERY DATA UTAMA
$query_recent = mysqli_query($conn, "SELECT b.*, l.nama_lapangan, u.nama FROM booking b JOIN lapangan l ON b.id_lapangan = l.id_lapangan JOIN users u ON b.id_user = u.id_user ORDER BY b.id_booking DESC LIMIT 5");
$q_lapangan = mysqli_query($conn, "SELECT * FROM lapangan");
$q_pending = mysqli_query($conn, "SELECT COUNT(*) as jml FROM booking WHERE status = 'menunggu' OR status = 'menunggu_konfirmasi'");
$res_pending = mysqli_fetch_assoc($q_pending);

// 4. DATA GRAFIK 7 HARI
$labels = []; $data_pendapatan = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $display_date = date('d M', strtotime($date));
    $q_grafik = mysqli_query($conn, "SELECT SUM(total_harga) as total FROM booking WHERE LOWER(status) = 'dikonfirmasi' AND tanggal = '$date'");
    $res_grafik = mysqli_fetch_assoc($q_grafik);
    $labels[] = $display_date;
    $data_pendapatan[] = $res_grafik['total'] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cyber Admin | Centro Arena</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

        /* Sidebar Style */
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
            font-weight: 800;
            letter-spacing: -0.5px;
            color: #fff;
            padding: 10px 25px;
            display: block;
            text-align: left;
            font-size: 1.5rem;
            text-decoration: none;
        }

        .brand-logo span {
            background: linear-gradient(to right, var(--cyber-blue), var(--electric-violet));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-link { 
            color: #94a3b8 !important; 
            transition: 0.3s all cubic-bezier(0.4, 0, 0.2, 1); 
            padding: 12px 25px; 
            margin: 4px 15px;
            border-radius: 12px; 
            display: flex; 
            align-items: center;
            font-weight: 500;
            text-decoration: none;
        }
        
        .nav-link:hover { 
            color: var(--cyber-blue) !important; 
            background: rgba(0, 242, 255, 0.05); 
        }

        .nav-link.active { 
            color: #fff !important; 
            background: linear-gradient(45deg, rgba(0, 242, 255, 0.2), transparent);
            border-left: 4px solid var(--cyber-blue);
        }

        .main-content { margin-left: 260px; padding: 40px; }

        .card-stat { 
            border-radius: 20px; 
            border: 1px solid var(--neon-border); 
            background: var(--card-bg);
            padding: 24px;
            transition: 0.4s ease;
        }

        .card-stat:hover {
            transform: translateY(-8px);
            border-color: var(--cyber-blue);
            box-shadow: 0 10px 30px rgba(0, 242, 255, 0.1);
        }

        .cyber-text { color: var(--cyber-blue); }
        
        .table-card, .chart-card { 
            background: var(--card-bg); 
            border: 1px solid var(--neon-border); 
            border-radius: 24px;
            overflow: hidden;
        }

        .table thead th {
            background: rgba(255, 255, 255, 0.02);
            color: #94a3b8;
            text-transform: uppercase;
            font-size: 0.7rem;
            letter-spacing: 1.5px;
            padding: 20px;
            border: none;
        }

        .table td { border-bottom: 1px solid rgba(255, 255, 255, 0.05); padding: 18px 20px; color: #cbd5e1; }

        .badge-cyber {
            border-radius: 8px;
            padding: 6px 12px;
            font-size: 0.7rem;
            font-weight: 700;
            background: rgba(0, 242, 255, 0.1);
            color: var(--cyber-blue);
            border: 1px solid rgba(0, 242, 255, 0.2);
        }

        .client-avatar {
            width: 35px;
            height: 35px;
            border-radius: 10px;
            background: linear-gradient(45deg, var(--cyber-blue), var(--electric-violet));
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: white;
            font-size: 0.8rem;
        }
    </style>
</head>
<body>

<div class="sidebar-admin">
    <a href="dashboard.php" class="brand-logo mb-5">CENTRO<span>ARENA</span></a>
    <div class="nav flex-column">
        <a href="dashboard.php" class="nav-link active">
            <i class="bi bi-grid-1x2-fill me-3"></i> RINGKASAN
        </a>
        <a href="lapangan.php" class="nav-link">
            <i class="bi bi-dribbble me-3"></i> DAFTAR ARENA
        </a>
        <a href="konfirmasi.php" class="nav-link justify-content-between">
            <div class="d-flex align-items-center">
                <i class="bi bi-patch-check-fill me-3"></i> PERSETUJUAN
            </div>
            <span id="badge-pending" class="badge bg-danger rounded-pill" style="font-size: 0.6rem; display: <?= ($res_pending['jml'] > 0) ? 'inline-block' : 'none' ?>;">
                <?= $res_pending['jml'] ?>
            </span>
        </a>
        <a href="pengguna.php" class="nav-link">
            <i class="bi bi-people-fill me-3"></i> PENGGUNA
        </a>
        <a href="laporan.php" class="nav-link">
            <i class="bi bi-bar-chart-line-fill me-3"></i> LAPORAN
        </a>
        <div class="mt-auto mb-4">
            <hr style="border-color: rgba(255,255,255,0.05); margin: 20px 15px;">
            <a href="../logout.php" class="nav-link text-danger">
                <i class="bi bi-box-arrow-right me-3"></i> KELUAR
            </a>
        </div>
    </div>
</div>

<div class="main-content">
    <div class="row align-items-center mb-5">
        <div class="col-md-8">
            <h2 class="fw-800 text-white mb-1">PUSAT <span class="cyber-text">KONTROL</span></h2>
            <p class="text-white-50 small">Administrator Sistem: <?= $_SESSION['nama'] ?></p>
        </div>
        <div class="col-md-4 text-end">
            <div class="btn btn-outline-info rounded-pill px-4 border-secondary text-white small">
                <i class="bi bi-clock-history cyber-text me-2"></i> 
                <span><?= date('H:i') ?> • <?= date('d M Y') ?></span>
            </div>
        </div>
    </div>

    <div class="row mb-5 g-4">
        <div class="col-md-4">
            <div class="card-stat">
                <div class="d-flex justify-content-between">
                    <div>
                        <small class="text-white-50 fw-bold text-uppercase">Pendapatan Hari Ini</small>
                        <h3 class="mt-2 fw-bold">Rp <?= number_format($res_hari['total'] ?? 0, 0, ',', '.') ?></h3>
                    </div>
                    <div class="fs-1 cyber-text opacity-50"><i class="bi bi-lightning-charge"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-stat">
                <div class="d-flex justify-content-between">
                    <div>
                        <small class="text-white-50 fw-bold text-uppercase">Target Bulanan</small>
                        <h3 class="mt-2 fw-bold">Rp <?= number_format($res_bulan['total'] ?? 0, 0, ',', '.') ?></h3>
                    </div>
                    <div class="fs-1 text-info opacity-50"><i class="bi bi-cpu"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-stat">
                <div class="d-flex justify-content-between">
                    <div>
                        <small class="text-white-50 fw-bold text-uppercase">Total Aset Bersih</small>
                        <h3 class="mt-2 fw-bold">Rp <?= number_format($res_total['total'] ?? 0, 0, ',', '.') ?></h3>
                    </div>
                    <div class="fs-1 text-primary opacity-50"><i class="bi bi-database-check"></i></div>
                </div>
            </div>
        </div>
    </div>

    <div class="chart-card p-4 mb-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h6 class="fw-bold cyber-text text-uppercase m-0" style="font-size: 0.8rem; letter-spacing: 2px;">Analitik Data (7 Hari Terakhir)</h6>
            <span class="badge badge-cyber">Data Real-time</span>
        </div>
        <canvas id="revenueChart" style="max-height: 280px;"></canvas>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="d-flex align-items-center mb-4">
                <div class="p-2 bg-info bg-opacity-10 rounded-3 me-3"><i class="bi bi-activity cyber-text"></i></div>
                <h5 class="fw-bold m-0 text-white">TRANSAKSI TERBARU</h5>
            </div>
            <div class="table-card mb-5">
                <div class="table-responsive">
                    <table class="table table-dark table-hover mb-0 align-middle">
                        <thead>
                            <tr>
                                <th class="ps-4">PENGGUNA</th>
                                <th>LAPANGAN</th>
                                <th class="text-center">BUKTI</th>
                                <th class="text-center">STATUS</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = mysqli_fetch_assoc($query_recent)): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="client-avatar me-3"><?= substr($row['nama'], 0, 1) ?></div>
                                        <div>
                                            <div class="fw-bold text-white small"><?= htmlspecialchars($row['nama']) ?></div>
                                            <code class="cyber-text" style="font-size: 0.65rem;">#<?= $row['id_booking'] ?></code>
                                        </div>
                                    </div>
                                </td>
                                <td class="small"><?= $row['nama_lapangan'] ?></td>
                                <td class="text-center">
                                    <?php if(!empty($row['bukti_bayar'])): ?>
                                        <img src="../assets/images/<?= $row['bukti_bayar'] ?>" class="rounded-2 shadow-sm" width="30" height="30" style="object-fit: cover; border: 1px solid var(--cyber-blue);">
                                    <?php else: ?> 
                                        <i class="bi bi-x-circle text-muted"></i> 
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php 
                                        $status = strtolower($row['status']);
                                        $badge_class = 'bg-warning text-dark';
                                        if($status == 'dikonfirmasi') $badge_class = 'bg-success';
                                        if($status == 'dibatalkan' || $status == 'ditolak') $badge_class = 'bg-danger';
                                    ?>
                                    <span class="badge <?= $badge_class ?> rounded-pill" style="font-size: 0.6rem;">
                                        <?= strtoupper($row['status']) ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <h5 class="fw-bold mb-4 text-white">STATUS ARENA</h5>
            <div class="row g-3">
                <?php mysqli_data_seek($q_lapangan, 0); while($lap = mysqli_fetch_assoc($q_lapangan)): 
                    $id_lap = $lap['id_lapangan'];
                    $sql_monitor = "SELECT * FROM booking WHERE id_lapangan = '$id_lap' AND tanggal = '$tgl_sekarang' AND '$jam_sekarang' BETWEEN jam_mulai AND jam_selesai AND LOWER(status) = 'dikonfirmasi'";
                    $is_used = mysqli_num_rows(mysqli_query($conn, $sql_monitor)) > 0;
                ?>
                <div class="col-12">
                    <div class="card-stat p-3" style="background: rgba(255,255,255,0.02);">
                        <div class="d-flex align-items-center">
                            <div class="position-relative">
                                <img src="../assets/images/<?= $lap['foto']; ?>" class="rounded-3 me-3" style="width: 50px; height: 50px; object-fit: cover;">
                                <span class="position-absolute top-0 start-0 translate-middle p-1 <?= $is_used ? 'bg-danger' : 'bg-success' ?> border border-light rounded-circle"></span>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="fw-bold text-white mb-0" style="font-size: 0.8rem;"><?= $lap['nama_lapangan'] ?></h6>
                                <small class="<?= $is_used ? 'text-danger' : 'text-info' ?> fw-bold" style="font-size: 0.65rem;">
                                    <?= $is_used ? 'SEDANG DIGUNAKAN' : 'TERSEDIA' ?>
                                </small>
                            </div>
                            <a href="edit_lapangan.php?id=<?= $lap['id_lapangan'] ?>" class="btn btn-sm btn-dark border-secondary rounded-3"><i class="bi bi-gear"></i></a>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</div>

<div class="toast-container position-fixed top-0 end-0 p-3">
    <div id="bookingToast" class="toast align-items-center text-white border-0 shadow-lg" role="alert" style="background: var(--electric-violet); border-radius: 15px;">
        <div class="d-flex p-3">
            <div class="toast-body fw-bold">
                <i class="bi bi-broadcast me-2"></i> PESANAN BARU TERDETEKSI!
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    </div>
</div>

<audio id="notifSound">
    <source src="https://cdn.pixabay.com/audio/2021/08/04/audio_0625c1539c.mp3" type="audio/mpeg">
</audio>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Konfigurasi Grafik
    const ctx = document.getElementById('revenueChart').getContext('2d');
    const blueGradient = ctx.createLinearGradient(0, 0, 0, 280);
    blueGradient.addColorStop(0, 'rgba(0, 242, 255, 0.2)'); 
    blueGradient.addColorStop(1, 'rgba(0, 242, 255, 0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode($labels) ?>,
            datasets: [{
                label: 'Pendapatan (Rp)', 
                data: <?= json_encode($data_pendapatan) ?>,
                borderColor: '#00f2ff', 
                backgroundColor: blueGradient, 
                fill: true, 
                tension: 0.4, 
                borderWidth: 3, 
                pointRadius: 4, 
                pointBackgroundColor: '#00f2ff', 
                pointBorderColor: '#fff'
            }]
        },
        options: {
            responsive: true, 
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: { 
                y: { 
                    grid: { color: 'rgba(255,255,255,0.05)' }, 
                    ticks: { 
                        color: '#64748b',
                        callback: function(value) {
                            return 'Rp ' + value.toLocaleString();
                        }
                    } 
                },
                x: { grid: { display: false }, ticks: { color: '#64748b' } }
            }
        }
    });

    // Cek Pesanan Baru Real-time
    let currentPendingCount = <?= (int)$res_pending['jml'] ?>;
    function checkNewOrders() {
        fetch('get_pending_count.php')
            .then(response => response.json())
            .then(data => {
                if (parseInt(data.jml) > currentPendingCount) {
                    const toast = new bootstrap.Toast(document.getElementById('bookingToast'));
                    toast.show();
                    document.getElementById('notifSound').play().catch(() => {});
                    const badge = document.getElementById('badge-pending');
                    if(badge) {
                        badge.innerText = data.jml;
                        badge.style.display = 'inline-block';
                    }
                    currentPendingCount = parseInt(data.jml);
                }
            });
    }
    // Cek setiap 5 detik
    setInterval(checkNewOrders, 5000);
</script>
</body>
</html>