<?php 
session_start();
require '../config/database.php';

// 1. PROTEKSI ADMIN
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

// 2. AMBIL DATA LAPANGAN
if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM lapangan WHERE id_lapangan = '$id'");
$data = mysqli_fetch_assoc($query);

// 3. PROSES UPDATE
if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_lapangan']);
    $harga = $_POST['harga_per_jam'];
    
    if ($_FILES['foto']['name'] != "") {
        $foto_nama = time() . "_" . $_FILES['foto']['name'];
        $tmp_name = $_FILES['foto']['tmp_name'];
        $folder_tujuan = "../assets/images/" . $foto_nama;
        
        if(move_uploaded_file($tmp_name, $folder_tujuan)) {
            $update_foto = ", foto = '$foto_nama'";
        } else {
            $update_foto = "";
            echo "<script>alert('Gagal mengunggah gambar!');</script>";
        }
    } else {
        $update_foto = "";
    }

    $sql = "UPDATE lapangan SET nama_lapangan = '$nama', harga_per_jam = '$harga' $update_foto WHERE id_lapangan = '$id'";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Data Berhasil Diperbarui!'); window.location='lapangan.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifikasi Arena | Centro Arena</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700&family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --neon-blue: #00f2ff;
            --deep-space: #050a10;
            --glass: rgba(255, 255, 255, 0.05);
        }

        body { 
            background-color: var(--deep-space); 
            color: #f8f9fa; 
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-image: radial-gradient(circle at top right, rgba(0, 242, 255, 0.05), transparent);
        }

        /* Sidebar Styling */
        .sidebar-admin { 
            background: #000; 
            min-height: 100vh; 
            border-right: 1px solid var(--glass); 
            position: fixed; 
            width: 18%; 
            z-index: 100; 
        }

        .brand-logo { font-family: 'Orbitron', sans-serif; letter-spacing: 2px; }

        .nav-link { 
            color: #888 !important; 
            padding: 14px 20px; 
            border-radius: 15px; 
            transition: 0.3s; 
            margin-bottom: 5px;
            display: flex;
            align-items: center;
        }

        .nav-link:hover, .nav-link.active { 
            color: var(--neon-blue) !important; 
            background: rgba(0, 242, 255, 0.08); 
            text-shadow: 0 0 10px rgba(0, 242, 255, 0.3);
        }

        /* Edit Card Styling */
        .main-content { margin-left: 18%; padding: 50px; }

        .edit-card { 
            background: #0f1722; 
            border-radius: 30px; 
            border: 1px solid var(--glass); 
            padding: 40px; 
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
        }

        .form-label { 
            color: var(--neon-blue); 
            font-family: 'Orbitron', sans-serif; 
            font-size: 0.75rem; 
            letter-spacing: 1px;
        }

        .form-control { 
            background: #050a10 !important; 
            border: 1px solid #1a2533 !important; 
            color: white !important; 
            border-radius: 15px; 
            padding: 12px 18px; 
        }

        .form-control:focus { 
            border-color: var(--neon-blue) !important; 
            box-shadow: 0 0 15px rgba(0, 242, 255, 0.1); 
        }

        .img-preview-container {
            border-radius: 20px;
            overflow: hidden;
            border: 2px solid #1a2533;
            background: #000;
            margin-bottom: 15px;
        }

        .img-preview { width: 100%; height: 250px; object-fit: cover; transition: 0.3s; }

        .btn-update { 
            background: var(--neon-blue); 
            color: #000; 
            font-weight: 800; 
            border-radius: 50px; 
            padding: 15px; 
            border: none; 
            width: 100%; 
            letter-spacing: 1px;
            font-family: 'Orbitron', sans-serif;
            transition: 0.3s;
        }

        .btn-update:hover { 
            transform: translateY(-5px); 
            box-shadow: 0 10px 30px rgba(0, 242, 255, 0.4); 
            background: #fff;
        }

        .btn-back {
            color: #888;
            text-decoration: none;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
        }

        .btn-back:hover { color: var(--neon-blue); }
    </style>
