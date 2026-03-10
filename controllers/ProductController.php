<?php
/**
 * Product Controller
 * 
 * Controller untuk mengelola operasi CRUD produk dalam aplikasi.
 * Menangani semua request terkait produk termasuk create, read, update, dan delete.
 * 
 * @package PandeCanang\Controllers
 * @author I Putu Pande Agus Krisna Wirata Putra
 * @version 1.0.0
 */

namespace PandeCanang\Controllers;

// Load autoloader
require_once __DIR__ . '/../autoload.php';

use PandeCanang\Config\Database;
use PandeCanang\Models\Product;
use PandeCanang\Utils\FileUploader;

session_start();

/**
 * Class ProductController
 * 
 * Mengelola operasi CRUD untuk produk termasuk:
 * - Menambah produk baru dengan upload gambar
 * - Mengupdate data produk yang sudah ada
 * - Menghapus produk dari database
 * - Validasi data produk
 * - Upload dan manajemen file gambar
 * 
 * Fitur Utama:
 * - Authentication check (harus login)
 * - Upload gambar produk dengan validasi
 * - Validasi data produk (nama, harga, stok)
 * - Error handling dengan exception
 * - Logging untuk debugging
 * - Redirect dengan pesan sukses/error
 * 
 * Contoh Penggunaan:
 * ```
 * // Create new product
 * $controller = new ProductController();
 * $controller->create($_POST, $_FILES['gambar']);
 * 
 * // Update product
 * $controller->update($id, $_POST, $_FILES['gambar']);
 * 
 * // Delete product
 * $controller->delete($id);
 * ```
 */
class ProductController {
    
    /** @var Database Instance database untuk koneksi */
    private $database;
    
    /** @var Product Instance model Product */
    private $product;
    
    /** @var FileUploader Instance utility untuk upload file */
    private $uploader;
    
