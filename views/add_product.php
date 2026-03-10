<?php
/**
 * Halaman Form Tambah/Edit Produk
 * 
 * Halaman ini digunakan untuk menambah produk baru atau mengedit produk yang sudah ada.
 * Menampilkan form dengan field-field yang diperlukan dan preview gambar.
 * 
 * @package PandeCanang\Views
 * @author I Putu Pande Agus Krisna Wirata Putra
 * @version 1.0.0
 */

session_start();

// CEK LOGIN - Pastikan user sudah login sebelum mengakses halaman ini
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

// Include file yang diperlukan
require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Product.php';

use PandeCanang\Config\Database;
use PandeCanang\Models\Product;

// Ambil data jika untuk edit (dari parameter URL)
$id = isset($_GET['id']) ? $_GET['id'] : '';
$nama = '';
$harga = '';
$stok = '';
$kategori = '';
$deskripsi = '';
$gambar_lama = '';

// Jika ada ID, ambil data dari database untuk diedit
if (!empty($id)) {
    $database = new Database();
    $db = $database->connect();
    
    $query = "SELECT * FROM products WHERE id = :id";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $nama = $row['nama'];
        $harga = $row['harga'];
        $stok = $row['stok'];
        $kategori = $row['kategori'];
        $deskripsi = $row['deskripsi'];
        $gambar_lama = $row['gambar'];
    }
}

