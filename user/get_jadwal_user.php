<?php
date_default_timezone_set('Asia/Jakarta');
require '../config/database.php';

// Pastikan parameter ID lapangan dan Tanggal ada
if (!isset($_GET['id']) || !isset($_GET['tgl'])) {
    die("Data tidak lengkap.");
}

$id_lapangan = mysqli_real_escape_string($conn, $_GET['id']);
$tanggal_pilihan = mysqli_real_escape_string($conn, $_GET['tgl']);
$tanggal_sekarang = date('Y-m-d');
$jam_sekarang = (int)date('H');

// 1. AMBIL DETAIL LAPANGAN
$sql_lap = mysqli_query($conn, "SELECT * FROM lapangan WHERE id_lapangan='$id_lapangan'");
$lap = mysqli_fetch_assoc($sql_lap);

// Path foto relatif
$foto_path = "../assets/images/" . $lap['foto'];

// List jam operasional
$list_jam = ['08:00', '09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00', '17:00', '18:00', '19:00', '20:00', '21:00', '22:00'];
?>

<style>
    /* Custom Styling untuk Slot Jadwal Tema Luxury */
    .time-slot {
        background: #111;
        border: 1px solid #222;
        padding: 15px 5px;
        transition: all 0.3s ease;
        border-radius: 0px; /* Sharp corners konsisten dengan tema */
    }
    
    .slot-available {
        border-color: #c5a059 !important;
        position: relative;
    }
    
    .slot-available:hover {
        background: #c5a059 !important;
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(197, 160, 89, 0.3);
    }
    
    .slot-available:hover span, 
    .slot-available:hover i, 
    .slot-available:hover small {
        color: #000 !important;
    }

    .slot-booked {
        border-color: #444 !important;
        background: #1a1a1a !important;
        color: #555 !important;
    }

    .text-gold { color: #c5a059 !important; }
    .fw-900 { font-weight: 900; }
</style>

<div class="row mb-4">
    <div class="col-12">
        <div class="card bg-dark border-0 overflow-hidden shadow-lg" style="border-radius: 0px; border: 1px solid #c5a059;">
            <div class="row g-0">
                <div class="col-md-5">
                    <img src="<?= $foto_path; ?>" 
                         class="img-fluid h-100 w-100" 
                         style="object-fit: cover; min-height: 250px; filter: brightness(0.8);" 
                         alt="<?= $lap['nama_lapangan']; ?>"
                         onerror="this.src='https://via.placeholder.com/500x300?text=Foto+Lapangan+Tidak+Ada'">
                </div>
                <div class="col-md-7 p-4 d-flex flex-column justify-content-center" style="background: linear-gradient(135deg, #000 0%, #111 100%);">
                    <h2 class="fw-900 text-uppercase mb-1 text-white" style="letter-spacing: 2px;"><?= $lap['nama_lapangan']; ?></h2>
                    <p class="text-gold mb-3 text-uppercase small fw-bold" style="letter-spacing: 1px;">
                        <i class="bi bi-star-fill me-2"></i><?= $lap['jenis']; ?> PREMIUM COURT
                    </p>
                    
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="px-4 py-2 bg-transparent fw-bold" style="font-size: 1.4rem; border-left: 4px solid #c5a059; color: #fff;">
                            IDR <?= number_format($lap['harga_per_jam'], 0, ',', '.'); ?> <span class="small fw-light text-white-50" style="font-size: 0.8rem;">/ Hour</span>
                        </div>
                    </div>
                    
                    <p class="text-white-50 small mb-0">
                        <i class="bi bi-info-circle me-1 text-gold"></i> Select an available time slot below to secure your match at <span class="text-white">Centro Arena</span>.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="d-flex align-items-center mb-4">
    <div style="width: 30px; height: 2px; background: #c5a059; margin-right: 15px;"></div>
    <h5 class="mb-0 fw-bold text-uppercase text-white" style="letter-spacing: 2px;">Available Sessions</h5>
</div>

<div class="row g-3"> 
<?php
foreach ($list_jam as $jam) {
    // Cek Status Booking
    $cek = mysqli_query($conn, "SELECT id_booking FROM booking 
           WHERE id_lapangan = '$id_lapangan' AND tanggal = '$tanggal_pilihan' 
           AND jam_mulai = '$jam' AND status != 'batal'");

    $is_booked = mysqli_num_rows($cek) > 0;

    // Logika Jam Kadaluarsa
    $is_expired = false;
    $jam_angka = (int)substr($jam, 0, 2);
    if ($tanggal_pilihan < $tanggal_sekarang) {
        $is_expired = true;
    } elseif ($tanggal_pilihan == $tanggal_sekarang) {
        if ($jam_angka <= $jam_sekarang) { $is_expired = true; }
    }

    echo '<div class="col-4 col-md-3 col-lg-2">';
    
    if ($is_booked) {
        echo '
        <div class="time-slot slot-booked text-center">
            <i class="bi bi-slash-circle d-block mb-1 text-secondary"></i>
            <span class="fw-bold">'.$jam.'</span>
            <small class="d-block text-uppercase text-secondary" style="font-size:8px; letter-spacing:1px;">Occupied</small>
        </div>';
    } elseif ($is_expired) {
        echo '
        <div class="time-slot text-center opacity-25" style="border:1px dashed #444; color:#444; cursor:not-allowed;">
            <i class="bi bi-clock d-block mb-1"></i>
            <span class="fw-bold">'.$jam.'</span>
            <small class="d-block text-uppercase" style="font-size:8px;">Closed</small>
        </div>';
    } else {
        echo '
        <div class="time-slot slot-available text-center" style="cursor:pointer;" 
             onclick="siapkanBooking(\''.$id_lapangan.'\', \''.$lap['nama_lapangan'].'\', \''.$tanggal_pilihan.'\', \''.$jam.'\')">
            <i class="bi bi-plus-lg d-block mb-1 text-gold"></i>
            <span class="text-white fw-bold">'.$jam.'</span>
            <small class="d-block fw-bold text-gold" style="font-size:8px; letter-spacing:1px;">RESERVE</small>
        </div>';
    }
    echo '</div>';
}
?>
</div>