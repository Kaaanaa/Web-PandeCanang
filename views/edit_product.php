<?php
session_start();

// PERBAIKAN: Gunakan 'user_id' bukan 'admin'
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

include_once '../config/Database.php';
include_once '../models/Product.php';

// Gunakan namespace
use PandeCanang\Config\Database;
use PandeCanang\Models\Product;

$database = new Database();
$db = $database->connect();

$product = new Product($db);

// Ambil data produk berdasarkan ID
if(isset($_GET['id'])){
    $product->id = $_GET['id'];
    $product->readOne();
    
    if(empty($product->nama)){
        header("Location: dashboard.php?error=Produk tidak ditemukan");
        exit();
    }
} else {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Produk</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
<style>
    body {
        background: #f5f5f5;
        font-family: 'Poppins', sans-serif;
    }
    .card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }
    .btn-primary {
        background: #3a0ca3;
        border: none;
        padding: 10px 20px;
    }
    .btn-primary:hover {
        background: #2a0a73;
    }
    .current-image {
        max-width: 200px;
        border-radius: 10px;
        border: 2px solid #ddd;
        padding: 5px;
    }
</style>
</head>
<body class="container mt-5">

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-warning">
                <h4 class="mb-0"><i class="fas fa-edit"></i> Edit Produk</h4>
            </div>
            <div class="card-body">
                
                <?php if(isset($_GET['error'])): ?>
                    <div class="alert alert-danger"><?php echo $_GET['error']; ?></div>
                <?php endif; ?>
                
                <form action="../controllers/ProductController.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?php echo $product->id; ?>">
                    
                    <div class="mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" name="nama" class="form-control" 
                               value="<?php echo htmlspecialchars($product->nama); ?>" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Harga</label>
                            <input type="number" name="harga" class="form-control" 
                                   value="<?php echo $product->harga; ?>" required>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Stok</label>
                            <input type="number" name="stok" class="form-control" 
                                   value="<?php echo $product->stok; ?>" required>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="kategori" class="form-control">
                            <option value="">Pilih Kategori</option>
                            <option value="Canang Sari" <?php echo $product->kategori == 'Canang Sari' ? 'selected' : ''; ?>>Canang Sari</option>
                            <option value="Canang Harian" <?php echo $product->kategori == 'Canang Harian' ? 'selected' : ''; ?>>Canang Harian</option>
                            <option value="Canang Upacara" <?php echo $product->kategori == 'Canang Upacara' ? 'selected' : ''; ?>>Canang Upacara</option>
                            <option value="Canang Besar" <?php echo $product->kategori == 'Canang Besar' ? 'selected' : ''; ?>>Canang Besar</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="4"><?php echo htmlspecialchars($product->deskripsi); ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Gambar Saat Ini</label><br>
                        <?php if(!empty($product->gambar)): ?>
                            <img src="../uploads/<?php echo $product->gambar; ?>" 
                                 class="current-image mb-2">
                            <br>
                            <small class="text-muted">Biarkan kosong jika tidak ingin mengganti gambar</small>
                        <?php else: ?>
                            <p class="text-muted">Belum ada gambar</p>
                        <?php endif; ?>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Upload Gambar Baru (opsional)</label>
                        <input type="file" name="gambar" class="form-control" accept="image/*">
                        <input type="hidden" name="gambar_lama" value="<?php echo $product->gambar; ?>">
                        <small class="text-muted">Format: JPG, JPEG, PNG, GIF. Maks: 5MB</small>
                    </div>
                    
                    <button type="submit" name="simpan" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Produk
                    </button>
                    <a href="dashboard.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>