<?php
/**
 * Product Model
 * 
 * Model utama untuk mengelola data produk dalam aplikasi.
 * Mengimplementasikan CRUD interface dan menggunakan Timestamp trait.
 * 
 * @package PandeCanang\Models
 * @author I Putu Pande Agus Krisna Wirata Putra
 * @version 1.0.0
 */

namespace PandeCanang\Models;

use PDO;

// Load interface dan trait dengan path yang benar
require_once __DIR__ . '/../interfaces/CrudInterfaces.php';
require_once __DIR__ . '/../traits/TimestampTrait.php';

use PandeCanang\Interfaces\CrudInterface;
use PandeCanang\Traits\TimestampTrait;


/**
 * Class Product
 * Model untuk mengelola data produk
 * 
 * Class ini merupakan model utama untuk menangani operasi database
 * terkait produk. Mengimplementasikan CrudInterface untuk operasi
 * dasar (Create, Read, Update, Delete) dan menambahkan berbagai
 * method helper untuk manipulasi data produk.
 * 
 * Fitur Utama:
 * - Implementasi CrudInterface untuk operasi standar
 * - Penggunaan TimestampTrait untuk created_at dan updated_at
 * - Sanitasi input untuk keamanan
 * - Error handling dengan PDOException
 * - Method pencarian dan filter produk
 * - Manajemen gambar produk
 * - Perhitungan statistik produk
 * - Getter/Setter dengan method chaining
 * 
 * Struktur Tabel Database:
 * ```
 * CREATE TABLE products (
 *   id INT PRIMARY KEY AUTO_INCREMENT,
 *   nama VARCHAR(255) NOT NULL,
 *   harga DECIMAL(15,2) NOT NULL,
 *   stok INT NOT NULL DEFAULT 0,
 *   kategori VARCHAR(100),
 *   deskripsi TEXT,
 *   gambar VARCHAR(255),
 *   created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 *   updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
 * );
 * ```
 * 
 * @implements CrudInterface
 * 
 * Contoh Penggunaan:
 * ```
 * // Inisialisasi
 * $product = new Product($db);
 * 
 * // Menambah produk baru
 * $product->setNama('Canang Sari')
 *         ->setHarga(25000)
 *         ->setStok(100)
 *         ->setKategori('Canang')
 *         ->setDeskripsi('Canang untuk sembahyang')
 *         ->setGambar('canang-sari.jpg');
 * 
 * if ($product->create()) {
 *     echo "Produk berhasil ditambahkan dengan ID: " . $product->getId();
 * }
 * 
 * // Mengambil semua produk
 * $result = $product->getAll();
 * while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
 *     echo $row['nama'] . ' - ' . $row['harga'];
 * }
 * 
 * // Mencari produk
 * $result = $product->search('canang');
 * 
 * // Update produk
 * $product->getById(1);
 * $product->setHarga(27000)->update();
 * 
 * // Hapus produk
 * $product->delete(1);
 * ```
 */
class Product implements CrudInterface {
    
    use TimestampTrait;
    
    /** @var PDO Koneksi database */
    private $conn;
    
    /** @var string Nama tabel di database */
    private $table = 'products';
    
    /** @var int|null ID produk */
    private $id;
    
    /** @var string Nama produk */
    private $nama;
    
    /** @var float Harga produk */
    private $harga;
    
    /** @var int Stok produk */
    private $stok;
    
    /** @var string|null Kategori produk */
    private $kategori;
    
    /** @var string|null Deskripsi produk */
    private $deskripsi;
    
    /** @var string|null Nama file gambar */
    private $gambar;
    
    /**
     * Constructor Product
     * 
     * Menginisialisasi model Product dengan koneksi database.
     * 
     * @param PDO $db Koneksi database PDO
     * 
     * Contoh:
     * ```
     * $database = new Database();
     * $db = $database->connect();
     * $product = new Product($db);
     * ```
     */
    public function __construct($db) {
        $this->conn = $db;
    }