</head>
<body>

<div class="sidebar-admin p-4">
    <h5 class="brand-logo text-white mb-5">CENTRO<span style="color:var(--neon-blue)">ARENA</span></h5>
    <div class="nav flex-column">
        <a href="dashboard.php" class="nav-link">
            <i class="bi bi-layers-half me-3"></i> RINGKASAN
        </a>
        <a href="lapangan.php" class="nav-link active">
            <i class="bi bi-trophy me-3"></i> MANAJEMEN ARENA
        </a>
        <a href="konfirmasi.php" class="nav-link">
            <i class="bi bi-shield-check me-3"></i> VERIFIKASI
        </a>
        <a href="laporan.php" class="nav-link">
            <i class="bi bi-bank me-3"></i> KEUANGAN
        </a>
        <hr style="border-color: var(--glass)">
        <a href="../logout.php" class="nav-link text-danger">
            <i class="bi bi-power me-3"></i> KELUAR
        </a>
    </div>
</div>

<div class="main-content">
    <div class="mb-5">
        <a href="lapangan.php" class="btn-back mb-3">
            <i class="bi bi-arrow-left-circle fs-4 me-2"></i> KEMBALI KE DAFTAR
        </a>
        <h2 class="fw-bold"><span style="color:var(--neon-blue)">UBAH</span> DATA ARENA</h2>
        <p class="text-white-50">Perbarui spesifikasi dan harga sewa lapangan Anda.</p>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="edit-card">
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label">NAMA LAPANGAN</label>
                            <input type="text" name="nama_lapangan" class="form-control" value="<?= htmlspecialchars($data['nama_lapangan']) ?>" required>
                        </div>
                        
                        <div class="col-md-6 mb-4">
                            <label class="form-label">HARGA / JAM (IDR)</label>
                            <input type="number" name="harga_per_jam" class="form-control" value="<?= $data['harga_per_jam'] ?>" required>
                        </div>

                        <div class="col-12 mb-4">
                            <label class="form-label">VISUAL LAPANGAN</label>
                            <div class="img-preview-container">
                                <?php 
                                    $foto_sekarang = "../assets/images/" . $data['foto'];
                                    if(empty($data['foto']) || !file_exists($foto_sekarang)) {
                                        $foto_sekarang = "https://placehold.co/800x400/050a10/00f2ff?text=Visual+Tidak+Tersedia";
                                    }
                                ?>
                                <img src="<?= $foto_sekarang ?>" id="output" class="img-preview">
                            </div>
                            <div class="input-group">
                                <input type="file" name="foto" class="form-control" accept="image/*" onchange="loadFile(event)">
                            </div>
                            <div class="mt-3 p-3 bg-dark rounded-3 border border-secondary">
                                <small class="text-white-50">
                                    <i class="bi bi-info-circle-fill me-2 text-info"></i>
                                    Tips: Gunakan foto resolusi tinggi (16:9) untuk tampilan pengguna yang maksimal.
                                </small>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" name="update" class="btn btn-update">
                            SIMPAN PERUBAHAN
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="p-4 rounded-4" style="background: rgba(0, 242, 255, 0.03); border: 1px dashed var(--neon-blue);">
                <h6 class="fw-bold text-info mb-3">SISTEM PEMBARUAN</h6>
                <p class="small text-white-50">Perubahan data akan langsung berdampak pada halaman pemesanan pengguna secara real-time. Pastikan harga yang dimasukkan sudah sesuai dengan kebijakan operasional.</p>
            </div>
        </div>
    </div>
</div>

<script>
    var loadFile = function(event) {
        var output = document.getElementById('output');
        output.src = URL.createObjectURL(event.target.files[0]);
        output.onload = function() {
            URL.revokeObjectURL(output.src) // membebaskan memori
        }
    };
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>