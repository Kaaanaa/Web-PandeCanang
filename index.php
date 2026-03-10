<?php
/**
 * Halaman Utama PandeCanang
 * 
 * @package PandeCanang\Views
 * @author I Putu Pande Agus Krisna Wirata Putra
 * @version 1.0.0
 */

require_once "autoload.php";

use PandeCanang\Config\Database;
use PandeCanang\Models\Product;

try {
    // Koneksi database
    $database = new Database();
    $conn = $database->connect();
    
    // Inisialisasi model Product
    $productModel = new Product($conn);
    
    // Ambil data produk
    $products = $productModel->getAll();
    
    // Menggunakan array untuk menyimpan data statistik
    $totalProduk = 0;
    $totalStok = 0;
    $produkTerbaru = [];
    
    if ($products) {
        $allProducts = $products->fetchAll(\PDO::FETCH_ASSOC);
        $totalProduk = count($allProducts);
        
        // Perulangan untuk menghitung statistik dan ambil produk terbaru
        foreach ($allProducts as $index => $product) {
            $totalStok += $product['stok'];
            
            // Ambil 4 produk pertama untuk ditampilkan
            if ($index < 4) {
                $produkTerbaru[] = $product;
            }
        }
    }
    
} catch (Exception $e) {
    // Tangani error koneksi
    $totalProduk = 0;
    $totalStok = 0;
    $produkTerbaru = [];
    error_log("Error di index.php: " . $e->getMessage());
}