    /**
     * {@inheritdoc}
     * 
     * Mendapatkan semua data produk.
     * 
     * @return PDOStatement|false Statement PDO jika berhasil, false jika gagal
     * 
     * Contoh:
     * ```
     * $products = $product->getAll();
     * while ($row = $products->fetch(PDO::FETCH_ASSOC)) {
     *     echo $row['nama'] . ' - Rp ' . number_format($row['harga']);
     * }
     * ```
     */
    public function getAll() {
        try {
            $query = 'SELECT * FROM ' . $this->table . ' ORDER BY id DESC';
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt;
        } catch (\PDOException $e) {
            error_log("Error Product::getAll: " . $e->getMessage());
            return false;
        }
    }

    /**
     * {@inheritdoc}
     * 
     * Mendapatkan data produk berdasarkan ID.
     * Jika ditemukan, akan mengisi property objek dengan data tersebut.
     * 
     * @param int $id ID produk
     * @return bool True jika ditemukan, false jika tidak atau error
     * 
     * Contoh:
     * ```
     * if ($product->getById(1)) {
     *     echo $product->getNama(); // Output nama produk
     *     echo $product->getHargaFormat(); // Output harga format rupiah
     * }
     * ```
     */
    public function getById($id) {
        try {
            $query = 'SELECT * FROM ' . $this->table . ' WHERE id = :id LIMIT 0,1';
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($row) {
                $this->id = $row['id'];
                $this->nama = $row['nama'];
                $this->harga = $row['harga'];
                $this->stok = $row['stok'];
                $this->kategori = $row['kategori'] ?? '';
                $this->deskripsi = $row['deskripsi'] ?? '';
                $this->gambar = $row['gambar'] ?? '';
                $this->created_at = $row['created_at'] ?? '';
                return true;
            }
            return false;
        } catch (\PDOException $e) {
            error_log("Error Product::getById: " . $e->getMessage());
            return false;
        }
    }

    /**
     * {@inheritdoc}
     * 
     * Menyimpan data produk baru ke database.
     * Melakukan sanitasi input sebelum menyimpan untuk keamanan.
     * 
     * @return bool True jika berhasil, false jika gagal
     * 
     * Contoh:
     * ```
     * $product->setNama('Canang Sari')
     *         ->setHarga(25000)
     *         ->setStok(100);
     * if ($product->create()) {
     *     echo "ID produk baru: " . $product->getId();
     * }
     * ```
     */
    public function create() {
        try {
            $query = 'INSERT INTO ' . $this->table . ' 
                      SET nama = :nama, 
                          harga = :harga, 
                          stok = :stok, 
                          kategori = :kategori, 
                          deskripsi = :deskripsi, 
                          gambar = :gambar,
                          created_at = NOW()';
            
            $stmt = $this->conn->prepare($query);
            
            // Sanitize input
            $this->nama = htmlspecialchars(strip_tags($this->nama));
            $this->harga = filter_var($this->harga, FILTER_SANITIZE_NUMBER_INT);
            $this->stok = filter_var($this->stok, FILTER_SANITIZE_NUMBER_INT);
            $this->kategori = htmlspecialchars(strip_tags($this->kategori));
            $this->deskripsi = htmlspecialchars(strip_tags($this->deskripsi));
            $this->gambar = htmlspecialchars(strip_tags($this->gambar));
            
            // Bind parameters
            $stmt->bindParam(':nama', $this->nama);
            $stmt->bindParam(':harga', $this->harga);
            $stmt->bindParam(':stok', $this->stok);
            $stmt->bindParam(':kategori', $this->kategori);
            $stmt->bindParam(':deskripsi', $this->deskripsi);
            $stmt->bindParam(':gambar', $this->gambar);
            
            if ($stmt->execute()) {
                $this->id = $this->conn->lastInsertId();
                return true;
            }
            return false;
        } catch (\PDOException $e) {
            error_log("Error Product::create: " . $e->getMessage());
            return false;
        }
    }

