<?php
// Logika untuk menghitung antrian konfirmasi (Badge merah)
$q_pending = mysqli_query($conn, "SELECT COUNT(*) as jml FROM booking WHERE status LIKE 'menunggu%'");
$res_pending = mysqli_fetch_assoc($q_pending);
$current_page = basename($_SERVER['PHP_SELF']);
?>

<div class="sidebar-admin">
    <a href="dashboard.php" class="brand-logo mb-5">CENTRO<span>ARENA</span></a>
    <div class="nav flex-column">
        <a href="dashboard.php" class="nav-link <?= $current_page == 'dashboard.php' ? 'active' : '' ?>">
            <i class="bi bi-grid-1x2-fill me-3"></i> OVERVIEW
        </a>
        <a href="lapangan.php" class="nav-link <?= $current_page == 'lapangan.php' ? 'active' : '' ?>">
            <i class="bi bi-dribbble me-3"></i> ARENA LIST
        </a>
        <a href="konfirmasi.php" class="nav-link <?= $current_page == 'konfirmasi.php' ? 'active' : '' ?> justify-content-between">
            <div class="d-flex align-items-center">
                <i class="bi bi-patch-check-fill me-3"></i> APPROVAL
            </div>
            <?php if($res_pending['jml'] > 0): ?>
                <span class="badge bg-danger rounded-pill" style="font-size: 0.6rem;"><?= $res_pending['jml'] ?></span>
            <?php endif; ?>
        </a>

        <a href="pengguna.php" class="nav-link <?= $current_page == 'pengguna.php' || $current_page == 'edit_user.php' ? 'active' : '' ?>">
            <i class="bi bi-people-fill me-3"></i> USERS
        </a>

        <a href="laporan.php" class="nav-link <?= $current_page == 'laporan.php' ? 'active' : '' ?>">
            <i class="bi bi-bar-chart-line-fill me-3"></i> REPORTS
        </a>
        
        <div class="mt-auto mb-4">
            <hr style="border-color: rgba(255,255,255,0.05); margin: 20px 15px;">
            <a href="../logout.php" class="nav-link text-danger">
                <i class="bi bi-box-arrow-right me-3"></i> LOGOUT
            </a>
        </div>
    </div>
</div>