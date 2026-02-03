<?php
session_start();
// SET ZONA WAKTU INDONESIA
date_default_timezone_set('Asia/Jakarta'); 

require '../config/database.php';

$id_lapangan = isset($_GET['id']) ? $_GET['id'] : 0;
$tgl_pilih = isset($_GET['tgl']) ? $_GET['tgl'] : date('Y-m-d');
$hari_ini = date('Y-m-d');
$waktu_sekarang = date('H:i'); 

$query_lap = mysqli_query($conn, "SELECT * FROM lapangan WHERE id_lapangan = '$id_lapangan'");
$lap = mysqli_fetch_assoc($query_lap);

if (!$lap) { header("Location: ../index.php"); exit(); }

$is_logged_in = isset($_SESSION['id_user']);
include '../includes/header.php';
?>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;700;900&display=swap');

    body {
        background-color: #050505;
        font-family: 'Outfit', sans-serif;
        color: #e0e0e0;
    }

    /* Kalender Picker Styling */
    input[type="date"]::-webkit-calendar-picker-indicator {
        filter: invert(70%) sepia(20%) saturate(1000%) hue-rotate(10deg) brightness(90%) contrast(90%);
        cursor: pointer;
    }

    /* Slot Jam Styling */
    .slot-jam { 
        border: 1px solid #222; 
        background: #111; 
        border-radius: 4px; /* Sharp luxury look */
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); 
        position: relative;
        overflow: hidden;
    }

    /* Available Slot (Gold Theme) */
    .slot-available { border-color: #c5a059; cursor: pointer; }
    .slot-available::after {
        content: '';
        position: absolute;
        top: 0; left: -100%;
        width: 100%; height: 100%;
        background: linear-gradient(90deg, transparent, rgba(197, 160, 89, 0.2), transparent);
        transition: 0.5s;
    }
    .slot-available:hover::after { left: 100%; }
    .slot-available:hover { 
        background: #c5a059 !important; 
        transform: translateY(-5px); 
        box-shadow: 0 10px 20px rgba(197, 160, 89, 0.2);
    }
    .slot-available:hover .text-jam, 
    .slot-available:hover .status-tag { color: #000 !important; }

    /* Full & Expired Slot */
    .slot-full { border-color: #444; background: #1a1a1a; cursor: not-allowed; }
    .slot-expired { border-color: #222; background: #080808; opacity: 0.4; cursor: not-allowed; }

    .text-jam { font-size: 1.1rem; color: #fff; font-weight: 700; margin: 0; transition: 0.3s; }
    .status-tag { font-size: 0.65rem; font-weight: 800; text-transform: uppercase; letter-spacing: 1px; transition: 0.3s; }

    /* UI Elements */
    .img-booking { 
        width: 100%; 
        height: 450px; 
        object-fit: cover; 
        border-radius: 0px; 
        border: 1px solid #c5a059; 
    }
    .price-badge {
        color: #c5a059;
        font-size: 1.8rem;
        font-weight: 900;
    }
    .date-form {
        background: #111 !important;
        border: 1px solid #c5a059 !important;
        color: #c5a059 !important;
        font-weight: 700;
        border-radius: 0;
    }
</style>

<div class="container mt-5 pt-5 pb-5">
    <div class="row align-items-end mb-5 g-4 animate__animated animate__fadeIn">
        <div class="col-md-7">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-2">
                    <li class="breadcrumb-item"><a href="../index.php" class="text-white-50 text-decoration-none">Home</a></li>
                    <li class="breadcrumb-item active text-gold" aria-current="page" style="color: #c5a059;">Reservation</li>
                </ol>
            </nav>
            <h1 class="display-4 fw-900 text-white text-uppercase m-0" style="letter-spacing: 2px;">
                <?= $lap['nama_lapangan']; ?>
            </h1>
            <div class="price-badge">
                IDR <?= number_format($lap['harga_per_jam'], 0, ',', '.'); ?> 
                <span class="text-white-50 fs-6 fw-light text-uppercase" style="letter-spacing: 2px;">/ Hour</span>
            </div>
        </div>
        <div class="col-md-5 text-md-end">
            <div class="d-inline-block text-start" style="min-width: 250px;">
                <label class="small text-white-50 mb-2 fw-bold text-uppercase" style="letter-spacing: 1px;">Pilih Tanggal Main:</label>
                <form action="" method="GET">
                    <input type="hidden" name="id" value="<?= $id_lapangan ?>">
                    <input type="date" name="tgl" class="form-control date-form py-2 shadow-none" 
                           value="<?= $tgl_pilih ?>" min="<?= $hari_ini ?>" onchange="this.form.submit()">
                </form>
            </div>
        </div>
    </div>

    <div class="row g-5">
        <div class="col-lg-5 animate__animated animate__fadeInLeft">
            <div class="position-relative">
                <img src="/booking-lapangan/assets/images/<?= $lap['foto']; ?>" class="img-booking shadow-lg">
                <div style="position: absolute; bottom: 20px; left: 20px; background: rgba(0,0,0,0.8); padding: 10px 20px; border-left: 4px solid #c5a059;">
                    <span class="text-white small fw-bold text-uppercase"><?= $lap['jenis']; ?> Arena</span>
                </div>
            </div>
        </div>

        <div class="col-lg-7 animate__animated animate__fadeInRight">
            <div class="d-flex align-items-center mb-4">
                <div style="width: 40px; height: 2px; background: #c5a059; margin-right: 15px;"></div>
                <h5 class="fw-bold m-0 text-white text-uppercase" style="letter-spacing: 2px;">
                    Schedule for <span style="color: #c5a059;"><?= date('d F Y', strtotime($tgl_pilih)); ?></span>
                </h5>
            </div>
            
            <div class="row g-3">
               <?php 
                    $jam_list = [
                        '08:00' => '08:00:00', '09:00' => '09:00:00', '10:00' => '10:00:00', 
                        '11:00' => '11:00:00', '12:00' => '12:00:00', '13:00' => '13:00:00', 
                        '14:00' => '14:00:00', '15:00' => '15:00:00', '16:00' => '16:00:00', 
                        '17:00' => '17:00:00', '18:00' => '18:00:00', '19:00' => '19:00:00',
                        '20:00' => '20:00:00', '21:00' => '21:00:00', '22:00' => '22:00:00'
                    ];

                foreach ($jam_list as $label => $kode): 
                    $sql_cek = "SELECT * FROM booking WHERE id_lapangan = '$id_lapangan' AND tanggal = '$tgl_pilih' AND jam_mulai = '$kode' AND status != 'batal'";
                    $res_cek = mysqli_query($conn, $sql_cek);
                    $is_booked = mysqli_num_rows($res_cek) > 0;
                    
                    $is_past = ($tgl_pilih == $hari_ini && strtotime($label) <= strtotime($waktu_sekarang));
                ?>
                    <div class="col-4 col-md-3">
                        <?php if ($is_booked): ?>
                            <div class="slot-jam slot-full py-4 text-center">
                                <p class="text-jam text-white-50 opacity-50"><?= $label ?></p>
                                <span class="text-danger status-tag">OCCUPIED</span>
                            </div>
                        <?php elseif ($is_past): ?>
                            <div class="slot-jam slot-expired py-4 text-center">
                                <p class="text-jam text-white-50"><?= $label ?></p>
                                <span class="text-secondary status-tag">CLOSED</span>
                            </div>
                        <?php else: ?>
                            <div onclick="<?= $is_logged_in ? "location.href='konfirmasi.php?id=$id_lapangan&jam=$kode&tgl=$tgl_pilih'" : "alertLogin()" ?>" 
                                 class="slot-jam slot-available py-4 text-center">
                                <p class="text-jam"><?= $label ?></p>
                                <span class="text-gold status-tag" style="color: #c5a059;">AVAILABLE</span>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="mt-5 d-flex gap-4 border-top border-secondary pt-4">
                <div class="d-flex align-items-center">
                    <div style="width: 12px; height: 12px; background: #c5a059; margin-right: 8px;"></div>
                    <span class="small text-white-50">Available</span>
                </div>
                <div class="d-flex align-items-center">
                    <div style="width: 12px; height: 12px; background: #1a1a1a; border: 1px solid #444; margin-right: 8px;"></div>
                    <span class="small text-white-50">Booked</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function alertLogin() {
    Swal.fire({
        title: '<span style="font-family: Outfit; font-weight: 900; text-transform: uppercase;">Akses Terbatas</span>',
        html: '<p style="font-family: Outfit; color: #aaa;">Silakan masuk ke akun Anda untuk melakukan reservasi di Centro Arena.</p>',
        background: '#111',
        icon: 'warning',
        iconColor: '#c5a059',
        confirmButtonColor: '#c5a059',
        confirmButtonText: 'LOGIN SEKARANG',
        showCancelButton: true,
        cancelButtonText: 'NANTI SAJA',
        cancelButtonColor: '#333'
    }).then((result) => {
        if (result.isConfirmed) { window.location.href = '../login.php'; }
    })
}
</script>

<?php include '../includes/footer.php'; ?>