<?php 
session_start();
require '../config/database.php';

// 1. PROTEKSI ADMIN
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

// Ambil jumlah pending untuk badge lonceng di sidebar
$q_pending = mysqli_query($conn, "SELECT COUNT(*) as jml FROM booking WHERE status = 'menunggu' OR status = 'menunggu_konfirmasi'");
$res_pending = mysqli_fetch_assoc($q_pending);

// 2. LOGIKA TAMBAH
if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_lapangan']);
    $jenis = $_POST['jenis'];
    $harga = $_POST['harga'];
    $newName = "lapangan_" . time() . "." . pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
    if (move_uploaded_file($_FILES['foto']['tmp_name'], "../assets/images/" . $newName)) {
        mysqli_query($conn, "INSERT INTO lapangan (nama_lapangan, jenis, harga_per_jam, foto) VALUES ('$nama', '$jenis', '$harga', '$newName')");
        echo "<script>alert('Arena Berhasil Ditambahkan!'); window.location='lapangan.php';</script>";
    }
}

// 3. LOGIKA HAPUS
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT foto FROM lapangan WHERE id_lapangan = '$id'"));
    if ($data['foto'] && file_exists("../assets/images/" . $data['foto'])) { 
        unlink("../assets/images/" . $data['foto']); 
    }
    mysqli_query($conn, "DELETE FROM lapangan WHERE id_lapangan = '$id'");
    echo "<script>alert('Arena Berhasil Dihapus!'); window.location='lapangan.php';</script>";
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Arena | Centro Arena</title>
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

        /* SIDEBAR CONSISTENCY */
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
            color: #94a3b8 !important; transition: 0.3s all cubic-bezier(0.4, 0, 0.2, 1); padding: 12px 25px; margin: 4px 15px; border-radius: 12px; display: flex; align-items: center; font-weight: 500; text-decoration: none;
        }
        
        .nav-link:hover { color: var(--cyber-blue) !important; background: rgba(0, 242, 255, 0.05); }
        .nav-link.active { 
            color: #fff !important; background: linear-gradient(45deg, rgba(0, 242, 255, 0.2), transparent); border-left: 4px solid var(--cyber-blue);
        }

        .main-content { margin-left: 260px; padding: 40px; animation: fadeIn 0.8s ease-out; }

        /* LIST CARD STYLE */
        .list-row { 
            background: var(--card-bg); border: 1px solid var(--neon-border); border-radius: 20px; margin-bottom: 15px; padding: 20px 25px; display: flex; align-items: center; transition: 0.4s ease;
        }
        .list-row:hover { 
            border-color: var(--cyber-blue); transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0, 242, 255, 0.1); 
        }

        .img-list { 
            width: 100px; height: 70px; object-fit: cover; border-radius: 12px; margin-right: 25px; border: 1px solid rgba(255,255,255,0.1); 
        }
        
        .info-name { flex: 2; }
        .info-price { flex: 1; text-align: right; margin-right: 40px; }
        .price-tag { color: var(--cyber-blue); font-weight: 800; font-size: 1.2rem; }

        .btn-action { 
            width: 45px; height: 45px; display: inline-flex; align-items: center; justify-content: center;
            border-radius: 12px; transition: 0.3s; background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.1); color: white; margin-left: 10px;
        }
        .btn-edit:hover { color: var(--cyber-blue); border-color: var(--cyber-blue); background: rgba(0, 242, 255, 0.1); }
        .btn-del:hover { color: #ff4d4d; border-color: #ff4d4d; background: rgba(255, 77, 77, 0.1); }

        /* MODAL & FORM */
        .modal-content { background: var(--card-bg); border: 1px solid var(--neon-border); color: white; border-radius: 28px; box-shadow: 0 0 50px rgba(0,0,0,0.5); }
        .form-control, .form-select { 
            background: rgba(0,0,0,0.2) !important; border: 1px solid rgba(255,255,255,0.1) !important; color: white !important; border-radius: 12px; padding: 12px 15px; 
        }
        .form-control:focus { border-color: var(--cyber-blue) !important; box-shadow: 0 0 10px rgba(0, 242, 255, 0.2); }

        .btn-cyber {
            background: linear-gradient(45deg, var(--cyber-blue), var(--electric-violet)); border: none; color: white; font-weight: 700;
        }
        .btn-cyber:hover { opacity: 0.9; color: white; transform: scale(1.02); }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

<div class="sidebar-admin">
    <a href="dashboard.php" class="brand-logo mb-5">CENTRO<span>ARENA</span></a>
    <div class="nav flex-column">
        <a href="dashboard.php" class="nav-link">
            <i class="bi bi-grid-1x2-fill me-3"></i> RINGKASAN
        </a>
        <a href="lapangan.php" class="nav-link active">
            <i class="bi bi-dribbble me-3"></i> DAFTAR ARENA
        </a>
        <a href="konfirmasi.php" class="nav-link justify-content-between">
            <div class="d-flex align-items-center">
                <i class="bi bi-patch-check-fill me-3"></i> PERSETUJUAN
            </div>
            <span class="badge bg-danger rounded-pill" style="font-size: 0.6rem; display: <?= ($res_pending['jml'] > 0) ? 'inline-block' : 'none' ?>;">
                <?= $res_pending['jml'] ?>
            </span>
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
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-800 text-white mb-1">KATALOG <span class="text-info">ARENA</span></h2>
            <p class="text-white-50 small">Kelola data fasilitas dan strategi harga Anda.</p>
        </div>
        <button class="btn btn-cyber px-4 py-2 rounded-pill shadow-lg" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-circle-fill me-2"></i> TAMBAH ARENA BARU
        </button>
    </div>

    <div class="list-container">
        <?php
        $query = mysqli_query($conn, "SELECT * FROM lapangan ORDER BY id_lapangan DESC");
        while($row = mysqli_fetch_assoc($query)):
        ?>
        <div class="list-row">
            <img src="../assets/images/<?= $row['foto']; ?>" class="img-list">
            
            <div class="info-name">
                <div class="fw-bold text-white fs-5 mb-1"><?= $row['nama_lapangan']; ?></div>
                <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25 text-uppercase" style="font-size: 0.6rem; letter-spacing: 1.5px;">
                    <i class="bi bi-tag-fill me-1"></i> <?= $row['jenis']; ?>
                </span>
            </div>

            <div class="info-price">
                <div class="small text-white-50 mb-0">Harga per jam</div>
                <div class="price-tag">IDR <?= number_format($row['harga_per_jam'], 0, ',', '.'); ?></div>
            </div>

            <div class="actions">
                <a href="edit_lapangan.php?id=<?= $row['id_lapangan']; ?>" class="btn-action btn-edit" title="Edit Arena">
                    <i class="bi bi-pencil-square"></i>
                </a>
                <a href="?hapus=<?= $row['id_lapangan']; ?>" class="btn-action btn-del" title="Hapus Arena" onclick="return confirm('Hapus lapangan ini?')">
                    <i class="bi bi-trash3-fill"></i>
                </a>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="modal-header border-0 p-4 pb-0">
                    <h5 class="fw-800 m-0"><i class="bi bi-plus-circle cyber-text me-2"></i> Registrasi Arena Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="small fw-bold text-white-50 mb-2">NAMA ARENA</label>
                        <input type="text" name="nama_lapangan" class="form-control" placeholder="Contoh: Lapangan Utama A" required>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold text-white-50 mb-2">KATEGORI</label>
                        <select name="jenis" class="form-select">
                            <option value="futsal">Futsal</option>
                            <option value="badminton">Badminton</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold text-white-50 mb-2">HARGA PER JAM (IDR)</label>
                        <input type="number" name="harga" class="form-control" placeholder="0" required>
                    </div>
                    <div class="mb-4">
                        <label class="small fw-bold text-white-50 mb-2">FOTO PRATINJAU</label>
                        <input type="file" name="foto" class="form-control" accept="image/*" required>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" name="tambah" class="btn btn-cyber py-3 rounded-pill shadow-lg">INISIALISASI ARENA</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>