    /**
     * {@inheritdoc}
     * 
     * Mengupdate data produk yang sudah ada.
     * Melakukan sanitasi input sebelum update.
     * 
     * @return bool True jika berhasil, false jika gagal
     * 
     * Contoh:
     * ```
     * $product->getById(1);
     * $product->setHarga(30000)
     *         ->setStok(150);
     * if ($product->update()) {
     *     echo "Produk berhasil diupdate";
     * }
     * ```
     */
    public function update() {
        try {
            $query = 'UPDATE ' . $this->table . ' 
                      SET nama = :nama, 
                          harga = :harga, 
                          stok = :stok, 
                          kategori = :kategori, 
                          deskripsi = :deskripsi, 
                          gambar = :gambar,
                          updated_at = NOW()
                      WHERE id = :id';
            
            $stmt = $this->conn->prepare($query);
            
            // Sanitize input
            $this->nama = htmlspecialchars(strip_tags($this->nama));
            $this->harga = filter_var($this->harga, FILTER_SANITIZE_NUMBER_INT);
            $this->stok = filter_var($this->stok, FILTER_SANITIZE_NUMBER_INT);
            $this->kategori = htmlspecialchars(strip_tags($this->kategori));
            $this->deskripsi = htmlspecialchars(strip_tags($this->deskripsi));
            $this->gambar = htmlspecialchars(strip_tags($this->gambar));
            $this->id = filter_var($this->id, FILTER_SANITIZE_NUMBER_INT);
            
            // Bind parameters
            $stmt->bindParam(':nama', $this->nama);
            $stmt->bindParam(':harga', $this->harga);
            $stmt->bindParam(':stok', $this->stok);
            $stmt->bindParam(':kategori', $this->kategori);
            $stmt->bindParam(':deskripsi', $this->deskripsi);
            $stmt->bindParam(':gambar', $this->gambar);
            $stmt->bindParam(':id', $this->id);
            
            return $stmt->execute();
        } catch (\PDOException $e) {
            error_log("Error Product::update: " . $e->getMessage());
            return false;
        }
    }