// Array untuk social proof
$avatars = ['avatar1.jpg', 'avatar2.jpg', 'avatar3.jpg'];
$testimonials = [
    ['nama' => 'Michie', 'rating' => 5, 'komentar' => 'Canang cantik, harga bersaing'],
    ['nama' => 'Oline', 'rating' => 5, 'komentar' => 'Sudah langganan, selalu puas'],
    ['nama' => 'Ayu', 'rating' => 4, 'komentar' => 'Harga terjangkau, kualitas bagus']
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PandeCanang Bali - Canang Sari Segar</title>
    
    <!-- External Libraries -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        :root {
            --ungu-navbar: #52476d;
            --biru-bg: #669eda;
            --merah-muda: #ff9a9e;
            --kuning-emas: #ffd700;
            --hijau-sage: #9bb87f;
            --coral: #ff9770;
            --biru-langit: #7ec8e0;
            --ungu-lavender: #c39bd3;
            --hijau-terang: #86d46b;
            --abu-footer: #5a6669;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: var(--biru-bg);
            color: white;
            overflow-x: hidden;
        }
        
        /* Navbar */
        .navbar {
            background: var(--ungu-navbar);
            padding: 15px 0;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
        }
        
        .navbar-brand {
            color: white !important;
            font-weight: 700;
            font-size: 24px;
        }
        
        .navbar-brand img {
            border-radius: 50%;
            border: 3px solid var(--kuning-emas);
        }
        
        .navbar a {
            color: white !important;
            text-decoration: none;
        }
        
        .nav-link {
            color: white !important;
            margin: 0 10px;
        }
        
        .btn-light {
            background: gray;
            color: var(--ungu-navbar) !important;
            font-weight: 500;
            padding: 8px 20px;
            border-radius: 25px;
            transition: 0.3s;
            border: none;
        }
        
        .btn-light:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .btn-warning {
            background: var(--kuning-emas);
            border: none;
            color: #333 !important;
            padding: 8px 20px;
            border-radius: 25px;
            transition: 0.3s;
        }
        
        .btn-warning:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255,215,0,0.3);
        }
        
        .btn-success {
            background: var(--merah-muda);
            border: none;
            color: white !important;
            padding: 8px 20px;
            border-radius: 25px;
            transition: 0.3s;
        }
        
        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255,154,158,0.3);
        }
        
        /* Hero Section */
        .hero {
            position: relative;
            min-height: 600px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }
        
        .hero-background {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
        }
        
        .hero-bg-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.25;
        }
        
        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg,
                rgba(82, 71, 109, 0.7) 0%,
                rgba(255, 154, 158, 0.5) 50%,
                rgba(126, 200, 224, 0.7) 100%);
            z-index: 2;
        }
        
        .hero-content {
            position: relative;
            z-index: 10;
            text-align: center;
            padding: 2rem;
            max-width: 800px;
        }
        
        .hero-icon {
            margin-bottom: 1.5rem;
            animation: floatIcon 3s ease-in-out infinite;
        }
        
        .hero-icon i {
            font-size: 60px;
            color: var(--kuning-emas);
        }
        
        .hero-title {
            font-size: clamp(2.5rem, 8vw, 4.5rem);
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 1rem;
        }
        
        .text-gradient {
            background: linear-gradient(135deg, var(--kuning-emas), var(--merah-muda));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .hero-subtitle {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }
        
        .hero-social-proof {
            display: inline-flex;
            align-items: center;
            gap: 1.5rem;
            padding: 0.8rem 1.5rem;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border-radius: 50px;
            border: 1px solid rgba(255,255,255,0.2);
            margin-top: 2rem;
        }
        
        .avatar-group {
            display: flex;
        }
        
        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 2px solid white;
            margin-right: -8px;
            transition: 0.3s;
            overflow: hidden;
        }
        
        .avatar:hover {
            transform: translateY(-5px);
            z-index: 10;
        }
        
        .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .avatar-count {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--merah-muda);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-left: -5px;
            font-weight: bold;
            border: 2px solid white;
        }
        
        .rating {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .stars {
            display: flex;
            gap: 2px;
        }
        
        .star-filled {
            color: var(--kuning-emas);
        }
        
        /* Floating Leaves */
        .floating-leaf {
            position: absolute;
            font-size: 2rem;
            opacity: 0.2;
            z-index: 5;
            pointer-events: none;
            animation: floatLeaf 15s linear infinite;
        }
        
        .leaf-1 {
            top: 20%;
            left: 10%;
            color: var(--hijau-sage);
        }
        
        .leaf-2 {
            top: 60%;
            right: 10%;
            color: var(--kuning-emas);
            animation-delay: -5s;
        }
        
        .leaf-3 {
            bottom: 20%;
            left: 15%;
            color: var(--coral);
            animation-delay: -10s;
        }
        
        /* About Section */
        .about {
            padding: 80px 0;
            background: var(--hijau-sage);
            color: #1f3b2c;
        }
        
        .about h2 {
            color: #1f3b2c;
            font-weight: 700;
            margin-bottom: 30px;
        }
        
        .about p {
            line-height: 1.8;
        }
        
        .about img {
            border: 5px solid var(--kuning-emas);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }
        
        /* Product Section */
        .product-section {
            padding: 80px 0;
            background: var(--coral);
        }
        
        .section-title {
            color: #4a251b;
            font-weight: 700;
            text-align: center;
            margin-bottom: 50px;
            position: relative;
        }
        
        .section-title::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 3px;
            background: var(--kuning-emas);
        }
        
        .product-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            transition: 0.3s;
            height: 100%;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }
        
        .product-card img {
            height: 200px;
            width: 100%;
            object-fit: cover;
        }
        
        .product-card .card-body {
            padding: 20px;
            color: #333;
        }
        
        .product-card h5 {
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        .price {
            background: var(--ungu-lavender);
            color: #381c4d;
            padding: 5px 15px;
            border-radius: 20px;
            display: inline-block;
            font-weight: bold;
            margin: 10px 0;
        }
        
        .stock {
            background: var(--hijau-terang);
            color: #1d4913;
            padding: 3px 10px;
            border-radius: 15px;
            font-size: 14px;
            display: inline-block;
        }
        
        .btn-buy {
            background: var(--biru-langit);
            color: #024d6e;
            border: none;
            padding: 10px;
            border-radius: 10px;
            width: 100%;
            font-weight: 600;
            transition: 0.3s;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }
        
        .btn-buy:hover {
            background: #6bb8d0;
            color: #024d6e;
            transform: translateY(-2px);
        }
        
        /* Stats Section */
        .stats {
            padding: 60px;
            background: var(--biru-langit);
            text-align: center;
        }
        
        .stats h3 {
            font-size: 48px;
            color: #024d6e;
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .stats p {
            color: #024d6e;
            font-size: 18px;
        }
        
        /* Testimonials */
        .testimonials {
            padding: 80px 0;
            background: var(--ungu-lavender);
        }
        
        .testimonial-card {
            background: white;
            padding: 30px;
            border-radius: 20px;
            color: #381c4d;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            height: 100%;
        }
        
        .testimonial-card i {
            color: var(--kuning-emas);
            font-size: 24px;
            margin-bottom: 15px;
        }
        
        .testimonial-card p {
            font-style: italic;
        }
        
        /* Kontak */
        .kontak {
            padding: 60px 0;
            background: white;
            color: var(--ungu-navbar);
        }
        
        .kontak h2 {
            font-weight: 700;
            margin-bottom: 30px;
        }
        
        .kontak i {
            color: var(--kuning-emas);
            margin-right: 10px;
        }
        
        .kontak p {
            font-size: 18px;
            line-height: 2;
        }
        
        /* Footer */
        footer {
            background: var(--abu-footer);
            padding: 40px;
            border-top: 3px solid var(--kuning-emas);
        }
        
        footer p {
            margin: 0;
            color: white;
        }
        
        /* Wave Divider */
        .wave-divider {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            overflow: hidden;
            line-height: 0;
            z-index: 10;
        }
        
        .wave-divider svg {
            position: relative;
            display: block;
            width: calc(100% + 1.3px);
            height: 80px;
        }
        
        .wave-divider .shape-fill {
            fill: var(--hijau-sage);
        }
        
        /* Animations */
        @keyframes floatIcon {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        
        @keyframes floatLeaf {
            0% {
                transform: translateY(0) rotate(0deg);
                opacity: 0;
            }
            10% { opacity: 0.2; }
            90% { opacity: 0.2; }
            100% {
                transform: translateY(-100vh) rotate(360deg);
                opacity: 0;
            }
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .hero {
                min-height: 500px;
            }
            
            .hero-title {
                font-size: 2.5rem;
            }
            
            .hero-social-proof {
                flex-direction: column;
                padding: 1rem;
                width: 90%;
            }
            
            .navbar .d-flex {
                margin-top: 15px;
                flex-wrap: wrap;
            }
            
            .btn-light, .btn-warning, .btn-success {
                width: 100%;
                margin: 5px 0 !important;
            }
            
            .floating-leaf {
                display: none;
            }
            
            .wave-divider svg {
                height: 40px;
            }
        }
    </style>
</head>
<body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="images/logo.png" width="50" height="50" class="me-2">
                <span>PandeCanang</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#about">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#produk">Produk</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#testimonials">Testimoni</a>
                    </li>
                </ul>
            </div>
            
            <div class="d-flex">
                <a href="views/products.php" class="btn btn-light me-2">
                    <i class="fas fa-store me-1"></i> Produk
                </a>
                <a href="views/keranjang.php" class="btn btn-warning me-2">
                    <i class="fas fa-shopping-cart me-1"></i> Keranjang
                </a>
                <a href="views/login.php" class="btn btn-success">
                    <i class="fas fa-user me-1"></i> Admin
                </a>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section class="hero">
        <div class="hero-background">
            <img src="images/canang.jpg" alt="Canang Sari Bali" class="hero-bg-image">
            <div class="hero-overlay"></div>
        </div>
        
        <!-- Floating Elements -->
        <div class="floating-leaf leaf-1">🌿</div>
        <div class="floating-leaf leaf-2">🌱</div>
        <div class="floating-leaf leaf-3">🍃</div>
        
        <div class="hero-content">
            <div class="hero-icon">
                <i class="fas fa-leaf"></i>
            </div>
            <h1 class="hero-title">
                <span class="d-block">PandeCanang</span>
                <span class="text-gradient">Bali</span>
            </h1>
            <p class="hero-subtitle">
                Canang segar dan banten untuk kebutuhan upacara dan sembahyang
            </p>
            
            <!-- Social Proof dengan Array -->
            <div class="hero-social-proof">
                <div class="avatar-group">
                    <?php foreach ($avatars as $avatar): ?>
                    <div class="avatar">
                        <img src="images/<?php echo $avatar; ?>" alt="User">
                    </div>
                    <?php endforeach; ?>
                    <div class="avatar-count">+2k</div>
                </div>
                <div class="rating">
                    <div class="stars">
                        <?php for($i = 0; $i < 5; $i++): ?>
                        <i class="fas fa-star star-filled"></i>
                        <?php endfor; ?>
                    </div>
                    <span>4.9 (1.2k ulasan)</span>
                </div>
            </div>
        </div>
        
        <!-- Wave Divider -->
        <div class="wave-divider">
            <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
                <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" class="shape-fill"></path>
            </svg>
        </div>
    </section>

    <!-- ABOUT SECTION -->
    <section id="about" class="about">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 mb-4 mb-md-0">
                    <img src="images/logo.png" class="img-fluid" alt="PandeCanang">
                </div>
                <div class="col-md-6">
                    <h2>Tentang PandeCanang</h2>
                    <p class="mb-4">
                        PandeCanang adalah usaha dagang yang menyediakan berbagai jenis canang dan banten
                        untuk kebutuhan sembahyang harian dan upacara adat Bali.
                    </p>
                    <p>
                        Kami menyediakan canang dan banten-banten bali berkualitas dengan bahan segar dan harga terjangkau.
                    </p>
                    
                    <!-- Stats dengan Array -->
                    <div class="row mt-4">
                        <?php 
                        $aboutStats = [
                            ['icon' => 'fa-calendar', 'value' => '3+', 'label' => 'Tahun'],
                            ['icon' => 'fa-users', 'value' => '500+', 'label' => 'Pelanggan'],
                            ['icon' => 'fa-box', 'value' => $totalProduk, 'label' => 'Produk']
                        ];
                        foreach ($aboutStats as $stat): 
                        ?>
                        <div class="col-4 text-center">
                            <i class="fas <?php echo $stat['icon']; ?> fa-2x mb-2" style="color: var(--kuning-emas);"></i>
                            <h4 class="mb-0"><?php echo $stat['value']; ?></h4>
                            <small><?php echo $stat['label']; ?></small>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- PRODUK SECTION -->
    <section id="produk" class="product-section">
        <div class="container">
            <h2 class="section-title">Produk Canang</h2>
            
            <div class="row">
                <?php if (!empty($produkTerbaru)): ?>
                    <?php foreach ($produkTerbaru as $row): ?>
                    <div class="col-lg-3 col-md-6 mb-4">
                        <div class="card product-card">
                            <img src="uploads/<?php echo htmlspecialchars($row['gambar']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($row['nama']); ?>">
                            <div class="card-body">
                                <h5><?php echo htmlspecialchars($row['nama']); ?></h5>
                                <p class="price">Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></p>
                                <p class="stock mb-3">
                                    <i class="fas fa-box me-1"></i> Stok: <?php echo $row['stok']; ?>
                                </p>
                                <?php if ($row['stok'] > 0): ?>
                                    <a href="views/keranjang.php?id=<?php echo $row['id']; ?>" class="btn-buy">
                                        <i class="fas fa-shopping-cart me-2"></i>Tambah Keranjang
                                    </a>
                                <?php else: ?>
                                    <a href="https://wa.me/087861763037?text=Saya%20ingin%20memesan%20<?php echo urlencode($row['nama']); ?>" 
                                       class="btn-buy" style="background: var(--hijau-terang); color: #1d4913;" target="_blank">
                                        <i class="fab fa-whatsapp me-2"></i>Pesan WA
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center py-5">
                        <i class="fas fa-box-open fa-4x mb-3" style="color: var(--ungu-navbar);"></i>
                        <p>Belum ada produk tersedia</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="text-center mt-4">
                <a href="views/products.php" class="btn btn-light btn-lg">
                    Lihat Semua Produk <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- STATS SECTION -->
    <section class="stats">
        <div class="container">
            <div class="row">
                <div class="col-md-6 mb-4 mb-md-0">
                    <h3><?php echo $totalProduk; ?></h3>
                    <p>Total Produk </p>
                </div>
                <div class="col-md-6">
                    <h3><?php echo $totalStok; ?></h3>
                    <p>Total Stok</p>
                </div>
            </div>
        </div>
    </section>

    <!-- TESTIMONIALS -->
    <section id="testimonials" class="testimonials">
        <div class="container">
            <h2 class="section-title text-white">Apa Kata Pelanggan</h2>
            
            <div class="row">
                <?php foreach ($testimonials as $testi): ?>
                <div class="col-md-4 mb-4">
                    <div class="testimonial-card">
                        <i class="fas fa-quote-right"></i>
                        <p class="mb-3">"<?php echo $testi['komentar']; ?>"</p>
                        <div class="d-flex align-items-center">
                            <div class="me-3">
                                <?php for($i = 0; $i < $testi['rating']; $i++): ?>
                                <i class="fas fa-star star-filled"></i>
                                <?php endfor; ?>
                            </div>
                            <strong>- <?php echo $testi['nama']; ?></strong>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- KONTAK -->
    <section class="kontak">
        <div class="container text-center">
            <h2 class="mb-4">Kontak Kami</h2>
            <p>
                <i class="fab fa-whatsapp"></i> WhatsApp: 081234567890<br>
                <i class="fas fa-map-marker-alt"></i> Alamat: Banjar Langon,Desa Kapal,Badung,Bali
            </p>
            <div class="mt-4">
                <a href="#" class="btn btn-light me-2"><i class="fab fa-facebook"></i></a>
                <a href="#" class="btn btn-light me-2"><i class="fab fa-instagram"></i></a>
                <a href="#" class="btn btn-light"><i class="fab fa-twitter"></i></a>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="text-center">
        <div class="container">
            <p>© <?php echo date('Y'); ?> PandeCanang Bali. All rights reserved.</p>
            <p class="mb-0">Made with <i class="fas fa-heart" style="color: var(--merah-muda);"></i> in Bali</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/js/all.min.js"></script>
</body>
</html>