// Base URL untuk gambar (sesuaikan dengan nama folder project Anda)
$base_url = '/PandeCanang';
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo $id ? 'Edit' : 'Tambah'; ?> Produk - PandeCanang</title>
    
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* ==================== VARIABEL CSS ==================== */
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --primary-color: #3a0ca3;
            --primary-dark: #2a0a73;
            --secondary-color: #6c757d;
            --border-radius: 20px;
            --box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }

        /* ==================== GLOBAL STYLES ==================== */
        body {
            background: var(--primary-gradient);
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            padding: 20px 0;
        }

        /* ==================== CARD STYLES ==================== */
        .card {
            border: none;
            border-radius: var(--border-radius);
            box-shadow: var(--box-shadow);
            margin: 30px 0;
            animation: slideIn 0.5s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card-header {
            border-radius: var(--border-radius) var(--border-radius) 0 0 !important;
            background: linear-gradient(135deg, var(--primary-color), #4a1dab);
            padding: 20px;
        }

        .card-header h4 {
            margin: 0;
            font-weight: 600;
            color: white;
            display: flex;
            align-items: center;
        }

        /* ==================== BUTTON STYLES ==================== */
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color), #4a1dab);
            border: none;
            padding: 12px 25px;
            font-weight: 600;
            border-radius: 10px;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--primary-dark), var(--primary-color));
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(58, 12, 163, 0.4);
        }

        .btn-secondary {
            background: var(--secondary-color);
            border: none;
            padding: 12px 25px;
            font-weight: 600;
            border-radius: 10px;
            transition: all 0.3s;
        }

        .btn-secondary:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }

        /* ==================== FORM STYLES ==================== */
        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 5px;
        }

        .form-control {
            border-radius: 10px;
            border: 2px solid #e0e0e0;
            padding: 10px 15px;
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(58, 12, 163, 0.25);
        }

        select.form-control {
            cursor: pointer;
        }

        /* ==================== IMAGE STYLES ==================== */
        .preview-image {
            max-width: 200px;
            max-height: 200px;
            border-radius: 10px;
            margin-top: 10px;
            border: 3px solid var(--primary-color);
            object-fit: cover;
        }

        .current-image-container {
            margin-bottom: 15px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 10px;
            border: 1px solid #dee2e6;
            animation: fadeIn 0.3s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .current-image {
            max-width: 200px;
            max-height: 200px;
            border-radius: 10px;
            border: 2px solid var(--primary-color);
            object-fit: cover;
        }

        /* ==================== ALERT STYLES ==================== */
        .alert {
            border-radius: 10px;
            font-weight: 500;
            animation: slideDown 0.3s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* ==================== TEXT UTILITY ==================== */
        .text-muted {
            color: #6c757d;
            font-size: 0.9rem;
        }

        /* ==================== LAYOUT UTILITY ==================== */
        .gap-2 {
            gap: 0.5rem;
        }

        /* ==================== RESPONSIVE STYLES ==================== */
        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }
            
            .card {
                margin: 10px 0;
            }
            
            .btn {
                padding: 10px 15px;
            }
            
            .current-image {
                max-width: 150px;
                max-height: 150px;
            }
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0">
                            <i class="fas <?php echo $id ? 'fa-edit' : 'fa-plus-circle'; ?> me-2"></i>
                            <?php echo $id ? 'Edit Produk' : 'Tambah Produk Baru'; ?>
                        </h4>
                    </div>
                    <div class="card-body">
                        
                        <!-- ==================== PESAN ERROR ==================== -->
                        <?php if(isset($_GET['error'])): ?>
                            <div class="alert alert-danger alert-dismissible fade show">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                <?php echo htmlspecialchars($_GET['error']); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>
                        
                        <!-- ==================== PESAN SUKSES ==================== -->
                        <?php if(isset($_GET['success'])): ?>
                            <div class="alert alert-success alert-dismissible fade show">
                                <i class="fas fa-check-circle me-2"></i>
                                <?php echo htmlspecialchars($_GET['success']); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>
                        
                        <!-- ==================== FORM PRODUK ==================== -->
                        <form action="../controllers/ProductController.php" method="POST" enctype="multipart/form-data">
                            <!-- Hidden fields -->
                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">
                            <input type="hidden" name="gambar_lama" value="<?php echo htmlspecialchars($gambar_lama); ?>">
                            
                            <!-- Field Nama Produk -->
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="fas fa-tag me-2 text-primary"></i>Nama Produk <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="nama" class="form-control" 
                                       placeholder="Masukkan nama produk" 
                                       value="<?php echo htmlspecialchars($nama); ?>" 
                                       required 
                                       maxlength="255"
                                       autofocus>
                                <small class="text-muted">Maksimal 255 karakter</small>
                            </div>
                            
                            <!-- Row untuk Harga dan Stok -->
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">
                                        <i class="fas fa-money-bill me-2 text-primary"></i>Harga (Rp) <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" name="harga" class="form-control" 
                                           placeholder="Masukkan harga" 
                                           value="<?php echo htmlspecialchars($harga); ?>" 
                                           required 
                                           min="0" 
                                           step="1000">
                                    <small class="text-muted">Gunakan angka tanpa titik atau koma</small>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">
                                        <i class="fas fa-boxes me-2 text-primary"></i>Stok <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" name="stok" class="form-control" 
                                           placeholder="Masukkan stok" 
                                           value="<?php echo htmlspecialchars($stok); ?>" 
                                           required 
                                           min="0">
                                    <small class="text-muted">Jumlah barang tersedia</small>
                                </div>
                            </div>
                            
                            <!-- Field Kategori -->
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="fas fa-list me-2 text-primary"></i>Kategori
                                </label>
                                <select name="kategori" class="form-control">
                                    <option value="">-- Pilih Kategori --</option>
                                    <option value="Canang Sari" <?php echo $kategori == 'Canang Sari' ? 'selected' : ''; ?>>Canang Sari</option>
                                    <option value="Canang Harian" <?php echo $kategori == 'Canang Harian' ? 'selected' : ''; ?>>Canang Harian</option>
                                    <option value="Canang Upacara" <?php echo $kategori == 'Canang Upacara' ? 'selected' : ''; ?>>Canang Upacara</option>
                                    <option value="Canang Besar" <?php echo $kategori == 'Canang Besar' ? 'selected' : ''; ?>>Canang Besar</option>
                                    <option value="Canang Rajahan" <?php echo $kategori == 'Canang Rajahan' ? 'selected' : ''; ?>>Canang Rajahan</option>
                                    <option value="Lain-lain" <?php echo $kategori == 'Lain-lain' ? 'selected' : ''; ?>>Lain-lain</option>
                                </select>
                                <small class="text-muted">Pilih kategori yang sesuai</small>
                            </div>
                            
                            <!-- Field Deskripsi -->
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="fas fa-align-left me-2 text-primary"></i>Deskripsi
                                </label>
                                <textarea name="deskripsi" class="form-control" 
                                          rows="4" 
                                          placeholder="Masukkan deskripsi produk (opsional)"
                                          maxlength="1000"><?php echo htmlspecialchars($deskripsi); ?></textarea>
                                <small class="text-muted">Maksimal 1000 karakter</small>
                            </div>
                            
                            <!-- Field Upload Gambar -->
                            <div class="mb-3">
                                <label class="form-label">
                                    <i class="fas fa-image me-2 text-primary"></i>Upload Gambar
                                </label>
                                
                                <!-- Tampilkan gambar lama jika ada (untuk mode edit) -->
                                <?php if (!empty($gambar_lama)): ?>
                                    <div class="current-image-container">
                                        <p class="mb-2"><strong>Gambar Saat Ini:</strong></p>
                                        <img src="<?php echo $base_url; ?>/uploads/<?php echo htmlspecialchars($gambar_lama); ?>" 
                                             class="current-image" 
                                             alt="Current Image"
                                             title="<?php echo htmlspecialchars($gambar_lama); ?>">
                                        <p class="text-muted mt-2">
                                            <i class="fas fa-info-circle"></i> 
                                            Biarkan kosong jika tidak ingin mengganti gambar
                                        </p>
                                    </div>
                                <?php endif; ?>
                                
                                <!-- Input file untuk upload -->
                                <input type="file" name="gambar" class="form-control" 
                                       accept="image/jpeg,image/jpg,image/png,image/gif" 
                                       <?php echo empty($id) ? 'required' : ''; ?>>
                                <small class="text-muted">
                                    <i class="fas fa-info-circle"></i> 
                                    Format: JPG, JPEG, PNG, GIF. Maksimal ukuran: 5MB
                                </small>
                            </div>
                            
                            <!-- Tombol Aksi -->
                            <div class="d-flex gap-2 mt-4">
                                <button type="submit" name="simpan" class="btn btn-primary flex-fill">
                                    <i class="fas fa-save me-2"></i> 
                                    <?php echo $id ? 'Update Produk' : 'Simpan Produk'; ?>
                                </button>
                                <a href="dashboard.php" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left me-2"></i> Kembali
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script>
        /**
         * Preview gambar sebelum upload
         * Menampilkan preview gambar yang akan diupload
         */
        document.querySelector('input[name="gambar"]').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Validasi ukuran file (max 5MB)
                if (file.size > 5 * 1024 * 1024) {
                    alert('Ukuran file terlalu besar! Maksimal 5MB.');
                    this.value = '';
                    return;
                }
                
                // Validasi tipe file
                const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                if (!allowedTypes.includes(file.type)) {
                    alert('Tipe file tidak didukung! Gunakan JPG, JPEG, PNG, atau GIF.');
                    this.value = '';
                    return;
                }
                
                const reader = new FileReader();
                reader.onload = function(e) {
                    // Cari container gambar saat ini
                    const currentImageContainer = document.querySelector('.current-image-container');
                    
                    // Hapus preview lama jika ada
                    const oldPreview = document.getElementById('preview-barunya');
                    if (oldPreview) {
                        oldPreview.remove();
                    }
                    
                    // Buat element preview baru
                    const previewDiv = document.createElement('div');
                    previewDiv.className = 'current-image-container';
                    previewDiv.id = 'preview-barunya';
                    previewDiv.innerHTML = `
                        <p class="mb-2"><strong>Preview Gambar Baru:</strong></p>
                        <img src="${e.target.result}" class="current-image" alt="Preview">
                        <p class="text-muted mt-2">
                            <i class="fas fa-info-circle"></i> 
                            Gambar baru: ${file.name} (${(file.size/1024).toFixed(2)} KB)
                        </p>
                    `;
                    
                    // Sisipkan setelah input file
                    this.parentNode.insertBefore(previewDiv, this.nextSibling);
                }.bind(this);
                reader.readAsDataURL(file);
            }
        });

        /**
         * Auto-hide alerts setelah 5 detik
         */
        setTimeout(function() {
            document.querySelectorAll('.alert').forEach(function(alert) {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(function() {
                    alert.remove();
                }, 500);
            });
        }, 5000);

        /**
         * Validasi form sebelum submit
         */
        document.querySelector('form').addEventListener('submit', function(e) {
            const harga = document.querySelector('input[name="harga"]').value;
            const stok = document.querySelector('input[name="stok"]').value;
            
            // Validasi harga
            if (harga < 0) {
                alert('Harga tidak boleh negatif!');
                e.preventDefault();
                return false;
            }
            
            // Validasi stok
            if (stok < 0) {
                alert('Stok tidak boleh negatif!');
                e.preventDefault();
                return false;
            }
            
            // Konfirmasi untuk update
            <?php if (!empty($id)): ?>
            if (!confirm('Apakah Anda yakin ingin mengupdate produk ini?')) {
                e.preventDefault();
                return false;
            }
            <?php endif; ?>
            
            return true;
        });

        /**
         * Format angka dengan pemisah ribuan (opsional)
         */
        document.querySelector('input[name="harga"]').addEventListener('keyup', function(e) {
            // Hanya untuk display, value yang dikirim tetap angka
            let value = this.value.replace(/\D/g, '');
            if (value) {
                // this.value = new Intl.NumberFormat('id-ID').format(value);
            }
        });
    </script>
</body>
</html>