    /**
     * {@inheritdoc}
     * 
     * Menghapus produk berdasarkan ID.
     * File gambar terkait juga akan dihapus.
     * 
     * @param int $id ID produk yang akan dihapus
     * @return bool True jika berhasil, false jika gagal
     * 
     * Contoh:
     * ```
     * if ($product->delete(1)) {
     *     echo "Produk berhasil dihapus";
     * }
     * ```
     */
    public function delete($id) {
        try {
            // Hapus file gambar terlebih dahulu
            $this->deleteImage($id);
            
            // Hapus data
            $query = 'DELETE FROM ' . $this->table . ' WHERE id = :id';
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            return $stmt->execute();
        } catch (\PDOException $e) {
            error_log("Error Product::delete: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Menghapus file gambar produk
     * 
     * Method private untuk menghapus file gambar dari server
     * ketika produk dihapus.
     * 
     * @param int $id ID produk
     * @return bool True jika berhasil menghapus file atau file tidak ada, false jika gagal
     */
    private function deleteImage($id) {
        $query = 'SELECT gambar FROM ' . $this->table . ' WHERE id = :id';
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($row && !empty($row['gambar'])) {
            $file_path = __DIR__ . "/../../uploads/" . $row['gambar'];
            if (file_exists($file_path)) {
                return unlink($file_path);
            }
        }
        return false;
    }

    /**
     * Mendapatkan produk berdasarkan kategori
     * 
     * Mengambil semua produk yang termasuk dalam kategori tertentu.
     * 
     * @param string $kategori Nama kategori
     * @return PDOStatement|false Statement PDO jika berhasil, false jika gagal
     * 
     * Contoh:
     * ```
     * $products = $product->getByKategori('Canang');
     * while ($row = $products->fetch(PDO::FETCH_ASSOC)) {
     *     echo $row['nama'];
     * }
     * ```
     */
    public function getByKategori($kategori) {
        try {
            $query = 'SELECT * FROM ' . $this->table . ' WHERE kategori = :kategori ORDER BY id DESC';
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':kategori', $kategori);
            $stmt->execute();
            return $stmt;
        } catch (\PDOException $e) {
            error_log("Error Product::getByKategori: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Mencari produk berdasarkan nama
     * 
     * Pencarian produk dengan keyword pada field nama.
     * Menggunakan LIKE %keyword% untuk partial matching.
     * 
     * @param string $keyword Kata kunci pencarian
     * @return PDOStatement|false Statement PDO jika berhasil, false jika gagal
     * 
     * Contoh:
     * ```
     * $products = $product->search('canang');
     * $count = $products->rowCount();
     * echo "Ditemukan $count produk";
     * ```
     */
    public function search($keyword) {
        try {
            $keyword = "%{$keyword}%";
            $query = 'SELECT * FROM ' . $this->table . ' WHERE nama LIKE :keyword ORDER BY id DESC';
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':keyword', $keyword);
            $stmt->execute();
            return $stmt;
        } catch (\PDOException $e) {
            error_log("Error Product::search: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Mendapatkan semua kategori unik
     * 
     * Mengambil daftar semua kategori yang digunakan dalam produk,
     * tanpa duplikasi.
     * 
     * @return array Daftar kategori (string), array kosong jika gagal
     * 
     * Contoh:
     * ```
     * $kategoriList = $product->getAllKategori();
     * foreach ($kategoriList as $kategori) {
     *     echo "<option value='$kategori'>$kategori</option>";
     * }
     * ```
     */
    public function getAllKategori() {
        try {
            $query = 'SELECT DISTINCT kategori FROM ' . $this->table . ' WHERE kategori IS NOT NULL AND kategori != "" ORDER BY kategori';
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_COLUMN);
        } catch (\PDOException $e) {
            error_log("Error Product::getAllKategori: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Menghitung total produk
     * 
     * Menghitung jumlah seluruh produk dalam database.
     * 
     * @return int Jumlah total produk, 0 jika gagal
     * 
     * Contoh:
     * ```
     * $totalProduk = $product->countAll();
     * echo "Total produk: $totalProduk";
     * ```
     */
    public function countAll() {
        try {
            $query = 'SELECT COUNT(*) as total FROM ' . $this->table;
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return (int)$row['total'];
        } catch (\PDOException $e) {
            error_log("Error Product::countAll: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Menghitung total stok
     * 
     * Menjumlahkan seluruh stok produk yang ada.
     * 
     * @return int Total stok semua produk, 0 jika gagal
     * 
     * Contoh:
     * ```
     * $totalStok = $product->countTotalStok();
     * echo "Total stok semua produk: $totalStok";
     * ```
     */
    public function countTotalStok() {
        try {
            $query = 'SELECT SUM(stok) as total FROM ' . $this->table;
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return (int)$row['total'];
        } catch (\PDOException $e) {
            error_log("Error Product::countTotalStok: " . $e->getMessage());
            return 0;
        }
    }

    // ==================== GETTERS & SETTERS ====================

    /**
     * Get ID produk
     * 
     * @return int|null ID produk atau null jika belum diset
     */
    public function getId() {
        return $this->id;
    }

    /**
     * Get nama produk
     * 
     * @return string Nama produk
     */
    public function getNama() {
        return $this->nama;
    }

    /**
     * Set nama produk
     * 
     * @param string $nama Nama produk
     * @return self Untuk method chaining
     */
    public function setNama($nama) {
        $this->nama = $nama;
        return $this;
    }

    /**
     * Get harga produk
     * 
     * @return float Harga produk
     */
    public function getHarga() {
        return $this->harga;
    }

    /**
     * Set harga produk
     * 
     * @param float $harga Harga produk
     * @return self Untuk method chaining
     */
    public function setHarga($harga) {
        $this->harga = $harga;
        return $this;
    }

    /**
     * Get stok produk
     * 
     * @return int Jumlah stok
     */
    public function getStok() {
        return $this->stok;
    }

    /**
     * Set stok produk
     * 
     * @param int $stok Jumlah stok
     * @return self Untuk method chaining
     */
    public function setStok($stok) {
        $this->stok = $stok;
        return $this;
    }

    /**
     * Get kategori produk
     * 
     * @return string|null Kategori produk atau null jika tidak ada
     */
    public function getKategori() {
        return $this->kategori;
    }

    /**
     * Set kategori produk
     * 
     * @param string|null $kategori Kategori produk
     * @return self Untuk method chaining
     */
    public function setKategori($kategori) {
        $this->kategori = $kategori;
        return $this;
    }

    /**
     * Get deskripsi produk
     * 
     * @return string|null Deskripsi produk atau null jika tidak ada
     */
    public function getDeskripsi() {
        return $this->deskripsi;
    }

    /**
     * Set deskripsi produk
     * 
     * @param string|null $deskripsi Deskripsi produk
     * @return self Untuk method chaining
     */
    public function setDeskripsi($deskripsi) {
        $this->deskripsi = $deskripsi;
        return $this;
    }

    /**
     * Get gambar produk
     * 
     * @return string|null Nama file gambar atau null jika tidak ada
     */
    public function getGambar() {
        return $this->gambar;
    }

    /**
     * Set gambar produk
     * 
     * @param string|null $gambar Nama file gambar
     * @return self Untuk method chaining
     */
    public function setGambar($gambar) {
        $this->gambar = $gambar;
        return $this;
    }

    /**
     * Get harga format rupiah
     * 
     * Mengembalikan harga dalam format mata uang Rupiah.
     * Contoh: Rp 25.000
     * 
     * @return string Harga dalam format Rupiah
     */
    public function getHargaFormat() {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }

    /**
     * Cek apakah stok tersedia
     * 
     * @return bool True jika stok > 0, false jika stok <= 0
     */
    public function isStokTersedia() {
        return $this->stok > 0;
    }

    /**
     * Cek apakah stok menipis
     * 
     * Memeriksa apakah stok masih tersedia namun sudah di bawah batas.
     * 
     * @param int $batas Batas minimal stok (default 5)
     * @return bool True jika stok > 0 dan <= batas
     */
    public function isStokMenipis($batas = 5) {
        return $this->stok > 0 && $this->stok <= $batas;
    }

    /**
     * Get status stok
     * 
     * Mengembalikan status stok dalam bentuk teks:
     * - "Habis" jika stok <= 0
     * - "Menipis" jika stok <= 5
     * - "Tersedia" jika stok > 5
     * 
     * @return string Status stok
     */
    public function getStatusStok() {
        if ($this->stok <= 0) {
            return 'Habis';
        } elseif ($this->stok <= 5) {
            return 'Menipis';
        } else {
            return 'Tersedia';
        }
    }

    /**
     * Get badge class untuk stok
     * 
     * Mengembalikan class CSS Bootstrap untuk badge stok:
     * - bg-danger untuk stok habis
     * - bg-warning untuk stok menipis
     * - bg-success untuk stok tersedia
     * 
     * @return string Class CSS Bootstrap
     */
    public function getStokBadgeClass() {
        if ($this->stok <= 0) {
            return 'bg-danger';
        } elseif ($this->stok <= 5) {
            return 'bg-warning';
        } else {
            return 'bg-success';
        }
    }

    /**
     * Magic method untuk representasi string
     * 
     * @return string Representasi string dari objek Product
     */
    public function __toString() {
        return sprintf(
            "Product: %s (ID: %d) - Harga: %s, Stok: %d",
            $this->nama ?? 'N/A',
            $this->id ?? 0,
            $this->getHargaFormat(),
            $this->stok ?? 0
        );
    }

    /**
     * Magic method untuk debugging
     * 
     * @return array Data untuk debugging
     */
    public function __debugInfo() {
        return [
            'id' => $this->id,
            'nama' => $this->nama,
            'harga' => $this->harga,
            'stok' => $this->stok,
            'kategori' => $this->kategori,
            'deskripsi' => substr($this->deskripsi, 0, 50) . '...',
            'gambar' => $this->gambar,
            'created_at' => $this->created_at
        ];
    }
}
?>