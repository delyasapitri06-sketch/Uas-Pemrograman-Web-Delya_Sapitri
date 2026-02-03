<?php
session_start();
require '../config/database.php'; 

// Pastikan user login & ID booking ada
if (!isset($_SESSION['id_user']) || !isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id_booking = mysqli_real_escape_string($conn, $_GET['id']);
$id_user = $_SESSION['id_user'];

// Ambil data booking & nama lapangan
$query = mysqli_query($conn, "SELECT b.*, l.nama_lapangan 
                              FROM booking b 
                              JOIN lapangan l ON b.id_lapangan = l.id_lapangan 
                              WHERE b.id_booking = '$id_booking' AND b.id_user = '$id_user'");
$data = mysqli_fetch_assoc($query);

// Jika data tidak ditemukan
if (!$data) {
    header("Location: riwayat.php");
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

    .card-bayar {
        background: #111;
        border: 1px solid #c5a059;
        border-radius: 0px; /* Sharp luxury look */
        box-shadow: 0 20px 50px rgba(0, 0, 0, 0.9);
        position: relative;
        overflow: hidden;
    }

    /* Watermark */
    .card-bayar::after {
        content: 'PAYMENT';
        position: absolute;
        bottom: -20px;
        right: -10px;
        font-size: 6rem;
        font-weight: 900;
        color: rgba(197, 160, 89, 0.03);
        z-index: 0;
    }

    .rekening-box {
        background: #0a0a0a;
        border: 1px solid #222;
        border-top: 3px solid #c5a059;
        padding: 30px;
        position: relative;
        z-index: 1;
    }

    .btn-gold-action {
        background: #c5a059;
        color: #000 !important;
        border: none;
        border-radius: 0px;
        font-weight: 800;
        padding: 18px;
        transition: 0.4s;
        text-transform: uppercase;
        letter-spacing: 2px;
    }

    .btn-gold-action:hover {
        background: #e4be77;
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(197, 160, 89, 0.3);
    }

    .label-gold { 
        color: #c5a059; 
        font-weight: 800; 
        font-size: 0.7rem; 
        letter-spacing: 2px;
        text-transform: uppercase;
    }

    .form-control-luxury {
        background: #161616;
        border: 1px solid #333;
        color: #fff;
        border-radius: 0px;
        padding: 12px;
    }

    .form-control-luxury:focus {
        background: #1a1a1a;
        border-color: #c5a059;
        box-shadow: none;
        color: #fff;
    }

    .booking-id-badge {
        background: rgba(197, 160, 89, 0.1);
        color: #c5a059;
        border: 1px solid #c5a059;
        padding: 5px 15px;
        font-size: 0.8rem;
        font-weight: 700;
        letter-spacing: 1px;
    }
</style>

<div class="container mt-5 pt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-5 col-md-8 animate__animated animate__fadeIn">
            <div class="card-bayar p-4 p-md-5">
                
                <div class="text-center mb-5">
                    <span class="booking-id-badge">
                        REF: <?= $data['kode_booking']; ?>
                    </span>
                    <h5 class="text-white-50 mt-4 mb-1 small text-uppercase" style="letter-spacing: 2px;">Total Bill</h5>
                    <h1 class="text-white fw-900 display-5">Rp <?= number_format($data['total_harga'], 0, ',', '.'); ?></h1>
                    <p class="text-gold small mb-0"><?= $data['nama_lapangan']; ?></p>
                </div>

                <div class="rekening-box mb-4">
                    <div class="text-center">
                        <p class="label-gold mb-2">Transfer Destination</p>
                        <h5 class="text-white fw-bold mb-0">BANK MANDIRI</h5>
                        <h2 class="text-white fw-900 my-2" style="letter-spacing: 3px;">123 000 456 789</h2>
                        <p class="text-white-50 small mb-0">A/N <span class="text-white">Centro SPORT ARENA</span></p>
                    </div>

                    <hr class="border-secondary opacity-25 my-4">

                    <p class="label-gold mb-3 text-center">Upload Proof of Payment</p>
                    <form action="proses_bukti.php" method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="id_booking" value="<?= $id_booking ?>">
                        <input type="hidden" name="kode_booking" value="<?= $data['kode_booking'] ?>">
                        
                        <div class="mb-4">
                            <label class="text-white-50 small mb-2">Select Image (JPG/PNG):</label>
                            <input type="file" name="bukti_transfer" class="form-control form-control-luxury" required accept="image/*">
                        </div>
                        
                        <button type="submit" name="submit_bukti" class="btn-gold-action w-100">
                            <i class="bi bi-shield-lock-fill me-2"></i>SUBMIT PAYMENT
                        </button>
                    </form>
                </div>

                <div class="text-center mt-2 position-relative" style="z-index: 1;">
                    <a href="riwayat.php" class="text-white-50 text-decoration-none small text-uppercase" style="letter-spacing: 1px;">
                        <i class="bi bi-arrow-left me-1"></i> Back to History
                    </a>
                </div>
            </div>

            <div class="text-center mt-4">
                <p class="text-white-50 small">
                    <i class="bi bi-info-circle me-1 text-gold"></i> 
                    Your booking will be verified by our admin shortly.
                </p>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>