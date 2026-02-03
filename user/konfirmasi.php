<?php
session_start();
require '../config/database.php'; 

if (!isset($_SESSION['id_user'])) {
    header("Location: ../login.php");
    exit();
}

$id_lapangan = isset($_GET['id']) ? $_GET['id'] : 0;
$jam_kode = isset($_GET['jam']) ? $_GET['jam'] : '';
$tgl_pilih = isset($_GET['tgl']) ? $_GET['tgl'] : '';

$query_lap = mysqli_query($conn, "SELECT * FROM lapangan WHERE id_lapangan = '$id_lapangan'");
$lap = mysqli_fetch_assoc($query_lap);

if (!$lap || empty($jam_kode) || empty($tgl_pilih)) {
    echo "<script>alert('Data tidak valid!'); window.location='../index.php';</script>";
    exit();
}

include '../includes/header.php';
?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;700;900&display=swap');

    body {
        background-color: #050505;
        font-family: 'Outfit', sans-serif;
        color: #e0e0e0;
    }

    /* Card Luxury Style */
    .card-konfirmasi {
        background: #111;
        border: 1px solid #c5a059; /* Gold Border */
        border-radius: 0px; /* Sharp look consistent with home */
        position: relative;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.8);
    }

    /* Watermark/Background Accent */
    .card-konfirmasi::before {
        content: 'CENTRO';
        position: absolute;
        top: -20px;
        right: -20px;
        font-size: 8rem;
        font-weight: 900;
        color: rgba(197, 160, 89, 0.03);
        z-index: 0;
        pointer-events: none;
    }

    .img-confirm-full {
        width: 100%;
        height: 180px;
        object-fit: cover;
        border: 1px solid #333;
        filter: grayscale(0.5);
        transition: 0.5s;
    }
    .card-konfirmasi:hover .img-confirm-full {
        filter: grayscale(0);
    }

    .info-item {
        background: #161616;
        padding: 20px;
        margin-bottom: 15px;
        border-left: 3px solid #c5a059; /* Gold accent line */
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: relative;
        z-index: 1;
    }

    .label-kecil {
        color: #c5a059; /* Gold */
        font-size: 0.65rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 2px;
        display: block;
        margin-bottom: 5px;
    }

    /* Gold Button */
    .btn-gold {
        background: #c5a059;
        color: #000;
        border: none;
        border-radius: 0px;
        font-weight: 800;
        padding: 18px;
        transition: 0.4s;
        text-transform: uppercase;
        letter-spacing: 2px;
    }

    .btn-gold:hover {
        background: #e4be77;
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(197, 160, 89, 0.3);
        color: #000;
    }

    .text-putih { color: #ffffff; font-weight: 700; margin: 0; font-size: 1.1rem; }
    
    .divider-dashed {
        border-top: 1px dashed #333;
        margin: 25px 0;
    }
</style>

<div class="container mt-5 pt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-md-8 animate__animated animate__fadeIn">
            
            <div class="card-konfirmasi p-4 p-md-5">
                <div class="text-center mb-4 position-relative" style="z-index: 1;">
                    <h6 class="text-gold mb-1" style="letter-spacing: 4px; color: #c5a059;">RESERVATION SLIP</h6>
                    <h3 class="text-white fw-900 mb-4" style="letter-spacing: 1px;">CHECKOUT DETAILS</h3>
                    <img src="../assets/images/<?= $lap['foto']; ?>" class="img-confirm-full shadow-lg">
                    <h4 class="text-white fw-bold mt-4 text-uppercase" style="letter-spacing: 2px;"><?= $lap['nama_lapangan']; ?></h4>
                </div>

                <div class="divider-dashed"></div>

                <div class="info-item">
                    <div>
                        <span class="label-kecil">Match Date</span>
                        <p class="text-putih"><?= date('D, d M Y', strtotime($tgl_pilih)); ?></p>
                    </div>
                    <i class="bi bi-calendar3 text-white-50 fs-5"></i>
                </div>

                <div class="info-item">
                    <div>
                        <span class="label-kecil">Kick Off Time</span>
                        <p class="text-putih"><?= $jam_kode ?>:00 WIB</p>
                    </div>
                    <i class="bi bi-clock-history text-white-50 fs-5"></i>
                </div>

                <div class="info-item" style="background: rgba(197, 160, 89, 0.05);">
                    <div>
                        <span class="label-kecil">Total Investment</span>
                        <h3 class="text-white fw-900 m-0">Rp <?= number_format($lap['harga_per_jam'], 0, ',', '.'); ?></h3>
                    </div>
                    <i class="bi bi-award text-gold fs-3" style="color: #c5a059;"></i>
                </div>

                <form action="proses_booking.php" method="POST" class="mt-4 position-relative" style="z-index: 1;">
                    <input type="hidden" name="id_lapangan" value="<?= $id_lapangan ?>">
                    <input type="hidden" name="tanggal" value="<?= $tgl_pilih ?>">
                    <input type="hidden" name="jam_mulai" value="<?= $jam_kode ?>">
                    <input type="hidden" name="total_harga" value="<?= $lap['harga_per_jam'] ?>">

                    <div class="d-grid gap-3">
                        <button type="submit" name="submit_booking" class="btn btn-gold">
                            CONFIRM RESERVATION
                        </button>
                        <a href="booking.php?id=<?= $id_lapangan ?>&tgl=<?= $tgl_pilih ?>" 
                           class="btn btn-link text-white-50 text-decoration-none small text-uppercase" style="letter-spacing: 1px; font-size: 0.75rem;">
                           <i class="bi bi-arrow-left me-2"></i>Change Schedule
                        </a>
                    </div>
                </form>
            </div>

            <div class="text-center mt-4">
                <p class="text-white-50 small mb-0" style="letter-spacing: 1px;">
                    Please proceed to payment after confirmation.<br>
                    <span class="text-gold">Centro Sport Center &copy; 2026</span>
                </p>
            </div>

        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>