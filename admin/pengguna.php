<?php 
session_start();
require '../config/database.php';

// 1. PROTEKSI ADMIN
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

// 2. LOGIKA HAPUS USER
if (isset($_GET['hapus'])) {
    $id_user = $_GET['hapus'];
    // Cegah admin menghapus dirinya sendiri
    if ($id_user == $_SESSION['id_user']) {
        echo "<script>alert('Anda tidak bisa menghapus akun sendiri!'); window.location='pengguna.php';</script>";
    } else {
        mysqli_query($conn, "DELETE FROM users WHERE id_user = '$id_user'");
        echo "<script>alert('User berhasil dihapus!'); window.location='pengguna.php';</script>";
    }
}

// 3. QUERY DATA USER
$query = mysqli_query($conn, "SELECT * FROM users ORDER BY role ASC, nama ASC");

// Statistik Ringkas
$res_admin = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as jml FROM users WHERE role = 'admin'"));
$res_user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as jml FROM users WHERE role = 'user'"));
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management | Centro Arena</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --cyber-blue: #00f2ff; --electric-violet: #7000ff; --deep-space: #060912; --card-bg: #0f172a; --neon-border: rgba(0, 242, 255, 0.15); }
        body { background-color: var(--deep-space); color: #f1f5f9; font-family: 'Plus Jakarta Sans', sans-serif; }
        .sidebar-admin { background: var(--card-bg); min-height: 100vh; border-right: 1px solid var(--neon-border); position: fixed; width: 260px; z-index: 100; padding-top: 2rem; }
        .brand-logo { font-weight: 800; color: #fff; padding: 10px 25px; display: block; font-size: 1.5rem; text-decoration: none; }
        .brand-logo span { background: linear-gradient(to right, var(--cyber-blue), var(--electric-violet)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .nav-link { color: #94a3b8 !important; transition: 0.3s all; padding: 12px 25px; margin: 4px 15px; border-radius: 12px; display: flex; align-items: center; font-weight: 500; text-decoration: none; }
        .nav-link:hover { color: var(--cyber-blue) !important; background: rgba(0, 242, 255, 0.05); }
        .nav-link.active { color: #fff !important; background: linear-gradient(45deg, rgba(0, 242, 255, 0.2), transparent); border-left: 4px solid var(--cyber-blue); }
        .main-content { margin-left: 260px; padding: 40px; }
        .table-card { background: var(--card-bg); border-radius: 24px; border: 1px solid var(--neon-border); overflow: hidden; }
        .table thead th { background: rgba(255,255,255,0.02); border: none; padding: 20px; color: #94a3b8; font-size: 0.75rem; text-transform: uppercase; }
        .table tbody td { padding: 20px; border-color: rgba(255,255,255,0.05); vertical-align: middle; }
        .avatar-circle { width: 40px; height: 40px; background: linear-gradient(45deg, var(--cyber-blue), var(--electric-violet)); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; color: white; }
    </style>
</head>
<body>

<div class="sidebar-admin">
    <a href="dashboard.php" class="brand-logo mb-5">CENTRO<span>ARENA</span></a>
    <div class="nav flex-column">
        <a href="dashboard.php" class="nav-link"><i class="bi bi-grid-1x2-fill me-3"></i> OVERVIEW</a>
        <a href="lapangan.php" class="nav-link"><i class="bi bi-dribbble me-3"></i> ARENA LIST</a>
        <a href="konfirmasi.php" class="nav-link"><i class="bi bi-patch-check-fill me-3"></i> APPROVAL</a>
        <a href="pengguna.php" class="nav-link active"><i class="bi bi-people-fill me-3"></i> USERS</a>
        <a href="laporan.php" class="nav-link"><i class="bi bi-bar-chart-line-fill me-3"></i> REPORTS</a>
        <div class="mt-auto mb-4">
            <a href="../logout.php" class="nav-link text-danger"><i class="bi bi-box-arrow-right me-3"></i> LOGOUT</a>
        </div>
    </div>
</div>

<div class="main-content">
    <div class="mb-5">
        <h2 class="fw-800 text-white mb-1">USER <span class="text-info">MANAGEMENT</span></h2>
        <p class="text-white-50 small">Control access and manage registered athlete accounts.</p>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="p-4 rounded-4 bg-primary bg-opacity-10 border border-primary border-opacity-20 text-center">
                <div class="text-primary small fw-bold mb-1">TOTAL ADMIN</div>
                <h3 class="fw-800 m-0"><?= $res_admin['jml'] ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="p-4 rounded-4 bg-info bg-opacity-10 border border-info border-opacity-20 text-center">
                <div class="text-info small fw-bold mb-1">TOTAL USERS</div>
                <h3 class="fw-800 m-0"><?= $res_user['jml'] ?></h3>
            </div>
        </div>
    </div>

    <div class="table-card">
        <div class="table-responsive">
            <table class="table table-dark table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Profile</th>
                        <th>Email Address</th>
                        <th>Access Level</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($user = mysqli_fetch_assoc($query)): ?>
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-circle"><?= substr($user['nama'], 0, 1) ?></div>
                                <div class="fw-bold"><?= htmlspecialchars($user['nama']) ?></div>
                            </div>
                        </td>
                        <td class="text-white-50"><?= $user['email'] ?></td>
                        <td>
                            <span class="badge <?= $user['role'] == 'admin' ? 'bg-danger' : 'bg-info bg-opacity-10 text-info border border-info border-opacity-25' ?> px-3 py-2 text-uppercase" style="font-size: 0.65rem;">
                                <?= $user['role'] ?>
                            </span>
                        </td>
                        <td class="text-center">
                            <a href="edit_user.php?id=<?= $user['id_user'] ?>" class="btn btn-sm btn-outline-info rounded-pill px-3 me-2"><i class="bi bi-pencil-square"></i></a>
                            <a href="pengguna.php?hapus=<?= $user['id_user'] ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Hapus user ini?')"><i class="bi bi-trash3"></i></a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>