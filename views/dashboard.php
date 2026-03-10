<?php
/**
 * Dashboard Admin
 */

session_start();

// CEK LOGIN - Gunakan 'user_id' (sesuai dengan AuthController)
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// PERBAIKAN: Tambahkan use namespace
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Product.php';

use PandeCanang\Config\Database;
use PandeCanang\Models\Product;

// Cek apakah class Database ada
if (!class_exists('PandeCanang\Config\Database')) {
    die("Error: Class Database tidak ditemukan. Cek file config/Database.php");
}

$database = new Database();
$db = $database->connect();

// Cek koneksi database
if (!$db) {
    die("Error: Gagal koneksi ke database");
}

$product = new Product($db);
$products = $product->getAll();

// Hitung statistik
$totalProduk = 0;
$totalStok = 0;
$produkHabis = 0;
$produkMenipis = 0;

if ($products) {
    $allProducts = $products->fetchAll(\PDO::FETCH_ASSOC);
    $totalProduk = count($allProducts);
    
    foreach ($allProducts as $p) {
        $totalStok += $p['stok'];
        if ($p['stok'] <= 0) {
            $produkHabis++;
        } elseif ($p['stok'] <= 5) {
            $produkMenipis++;
        }
    }
    
    // Reset pointer
    $products = $product->getAll();
}

$username = $_SESSION['username'] ?? 'Admin';

