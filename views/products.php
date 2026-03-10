<?php
/**
 * Halaman Daftar Produk
 * 
 * @package PandeCanang\Views
 * @author I Putu Pande Agus Krisna Wirata Putra
 * @version 1.0.0
 */

namespace PandeCanang\Views;

use PandeCanang\Config\Database;
use PandeCanang\Models\Product;
use PandeCanang\Models\Canang;

require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../models/Product.php";
require_once __DIR__ . "/../models/Canang.php";

$database = new Database();
$conn = $database->connect();

$productModel = new Product($conn);
$products = $productModel->getAll();

// Ambil semua kategori menggunakan array
$kategoriList = $productModel->getAllKategori();

// Base URL untuk gambar
$base_url = '/PandeCanang';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produk PandeCanang Bali</title>
    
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
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: var(--biru-bg);
            color: white;
            margin: 0;
            padding: 0;
        }
        
        .navbar {
            background: var(--ungu-navbar);
            padding: 15px 0;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }
        
        .navbar-brand {
            color: white !important;
            font-weight: 700;
            font-size: 24px;
            text-decoration: none;
        }
        
        .navbar-brand i {
            color: var(--kuning-emas);
        }
        
        .btn-light {
            background: white;
            color: var(--ungu-navbar) !important;
            border-radius: 25px;
            padding: 8px 20px;
            text-decoration: none;
            display: inline-block;
            transition: 0.3s;
            border: none;
        }
        
        .btn-light:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .badge {
            padding: 5px 10px;
            border-radius: 20px;
        }
        
        .banner {
            height: 300px;
            background: linear-gradient(135deg, var(--ungu-navbar), var(--merah-muda));
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .banner::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('<?php echo $base_url; ?>/images/pattern.png') repeat;
            opacity: 0.1;
        }
        
        .banner h1 {
            font-size: 48px;
            font-weight: 700;
            color: white;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            position: relative;
            z-index: 1;
        }
        
        .banner p {
            font-size: 18px;
            position: relative;
            z-index: 1;
        }
        
        .kategori {
            text-align: center;
            margin: 30px 0;
        }
        
        .kategori button {
            border-radius: 30px;
            margin: 5px;
            padding: 10px 25px;
            border: none;
            font-weight: 500;
            transition: 0.3s;
            cursor: pointer;
        }
        
        .kategori button:nth-child(1) { background: var(--ungu-navbar); color: white; }
        .kategori button:nth-child(2) { background: var(--merah-muda); color: white; }
        .kategori button:nth-child(3) { background: var(--kuning-emas); color: #333; }
        .kategori button:nth-child(4) { background: var(--hijau-sage); color: white; }
        .kategori button:nth-child(5) { background: var(--coral); color: white; }
        .kategori button:nth-child(6) { background: var(--biru-langit); color: white; }
        
        .kategori button:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }
        
        .kategori button.active {
            border: 3px solid var(--kuning-emas);
            transform: scale(1.05);
        }
        
        .search-box {
            max-width: 400px;
            margin: 20px auto;
            position: relative;
        }
        
        .search-box input {
            width: 100%;
            padding: 15px 20px;
            border-radius: 30px;
            border: none;
            background: rgba(255,255,255,0.2);
            color: white;
            font-size: 16px;
        }
        
        .search-box input::placeholder {
            color: rgba(255,255,255,0.8);
        }
        
        .search-box input:focus {
            outline: none;
            background: rgba(255,255,255,0.3);
            box-shadow: 0 0 0 3px rgba(255,215,0,0.3);
        }
        
        .product-card {
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 20px;
            overflow: hidden;
            transition: 0.3s;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        
        .product-card:hover {
            transform: translateY(-10px);
            border-color: var(--kuning-emas);
            box-shadow: 0 20px 30px rgba(0,0,0,0.3);
        }
        
        .product-image-wrapper {
            height: 200px;
            overflow: hidden;
            position: relative;
        }
        
        .product-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: 0.5s;
        }
        
        .product-card:hover img {
            transform: scale(1.1);
        }
        
        .product-card .card-body {
            padding: 20px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        
        .product-card h5 {
            font-weight: 600;
            margin-bottom: 10px;
            color: white;
        }
        
        .price {
            background: var(--ungu-lavender);
            padding: 5px 15px;
            border-radius: 20px;
            display: inline-block;
            color: #381c4d;
            font-weight: bold;
            margin: 10px 0;
            align-self: flex-start;
        }
        
        .stock-badge {
            background: var(--hijau-terang);
            padding: 5px 12px;
            border-radius: 15px;
            color: #1d4913;
            font-size: 14px;
            display: inline-block;
            align-self: flex-start;
        }
        
        .btn-buy {
            background: var(--biru-langit);
            color: #024d6e;
            border: none;
            padding: 12px;
            border-radius: 10px;
            width: 100%;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            transition: 0.3s;
            margin-top: 15px;
        }
        
        .btn-buy:hover {
            background: #6bb8d0;
            color: #024d6e;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(126, 200, 224, 0.4);
        }
        
        .btn-wa {
            background: var(--hijau-terang);
            color: #1d4913;
        }
        
        .btn-wa:hover {
            background: #74c69d;
            color: #1d4913;
        }
        
        footer {
            background: var(--ungu-navbar);
            padding: 30px;
            margin-top: 50px;
            color: white;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .produk-item {
            animation: fadeInUp 0.5s ease forwards;
        }
        
        @media (max-width: 768px) {
            .banner h1 {
                font-size: 32px;
            }
            
            .kategori button {
                width: 100%;
                margin: 5px 0;
            }
            
            .search-box {
                width: 90%;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="../index.php">
                <i class=""></i>PandeCanang
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="../index.php#produk">Beranda</a>
                    </li>
                </ul>
            </div>
            <div class="d-flex">
                <a href="keranjang.php" class="btn btn-light me-2 position-relative">
                    <i class="fas fa-shopping-cart"></i> Keranjang
                    <span class="badge bg-danger position-absolute top-0 start-100 translate-middle" id="cart-count" style="font-size: 10px;">0</span>
                </a>
                <a href="login.php" class="btn btn-light">
                    <i class="fas fa-user"></i> Admin
                </a>
            </div>
        </div>
    </nav>

    <div class="banner">
        <div>
            <h1>Produk Canang dan Banten Bali</h1>
            <p class="mt-4">Canang dan Banten berkualitas untuk sembahyang dan upacara</p>
        </div>
    </div>

    <div class="kategori">
        <div class="container">
            <button class="active" onclick="filterProduk('all')">Semua</button>
            <?php foreach ($kategoriList as $kat): ?>
            <button onclick="filterProduk('<?php echo $kat; ?>')"><?php echo $kat; ?></button>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="container search-box">
        <input type="text" id="searchInput" placeholder="Cari produk..." class="form-control">
        <i class="fas fa-search position-absolute" style="right: 20px; top: 50%; transform: translateY(-50%); color: rgba(255,255,255,0.5);"></i>
    </div>

    <div class="container mt-4">
        <div class="row" id="produk-grid">
            <?php if ($products && $products->rowCount() > 0): ?>
                <?php $delay = 0.1; ?>
                <?php while($row = $products->fetch(\PDO::FETCH_ASSOC)): ?>
                <div class="col-lg-3 col-md-4 col-sm-6 mb-4 produk-item" data-kategori="<?php echo $row['kategori']; ?>" style="animation-delay: <?php echo $delay; ?>s">
                    <div class="card product-card">
                        <div class="product-image-wrapper">
                            <?php if (!empty($row['gambar'])): ?>
                            <img src="<?php echo $base_url; ?>/uploads/<?php echo $row['gambar']; ?>" alt="<?php echo $row['nama']; ?>">
                            <?php else: ?>
                            <div style="height: 200px; background: #ccc; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-image fa-3x" style="color: #999;"></i>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="card-body">
                            <h5><?php echo htmlspecialchars($row['nama']); ?></h5>
                            <p class="price">Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></p>
                            <p class="stock-badge mb-3">
                                <i class="fas fa-box me-1"></i> Stok: <?php echo $row['stok']; ?>
                            </p>
                            
                            <?php if ($row['stok'] > 0): ?>
                                <a href="keranjang.php?id=<?php echo $row['id']; ?>" class="btn-buy" onclick="addToCart(<?php echo $row['id']; ?>, '<?php echo $row['nama']; ?>')">
                                    <i class="fas fa-shopping-cart me-2"></i>Tambah Keranjang
                                </a>
                            <?php else: ?>
                                <a href="https://wa.me/6281234567890?text=Saya%20ingin%20memesan%20<?php echo urlencode($row['nama']); ?>" 
                                   class="btn-buy btn-wa" target="_blank">
                                    <i class="fab fa-whatsapp me-2"></i>Pesan WA
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <?php $delay += 0.05; ?>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <i class="fas fa-box-open fa-4x mb-3" style="color: rgba(255,255,255,0.5);"></i>
                    <h4>Belum ada produk tersedia</h4>
                    <p class="text-muted">Silakan cek kembali nanti</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <footer class="text-center">
        <div class="container">
            <p>© <?php echo date('Y'); ?> PandeCanang Bali. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Filter produk
        function filterProduk(kategori) {
            const items = document.querySelectorAll('.produk-item');
            const buttons = document.querySelectorAll('.kategori button');
            
            buttons.forEach(btn => btn.classList.remove('active'));
            event.target.classList.add('active');
            
            items.forEach(item => {
                if (kategori === 'all' || item.dataset.kategori === kategori) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
            
            // Animasi untuk item yang muncul
            items.forEach(item => {
                if (item.style.display !== 'none') {
                    item.style.animation = 'fadeInUp 0.5s ease';
                }
            });
        }

        // Search produk
        document.getElementById('searchInput').addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            const items = document.querySelectorAll('.produk-item');
            
            items.forEach(item => {
                const nama = item.querySelector('h5').textContent.toLowerCase();
                if (nama.includes(searchTerm)) {
                    item.style.display = 'block';
                } else {
                    item.style.display = 'none';
                }
            });
        });

        // Cart functions
        function addToCart(id, nama) {
            let cartCount = localStorage.getItem('cartCount') || 0;
            cartCount = parseInt(cartCount) + 1;
            localStorage.setItem('cartCount', cartCount);
            document.getElementById('cart-count').textContent = cartCount;
            
            // Notifikasi sederhana
            alert(nama + ' ditambahkan ke keranjang!');
            
            return false; // Mencegah link default
        }

        // Initialize cart count
        document.addEventListener('DOMContentLoaded', function() {
            let cartCount = localStorage.getItem('cartCount') || 0;
            document.getElementById('cart-count').textContent = cartCount;
        });
    </script>
</body>
</html>