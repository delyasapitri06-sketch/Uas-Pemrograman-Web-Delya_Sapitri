<?php 
session_start();
require '../config/database.php';

// 1. PROTEKSI ADMIN
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

// --- LOGIKA DATA (TETAP SAMA) ---
$filter_tgl = isset($_GET['tgl']) ? $_GET['tgl'] : '';
$filter_bln = isset($_GET['bln']) ? $_GET['bln'] : '';
$filter_thn = isset($_GET['thn']) ? $_GET['thn'] : '';

$where_clause = "WHERE b.status = 'dikonfirmasi'";

if (!empty($filter_tgl)) {
    $where_clause .= " AND b.tanggal = '$filter_tgl'";
} elseif (!empty($filter_bln) && !empty($filter_thn)) {
    $where_clause .= " AND MONTH(b.tanggal) = '$filter_bln' AND YEAR(b.tanggal) = '$filter_thn'";
} elseif (!empty($filter_thn)) {
    $where_clause .= " AND YEAR(b.tanggal) = '$filter_thn'";
}

$total_pendapatan = mysqli_query($conn, "SELECT SUM(total_harga) as total FROM booking b $where_clause");
$rekap = mysqli_fetch_assoc($total_pendapatan);

$query = mysqli_query($conn, "SELECT b.*, u.nama, l.nama_lapangan 
                              FROM booking b 
                              LEFT JOIN users u ON b.id_user = u.id_user 
                              LEFT JOIN lapangan l ON b.id_lapangan = l.id_lapangan 
                              $where_clause
                              ORDER BY b.tanggal DESC, b.jam_mulai DESC");

$q_pending = mysqli_query($conn, "SELECT COUNT(*) as jml FROM booking WHERE status = 'menunggu' OR status = 'menunggu_konfirmasi'");
$res_pending = mysqli_fetch_assoc($q_pending);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Keuangan | Centro Arena</title>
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
            background: var(--card-bg); min-height: 100vh; border-right: 1px solid var(--neon-border); 
            position: fixed; width: 260px; z-index: 100; padding-top: 2rem;
        }
        .brand-logo { font-weight: 800; color: #fff; padding: 10px 25px; display: block; font-size: 1.5rem; text-decoration: none; }
        .brand-logo span { background: linear-gradient(to right, var(--cyber-blue), var(--electric-violet)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }

        .nav-link { 
            color: #94a3b8 !important; transition: 0.3s all; padding: 12px 25px; margin: 4px 15px; border-radius: 12px; display: flex; align-items: center; font-weight: 500; text-decoration: none;
        }
        .nav-link:hover { color: var(--cyber-blue) !important; background: rgba(0, 242, 255, 0.05); }
        .nav-link.active { 
            color: #fff !important; background: linear-gradient(45deg, rgba(0, 242, 255, 0.2), transparent); border-left: 4px solid var(--cyber-blue);
        }

        .main-content { margin-left: 260px; padding: 40px; animation: fadeIn 0.8s ease-out; }

        /* CARDS & WIDGETS */
        .card-stat { 
            background: var(--card-bg); border-radius: 24px; border: 1px solid var(--neon-border); 
            position: relative; overflow: hidden; height: 100%; transition: 0.4s;
        }
        .card-stat:hover { transform: translateY(-5px); border-color: var(--cyber-blue); box-shadow: 0 10px 30px rgba(0, 242, 255, 0.1); }
        .icon-bg { position: absolute; right: -10px; bottom: -10px; font-size: 5rem; opacity: 0.05; color: #fff; }

        .filter-card { background: var(--card-bg); border: 1px solid var(--neon-border); border-radius: 24px; }
        
        .form-control-custom { 
            background: rgba(0,0,0,0.2) !important; border: 1px solid rgba(255,255,255,0.1) !important; 
            color: white !important; border-radius: 12px; padding: 12px;
        }
        .form-control-custom:focus { border-color: var(--cyber-blue) !important; box-shadow: 0 0 10px rgba(0,242,255,0.1); }

        /* TABLE */
        .table-card { background: var(--card-bg); border-radius: 24px; border: 1px solid var(--neon-border); overflow: hidden; }
        .table thead th { background: rgba(255,255,255,0.02); border: none; padding: 20px; color: #94a3b8; font-size: 0.75rem; letter-spacing: 1px; }
        .table tbody td { padding: 20px; border-color: rgba(255,255,255,0.05); vertical-align: middle; }

        .btn-cyber { background: linear-gradient(45deg, var(--cyber-blue), var(--electric-violet)); border: none; color: white; font-weight: 700; border-radius: 12px; }
        .btn-cyber:hover { opacity: 0.9; transform: scale(1.02); color: white; }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }

        @media print { 
            .sidebar-admin, .no-print, .filter-card, .btn-cyber { display: none !important; } 
            .main-content { margin: 0; padding: 20px; width: 100%; }
            body { background: white; color: black; }
            .table-card { border: 1px solid #ddd; }
            .table { color: black !important; }
            .text-info { color: #008fa0 !important; }
        }
    </style>
</head>
<body>

<div class="sidebar-admin no-print">
    <a href="dashboard.php" class="brand-logo mb-5">CENTRO<span>ARENA</span></a>
    <div class="nav flex-column">
        <a href="dashboard.php" class="nav-link"><i class="bi bi-grid-1x2-fill me-3"></i> RINGKASAN</a>
        <a href="lapangan.php" class="nav-link"><i class="bi bi-dribbble me-3"></i> DAFTAR ARENA</a>
        <a href="konfirmasi.php" class="nav-link justify-content-between">
            <div class="d-flex align-items-center"><i class="bi bi-patch-check-fill me-3"></i> PERSETUJUAN</div>
            <?php if($res_pending['jml'] > 0): ?>
                <span class="badge bg-danger rounded-pill" style="font-size: 0.6rem;"><?= $res_pending['jml'] ?></span>
            <?php endif; ?>
        </a>
        <a href="laporan.php" class="nav-link active"><i class="bi bi-bar-chart-line-fill me-3"></i> LAPORAN</a>
        <div class="mt-auto mb-4">
            <hr style="border-color: rgba(255,255,255,0.05); margin: 20px 15px;">
            <a href="../logout.php" class="nav-link text-danger"><i class="bi bi-box-arrow-right me-3"></i> KELUAR</a>
        </div>
    </div>
</div>

<div class="main-content">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-800 text-white mb-1">ANALISIS <span class="text-info">PENDAPATAN</span></h2>
            <p class="text-white-50 small">Pantau dan lacak performa finansial arena Anda secara *real-time*.</p>
        </div>
        <div class="d-flex gap-2 no-print">
            <a href="export_excel.php?tgl=<?= $filter_tgl ?>&bln=<?= $filter_bln ?>&thn=<?= $filter_thn ?>" class="btn btn-success btn-sm px-4 py-2 rounded-pill fw-bold border-0 shadow-sm">
                <i class="bi bi-file-earmark-excel-fill me-2"></i> EKSPOR EXCEL
            </a>
            <button onclick="window.print()" class="btn btn-outline-info btn-sm px-4 py-2 rounded-pill fw-bold shadow-sm">
                <i class="bi bi-printer-fill me-2"></i> CETAK LAPORAN
            </button>
        </div>
    </div>

    <div class="filter-card p-4 mb-5 no-print shadow-lg">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="small fw-bold text-white-50 mb-2">FILTER HARIAN</label>
                <input type="date" name="tgl" class="form-control form-control-custom" value="<?= $filter_tgl ?>">
            </div>
            <div class="col-md-3">
                <label class="small fw-bold text-white-50 mb-2">FILTER BULANAN</label>
                <select name="bln" class="form-select form-control-custom">
                    <option value="">Semua Bulan</option>
                    <?php 
                    $bulan = ["Januari","Februari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember"];
                    for($i=1; $i<=12; $i++) {
                        $selected = ($filter_bln == $i) ? 'selected' : '';
                        echo "<option value='$i' $selected>".$bulan[$i-1]."</option>";
                    }
                    ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="small fw-bold text-white-50 mb-2">TAHUN</label>
                <input type="number" name="thn" class="form-control form-control-custom" placeholder="2026" value="<?= $filter_thn ? $filter_thn : date('Y') ?>">
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-cyber w-100 py-2">TERAPKAN FILTER</button>
                <a href="laporan.php" class="btn btn-outline-secondary w-50 py-2 rounded-pill fw-bold border-1 border-white border-opacity-10 text-white-50">RESET</a>
            </div>
        </form>
    </div>

    <div class="row mb-5 g-4">
        <div class="col-md-6">
            <div class="card-stat p-4">
                <div class="text-info small fw-bold text-uppercase mb-2" style="letter-spacing: 1px;">TOTAL PENDAPATAN</div>
                <h2 class="fw-800 text-white m-0">IDR <?= number_format($rekap['total'] ?? 0, 0, ',', '.'); ?></h2>
                <i class="bi bi-bank icon-bg"></i>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card-stat p-4">
                <div class="text-white-50 small fw-bold text-uppercase mb-2" style="letter-spacing: 1px;">TRANSAKSI SELESAI</div>
                <h2 class="fw-800 text-white m-0"><?= mysqli_num_rows($query); ?> <span class="fs-5 fw-normal text-white-50">Invoice</span></h2>
                <i class="bi bi-check-all icon-bg text-info"></i>
            </div>
        </div>
    </div>

    <div class="table-card shadow-lg">
        <div class="table-responsive">
            <table class="table table-dark table-hover mb-0 align-middle">
                <thead>
                    <tr>
                        <th class="ps-4">#</th>
                        <th>PELANGGAN & INVOICE</th>
                        <th>FASILITAS</th>
                        <th>JADWAL</th>
                        <th class="text-end pe-4">PENDAPATAN BERSIH</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($query) > 0): $no=1; ?>
                        <?php while($row = mysqli_fetch_assoc($query)): ?>
                        <tr>
                            <td class="ps-4 text-white-50"><?= $no++; ?></td>
                            <td>
                                <div class="fw-bold text-white"><?= htmlspecialchars($row['nama'] ?? 'Tamu'); ?></div>
                                <code class="text-info" style="font-size: 0.75rem;">REF: <?= $row['kode_booking']; ?></code>
                            </td>
                            <td>
                                <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 px-3">
                                    <?= $row['nama_lapangan']; ?>
                                </span>
                            </td>
                            <td>
                                <div class="small text-white fw-600"><?= date('d M Y', strtotime($row['tanggal'])); ?></div>
                                <div class="text-white-50" style="font-size: 0.8rem;"><i class="bi bi-clock me-1"></i><?= $row['jam_mulai']; ?>:00 WIB</div>
                            </td>
                            <td class="text-end pe-4 fw-800 text-info">IDR <?= number_format($row['total_harga'], 0, ',', '.'); ?></td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center py-5 text-white-50 italic">Tidak ada data keuangan yang ditemukan untuk periode ini.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>