    /**
     * Constructor
     * 
     * Inisialisasi controller dengan:
     * - Memeriksa autentikasi user (harus login)
     * - Membuat koneksi database
     * - Inisialisasi model Product
     * - Inisialisasi FileUploader untuk upload gambar
     * 
     * @throws \Exception Jika koneksi database gagal
     * @return void Redirect ke login jika user belum login
     */
    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirectWithError("../views/login.php", "Silakan login terlebih dahulu");
        }
        
        $this->database = new Database();
        $db = $this->database->connect();
        $this->product = new Product($db);
        $this->uploader = new FileUploader();
    }
    
    /**
     * Menambah produk baru
     * 
     * Method untuk menambahkan produk baru ke database dengan:
     * - Validasi data produk (nama, harga, stok)
     * - Upload file gambar produk
     * - Penyimpanan data ke database
     * - Cleanup file jika terjadi error
     * 
     * @param array $data Data produk (nama, harga, stok, kategori, deskripsi)
     * @param array $file File gambar yang diupload ($_FILES['gambar'])
     * @return void Redirect ke halaman yang sesuai dengan pesan
     * 
     * Contoh:
     * ```
     * $data = [
     *     'nama' => 'Bunga Puja',
     *     'harga' => 50000,
     *     'stok' => 100,
     *     'kategori' => 'Bunga',
     *     'deskripsi' => 'Bunga untuk upacara'
     * ];
     * $controller->create($data, $_FILES['gambar']);
     * ```
     */
    public function create($data, $file) {
        try {
            // Validasi data
            $errors = $this->validateProductData($data);
            if (!empty($errors)) {
                $this->redirectWithError("../views/add_product.php", implode(", ", $errors));
            }
            
            // Upload gambar
            $uploadResult = $this->uploader->upload($file);
            if (!$uploadResult['success']) {
                $this->redirectWithError("../views/add_product.php", $uploadResult['message']);
            }
            
            // Set data produk
            $this->product->setNama($data['nama']);
            $this->product->setHarga($data['harga']);
            $this->product->setStok($data['stok']);
            $this->product->setKategori($data['kategori'] ?? '');
            $this->product->setDeskripsi($data['deskripsi'] ?? '');
            $this->product->setGambar($uploadResult['filename']);
            
            // Simpan ke database
            if ($this->product->create()) {
                $this->redirectWithSuccess("../views/dashboard.php", "Produk berhasil ditambahkan");
            } else {
                // Hapus gambar jika gagal
                $this->uploader->delete($uploadResult['filename']);
                $this->redirectWithError("../views/add_product.php", "Gagal menambahkan produk");
            }
            
        } catch (\Exception $e) {
            error_log("Error ProductController::create: " . $e->getMessage());
            $this->redirectWithError("../views/add_product.php", "Terjadi kesalahan: " . $e->getMessage());
        }
    }
    
    /**
     * Mengupdate produk
     * 
     * Method untuk mengupdate data produk yang sudah ada dengan:
     * - Validasi ID produk
     * - Mengambil data lama untuk referensi
     * - Upload gambar baru (opsional)
     * - Hapus gambar lama jika diganti
     * - Update data di database
     * 
     * @param int $id ID produk yang akan diupdate
     * @param array $data Data produk baru
     * @param array|null $file File gambar baru (opsional, $_FILES['gambar'])
     * @return void Redirect ke halaman yang sesuai dengan pesan
     * 
     * Contoh:
     * ```
     * $data = [
     *     'nama' => 'Bunga Puja Update',
     *     'harga' => 55000,
     *     'stok' => 150
     * ];
     * $controller->update(1, $data, $_FILES['gambar']);
     * ```
     */
    public function update($id, $data, $file = null) {
        try {
            // Validasi ID
            if (!$id) {
                $this->redirectWithError("../views/dashboard.php", "ID produk tidak valid");
            }
            
            // Ambil data lama
            if (!$this->product->getById($id)) {
                $this->redirectWithError("../views/dashboard.php", "Produk tidak ditemukan");
            }
            
            $gambar_lama = $this->product->getGambar();
            
            // Validasi data
            $errors = $this->validateProductData($data, true);
            if (!empty($errors)) {
                $this->redirectWithError("../views/edit_product.php?id=$id", implode(", ", $errors));
            }
            
            // Upload gambar baru jika ada
            if ($file && $file['error'] == UPLOAD_ERR_OK) {
                $uploadResult = $this->uploader->upload($file);
                if (!$uploadResult['success']) {
                    $this->redirectWithError("../views/edit_product.php?id=$id", $uploadResult['message']);
                }
                
                // Hapus gambar lama
                if ($gambar_lama) {
                    $this->uploader->delete($gambar_lama);
                }
                
                $this->product->setGambar($uploadResult['filename']);
            }
            
            // Set data produk
            $this->product->setNama($data['nama']);
            $this->product->setHarga($data['harga']);
            $this->product->setStok($data['stok']);
            $this->product->setKategori($data['kategori'] ?? '');
            $this->product->setDeskripsi($data['deskripsi'] ?? '');
            
            // Update database
            if ($this->product->update()) {
                $this->redirectWithSuccess("../views/dashboard.php", "Produk berhasil diupdate");
            } else {
                $this->redirectWithError("../views/edit_product.php?id=$id", "Gagal mengupdate produk");
            }
            
        } catch (\Exception $e) {
            error_log("Error ProductController::update: " . $e->getMessage());
            $this->redirectWithError("../views/edit_product.php?id=$id", "Terjadi kesalahan: " . $e->getMessage());
        }
    }
    
    /**
     * Menghapus produk
     * 
     * Method untuk menghapus produk dari database.
     * Catatan: File gambar tidak otomatis dihapus untuk keamanan.
     * 
     * @param int $id ID produk yang akan dihapus
     * @return void Redirect ke dashboard dengan pesan
     * 
     * Contoh:
     * ```
     * $controller->delete(1);
     * ```
     */
    public function delete($id) {
        try {
            if (!$id) {
                $this->redirectWithError("../views/dashboard.php", "ID produk tidak valid");
            }
            
            if ($this->product->delete($id)) {
                $this->redirectWithSuccess("../views/dashboard.php", "Produk berhasil dihapus");
            } else {
                $this->redirectWithError("../views/dashboard.php", "Gagal menghapus produk");
            }
            
        } catch (\Exception $e) {
            error_log("Error ProductController::delete: " . $e->getMessage());
            $this->redirectWithError("../views/dashboard.php", "Terjadi kesalahan: " . $e->getMessage());
        }
    }
    
    /**
     * Mendapatkan detail produk berdasarkan ID
     * 
     * @param int $id ID produk
     * @return array|null Data produk atau null jika tidak ditemukan
     * 
     * Contoh:
     * ```
     * $product = $controller->getProduct(1);
     * if ($product) {
     *     echo $product['nama'];
     * }
     * ```
     */
    public function getProduct($id) {
        try {
            if ($this->product->getById($id)) {
                return [
                    'id' => $this->product->getId(),
                    'nama' => $this->product->getNama(),
                    'harga' => $this->product->getHarga(),
                    'stok' => $this->product->getStok(),
                    'kategori' => $this->product->getKategori(),
                    'deskripsi' => $this->product->getDeskripsi(),
                    'gambar' => $this->product->getGambar()
                ];
            }
            return null;
        } catch (\Exception $e) {
            error_log("Error ProductController::getProduct: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Validasi data produk
     * 
     * Method untuk memvalidasi data produk sebelum diproses:
     * - Nama: wajib, maksimal 255 karakter
     * - Harga: wajib, numeric, tidak negatif
     * - Stok: wajib, numeric, tidak negatif
     * 
     * @param array $data Data produk yang akan divalidasi
     * @param bool $isUpdate Apakah untuk operasi update (optional)
     * @return array Daftar pesan error (kosong jika valid)
     * 
     * Contoh:
     * ```
     * $errors = $this->validateProductData($_POST);
     * if (empty($errors)) {
     *     // Data valid
     * }
     * ```
     */
    private function validateProductData($data, $isUpdate = false) {
        $errors = [];
        
        // Validasi nama
        if (empty($data['nama'])) {
            $errors[] = "Nama produk harus diisi";
        } elseif (strlen($data['nama']) > 255) {
            $errors[] = "Nama produk maksimal 255 karakter";
        }
        
        // Validasi harga
        if (!isset($data['harga']) || !is_numeric($data['harga'])) {
            $errors[] = "Harga harus diisi dengan angka";
        } elseif ($data['harga'] < 0) {
            $errors[] = "Harga tidak boleh negatif";
        } elseif ($data['harga'] > 999999999) {
            $errors[] = "Harga terlalu besar";
        }
        
        // Validasi stok
        if (!isset($data['stok']) || !is_numeric($data['stok'])) {
            $errors[] = "Stok harus diisi dengan angka";
        } elseif ($data['stok'] < 0) {
            $errors[] = "Stok tidak boleh negatif";
        } elseif ($data['stok'] > 999999) {
            $errors[] = "Stok terlalu besar";
        }
        
        // Validasi kategori (opsional)
        if (isset($data['kategori']) && strlen($data['kategori']) > 100) {
            $errors[] = "Kategori maksimal 100 karakter";
        }
        
        // Validasi deskripsi (opsional)
        if (isset($data['deskripsi']) && strlen($data['deskripsi']) > 1000) {
            $errors[] = "Deskripsi maksimal 1000 karakter";
        }
        
        return $errors;
    }
    
    /**
     * Redirect dengan pesan sukses
     * 
     * Method helper untuk redirect ke URL tertentu
     * dengan membawa parameter success.
     * 
     * @param string $url URL tujuan redirect
     * @param string $message Pesan sukses
     * @return void
     */
    private function redirectWithSuccess($url, $message) {
        $separator = (strpos($url, '?') === false) ? '?' : '&';
        header("Location: $url{$separator}success=" . urlencode($message));
        exit();
    }
    
    /**
     * Redirect dengan pesan error
     * 
     * Method helper untuk redirect ke URL tertentu
     * dengan membawa parameter error.
     * 
     * @param string $url URL tujuan redirect
     * @param string $message Pesan error
     * @return void
     */
    private function redirectWithError($url, $message) {
        $separator = (strpos($url, '?') === false) ? '?' : '&';
        header("Location: $url{$separator}error=" . urlencode($message));
        exit();
    }
}

// Handle request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Debug logging (hapus di production)
    error_log("ProductController POST Request received");
    error_log("POST data: " . print_r($_POST, true));
    error_log("FILES data: " . print_r($_FILES, true));
    
    $controller = new ProductController();
    
    if (isset($_POST['simpan'])) {
        if (empty($_POST['id'])) {
            // Tambah produk baru
            $controller->create($_POST, $_FILES['gambar'] ?? []);
        } else {
            // Update produk yang sudah ada
            $controller->update($_POST['id'], $_POST, $_FILES['gambar'] ?? null);
        }
    }
}

if (isset($_GET['hapus'])) {
    // Hapus produk
    $controller = new ProductController();
    $controller->delete($_GET['hapus']);
}

if (isset($_GET['get'])) {
    // Ambil detail produk (API endpoint)
    $controller = new ProductController();
    $product = $controller->getProduct($_GET['get']);
    header('Content-Type: application/json');
    echo json_encode($product);
    exit();
}
?>