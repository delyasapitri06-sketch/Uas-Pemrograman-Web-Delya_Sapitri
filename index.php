<?php 
session_start();
require 'config/database.php'; 
include 'includes/header.php'; 

// AMBIL DATA LAPANGAN
$query_lapangan = mysqli_query($conn, "SELECT * FROM lapangan");
?>

<style>
    /* Menggunakan font yang lebih elegan dan modern */
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;700;900&display=swap');
    
    html { scroll-behavior: smooth; }
    body { 
        font-family: 'Outfit', sans-serif; 
        background-color: #0a0a0a; 
        color: #e0e0e0; 
        overflow-x: hidden;
    }

    /* --- LUXURY HERO SECTION --- */
    .hero-wrapper {
        height: 100vh;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        /* Menggunakan overlay gradient agar teks terbaca jelas di atas gambar lapangan */
        background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), 
                    url('https://images.unsplash.com/photo-1574629810360-7efbbe195018?q=80&w=2000') no-repeat center center/cover;
        position: relative;
    }

    .hero-title {
        font-size: 5.5rem;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: 4px;
        line-height: 0.9;
        /* Efek Gradient Emas pada Teks */
        background: linear-gradient(to bottom, #ffffff 40%, #c5a059 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: fadeInDown 1s both;
    }

    .hero-subtitle { 
        font-size: 1.2rem; 
        letter-spacing: 3px;
        text-transform: uppercase;
        color: #c5a059;
        margin: 20px 0 45px;
        font-weight: 300;
        animation: fadeInUp 1.2s both; 
    }

    /* --- PREMIUM BUTTONS --- */
    .btn-gold { 
        background: #c5a059; 
        color: #000 !important; 
        padding: 16px 45px; 
        font-weight: 700; 
        border-radius: 4px; 
        transition: 0.4s; 
        text-decoration: none; 
        letter-spacing: 1px;
        display: inline-block;
    }
    .btn-gold:hover { 
        background: #e4be77; 
        transform: translateY(-5px); 
        box-shadow: 0 10px 20px rgba(197, 160, 89, 0.3);
    }

    .btn-outline-white { 
        border: 1px solid rgba(255,255,255,0.3); 
        color: white !important; 
        padding: 16px 45px; 
        font-weight: 700; 
        border-radius: 4px; 
        text-decoration: none; 
        transition: 0.4s; 
        display: inline-block;
    }
    .btn-outline-white:hover { 
        background: white; 
        color: black !important; 
    }

    /* --- SECTION TITLE --- */
    .section-title {
        font-size: 3rem;
        font-weight: 900;
        text-transform: uppercase;
        color: #fff;
    }
    .section-title span { color: #c5a059; }

    .title-divider {
        width: 60px;
        height: 3px;
        background: #c5a059;
        margin: 20px auto 50px;
    }

    /* --- COURT CARD (PREMIUM LOOK) --- */
    .court-card { 
        background: #161616; 
        border: 1px solid #222; 
        border-radius: 0px; /* Sudut tajam memberikan kesan lebih profesional/macho */
        overflow: hidden; 
        transition: 0.5s cubic-bezier(0.4, 0, 0.2, 1); 
        position: relative;
    }
    
    .court-card:hover { 
        transform: translateY(-15px); 
        border-color: #c5a059;
    }

    .image-container {
        position: relative;
        overflow: hidden;
    }

    .court-card img {
        transition: 1s;
    }

    .court-card:hover img {
        transform: scale(1.1);
        filter: brightness(0.7);
    }

    .price-tag {
        color: #c5a059;
        font-weight: 700;
        font-size: 1.5rem;
    }

    .badge-luxury {
        background: rgba(197, 160, 89, 0.1);
        color: #c5a059;
        border: 1px solid #c5a059;
        padding: 5px 15px;
        font-size: 0.7rem;
        letter-spacing: 2px;
        text-transform: uppercase;
        margin-bottom: 15px;
        display: inline-block;
    }

    /* --- ANIMATIONS --- */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }
    @keyframes fadeInDown {
        from { opacity: 0; transform: translateY(-30px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<section class="hero-wrapper">
    <div class="container">
        <h1 class="hero-title">Centro<br>SPORT CENTER</h1>
        <p class="hero-subtitle">The Gold Standard of Sport Facilities</p>
        
        <div class="d-flex gap-3 justify-content-center">
            <a href="#lapangan" class="btn-gold">BOOK ARENA</a>
            <a href="#footer-anchor" class="btn-outline-white">EXPLORE MORE</a>
        </div>
    </div>
</section>

<section id="lapangan" style="padding: 120px 0; background-color: #0a0a0a;">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">World Class <span>Arenas</span></h2>
            <div class="title-divider"></div>
        </div>

        <div class="row g-5">
            <?php while($row = mysqli_fetch_assoc($query_lapangan)): ?>
                <div class="col-md-4">
                    <div class="court-card h-100 shadow-lg">
                        <div class="image-container">
                            <img src="assets/images/<?= $row['foto']; ?>" class="w-100" style="height:300px; object-fit:cover;">
                        </div>
                        <div class="p-4">
                            <span class="badge-luxury"><?= $row['jenis']; ?></span>
                            <h3 class="h4 fw-bold mb-3 text-white"><?= $row['nama_lapangan']; ?></h3>
                            <div class="price-tag mb-4">
                                <span style="font-size: 0.8rem; color: #888; font-weight: 400;">Starts from</span><br>
                                IDR <?= number_format($row['harga_per_jam'], 0, ',', '.') ?> <span style="font-size: 0.8rem; color: #888;">/ hour</span>
                            </div>
                            
                            <a href="user/booking.php?id=<?= $row['id_lapangan'] ?>" class="btn-gold d-block text-center w-100">RESERVE NOW</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<div id="footer-anchor"></div>
<?php include 'includes/footer.php'; ?>