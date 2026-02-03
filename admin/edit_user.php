<?php 
session_start();
require '../config/database.php';

// 1. PROTEKSI ADMIN
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

// 2. AMBIL DATA PENGGUNA
if (!isset($_GET['id'])) {
    header("Location: pengguna.php");
    exit;
}

$id = $_GET['id'];
$query = mysqli_query($conn, "SELECT * FROM users WHERE id_user = '$id'");
$user = mysqli_fetch_assoc($query);

// Jika user tidak ditemukan
if (!$user) {
    header("Location: pengguna.php");
    exit;
}

// 3. PROSES UPDATE
if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $role = $_POST['role'];

    $update = mysqli_query($conn, "UPDATE users SET nama='$nama', email='$email', role='$role' WHERE id_user='$id'");
    
    if ($update) {
        echo "<script>alert('Data Pengguna Berhasil Diperbarui!'); window.location='pengguna.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pengguna | Centro Arena</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { 
            background-color: #060912; 
            color: white; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            min-height: 100vh; 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            margin: 0;
            background-image: radial-gradient(circle at center, #111827 0%, #060912 100%);
        }
        
        .edit-card { 
            background: #0f172a; 
            padding: 40px; 
            border-radius: 30px; 
            border: 1px solid rgba(0, 242, 255, 0.15); 
            width: 100%; 
            max-width: 450px; 
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .cyber-text {
            color: #00f2ff;
            text-shadow: 0 0 10px rgba(0, 242, 255, 0.3);
        }

        .form-label {
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 8px;
            color: rgba(255, 255, 255, 0.5);
            text-transform: uppercase;
        }

        .form-control, .form-select { 
            background: #050a10; 
            border: 1px solid #1e293b; 
            color: white; 
            border-radius: 12px; 
            padding: 12px 15px; 
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus { 
            background: #050a10; 
            border-color: #00f2ff; 
            color: white; 
            box-shadow: 0 0 0 4px rgba(0, 242, 255, 0.1); 
        }

        .btn-update { 
            background: linear-gradient(45deg, #00f2ff, #7000ff); 
            border: none; 
            color: white; 
            font-weight: 700; 
            padding: 14px; 
            border-radius: 12px; 
            width: 100%; 
            margin-top: 10px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .btn-update:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(112, 0, 255, 0.3);
            color: white;
        }

        .btn-cancel {
            color: rgba(255, 255, 255, 0.5);
            text-decoration: none;
            font-size: 0.85rem;
            display: block;
            text-align: center;
            margin-top: 15px;
            transition: color 0.2s;
        }

        .btn-cancel:hover {
            color: #ff4d4d;
        }
    </style>
</head>
<body>

<div class="edit-card">
    <h3 class="fw-800 text-center mb-4">EDIT <span class="cyber-text">PROFIL</span></h3>
    
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($user['nama']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Alamat Email</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
        </div>

        <div class="mb-4">
            <label class="form-label">Level Akses</label>
            <select name="role" class="form-select">
                <option value="user" <?= $user['role'] == 'user' ? 'selected' : '' ?>>PENGGUNA (PEMAIN)</option>
                <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>ADMINISTRATOR</option>
            </select>
        </div>

        <button type="submit" name="update" class="btn-update">SIMPAN PERUBAHAN</button>
        <a href="pengguna.php" class="btn-cancel">BATALKAN</a>
    </form>
</div>

</body>
</html>