// Base URL untuk gambar
$base_url = '/PandeCanang';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - PandeCanang</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
        }
        .navbar {
            background: #343a40;
            padding: 15px 0;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .navbar-brand {
            color: white !important;
            font-weight: 700;
            font-size: 24px;
            text-decoration: none;
        }
        .navbar-brand i {
            color: #ffc107;
        }
        .btn-light {
            background: white;
            color: #343a40 !important;
            border-radius: 5px;
            padding: 8px 20px;
            text-decoration: none;
            display: inline-block;
            border: none;
            cursor: pointer;
        }
        .btn-light:hover {
            background: #f8f9fa;
        }
        .btn-success {
            background: #28a745;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            display: inline-block;
            cursor: pointer;
            transition: background 0.3s;
        }
        .btn-success:hover {
            background: #218838;
        }
        .card-stats {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            height: 100%;
            transition: transform 0.2s;
        }
        .card-stats:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
        .card-stats h3 {
            font-size: 28px;
            font-weight: 700;
            margin: 10px 0 5px;
        }
        .table-container {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-top: 20px;
        }
        .btn-edit {
            background: #ffc107;
            color: #333;
            padding: 5px 10px;
            border-radius: 3px;
            text-decoration: none;
            margin-right: 5px;
            display: inline-block;
            transition: background 0.3s;
        }
        .btn-edit:hover {
            background: #e0a800;
        }
        .btn-hapus {
            background: #dc3545;
            color: white;
            padding: 5px 10px;
            border-radius: 3px;
            text-decoration: none;
            display: inline-block;
            transition: background 0.3s;
        }
        .btn-hapus:hover {
            background: #c82333;
        }
        .badge-habis {
            background: #dc3545;
            color: white;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 12px;
        }
        .badge-menipis {
            background: #ffc107;
            color: #333;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 12px;
        }
        .product-image {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 5px;
            border: 1px solid #dee2e6;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }
        .row {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -15px;
        }
        .col-md-3 {
            width: 25%;
            padding: 0 15px;
            box-sizing: border-box;
        }
        .text-white {
            color: white;
        }
        .mb-4 {
            margin-bottom: 1.5rem;
        }
        .mt-4 {
            margin-top: 1.5rem;
        }
        .me-1, .me-2, .me-3 {
            margin-right: 0.5rem;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        .table th, .table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #dee2e6;
        }
        .table th {
            background: #f8f9fa;
            font-weight: 600;
        }
        .table tr:hover {
            background: #f8f9fa;
        }
        .text-center {
            text-align: center;
        }
        .py-4 {
            padding-top: 1.5rem;
            padding-bottom: 1.5rem;
        }
        .py-5 {
            padding-top: 3rem;
            padding-bottom: 3rem;
        }
        .d-flex {
            display: flex;
        }
        .justify-content-between {
            justify-content: space-between;
        }
        .align-items-center {
            align-items: center;
        }
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="navbar-brand" href="dashboard.php">
                <i class=""></i> Dashboard Admin
            </a>
            <div class="d-flex align-items-center">
                <span class="text-white me-3">
                    <i class="fas fa-user-circle me-1"></i> 
                    <strong><?php echo htmlspecialchars($username); ?></strong>
                </span>
                <a href="../controllers/AuthController.php?logout=1" class="btn-light">
                    <i class="fas fa-sign-out-alt me-1"></i> Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <!-- TAMPILKAN PESAN SUKSES/ERROR -->
        <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle me-2"></i> <?php echo htmlspecialchars($_GET['success']); ?>
        </div>
        <?php endif; ?>
        
        <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle me-2"></i> <?php echo htmlspecialchars($_GET['error']); ?>
        </div>
        <?php endif; ?>

        <!-- STATISTICS -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card-stats">
                    <i class="fas fa-box fa-2x" style="color: #52476d;"></i>
                    <h3><?php echo $totalProduk; ?></h3>
                    <p>Total Produk</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card-stats">
                    <i class="fas fa-cubes fa-2x" style="color: #669eda;"></i>
                    <h3><?php echo $totalStok; ?></h3>
                    <p>Total Stok</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card-stats">
                    <i class="fas fa-exclamation-triangle fa-2x" style="color: #ffc107;"></i>
                    <h3><?php echo $produkMenipis; ?></h3>
                    <p>Stok Menipis</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card-stats">
                    <i class="fas fa-times-circle fa-2x" style="color: #dc3545;"></i>
                    <h3><?php echo $produkHabis; ?></h3>
                    <p>Stok Habis</p>
                </div>
            </div>
        </div>

        <!-- PRODUCT TABLE -->
        <div class="table-container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4><i class="fas fa-list me-2"></i> Daftar Produk</h4>
                <!-- TOMBOL TAMBAH PRODUK -->
                <a href="add_product.php" class="btn-success">
                    <i class="fas fa-plus me-1"></i> Tambah Produk Baru
                </a>
            </div>
            
            <div style="overflow-x: auto;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Nama</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Kategori</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($products && $products->rowCount() > 0): ?>
                            <?php $no = 1; ?>
                            <?php while($row = $products->fetch(\PDO::FETCH_ASSOC)): ?>
                            <tr>
                                <td><?php echo $no++; ?></td>
                                <td>
                                    <?php if (!empty($row['gambar'])): ?>
                                    <img src="<?php echo $base_url; ?>/uploads/<?php echo $row['gambar']; ?>" 
                                         class="product-image" 
                                         alt="<?php echo $row['nama']; ?>"
                                         onerror="this.onerror=null; this.src='<?php echo $base_url; ?>/images/no-image.png';">
                                    <?php else: ?>
                                    <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td><strong><?php echo htmlspecialchars($row['nama']); ?></strong></td>
                                <td>Rp <?php echo number_format($row['harga'], 0, ',', '.'); ?></td>
                                <td>
                                    <?php if ($row['stok'] <= 0): ?>
                                        <span class="badge-habis">Habis</span>
                                    <?php elseif ($row['stok'] <= 5): ?>
                                        <span class="badge-menipis"><?php echo $row['stok']; ?> (Menipis)</span>
                                    <?php else: ?>
                                        <?php echo $row['stok']; ?>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo $row['kategori'] ?? '-'; ?></td>
                                <td>
                                    <a href="add_product.php?id=<?php echo $row['id']; ?>" class="btn-edit" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="../controllers/ProductController.php?hapus=<?php echo $row['id']; ?>" 
                                       class="btn-hapus" title="Hapus"
                                       onclick="return confirm('Yakin ingin menghapus produk <?php echo addslashes($row['nama']); ?>?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="fas fa-box-open fa-4x mb-3" style="color: #ccc;"></i>
                                    <h5 class="text-muted mb-3">Belum ada produk</h5>
                                    <a href="add_product.php" class="btn-success">
                                        <i class="fas fa-plus me-1"></i> Tambah Produk Sekarang
                                    </a>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Auto-hide alerts after 5 seconds -->
    <script>
        setTimeout(function() {
            document.querySelectorAll('.alert').forEach(function(alert) {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(function() {
                    alert.remove();
                }, 500);
            });
        }, 5000);
    </script>
</body>
</html>