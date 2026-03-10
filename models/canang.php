<?php
/**
 * Canang Model (Inheritance dari Product)
 * 
 * Model khusus untuk menangani produk canang dengan fitur-fitur spesifik
 * yang membedakannya dari produk biasa. Mengimplementasikan inheritance
 * dari class Product dan menambahkan fungsionalitas khusus canang.
 * 
 * @package PandeCanang\Models
 * @author I Putu Pande Agus Krisna Wirata Putra
 * @version 1.0.0
 */

namespace PandeCanang\Models;

use PDO;

/**
 * Class Canang
 * Khusus untuk produk canang dengan fitur tambahan
 * 
 * Class ini merupakan turunan (inheritance) dari class Product dengan
 * penambahan fitur-fitur khusus untuk produk canang seperti:
 * - Jenis canang (Canang Sari, Harian, Upacara, dll)
 * - Komposisi bahan pembuatan canang
 * - Kategori upacara (biasa/besar)
 * - Deskripsi lengkap dengan spesifikasi canang
 * 
 * Class ini mendemonstrasikan konsep OOP:
 * - Inheritance: extends dari class Product
 * - Polymorphism: override method getById() dan create()
 * - Overloading: menggunakan __call() untuk method dinamis
 * - Encapsulation: property private dengan getter/setter
 * 
 * @extends Product
 * 
 * Contoh Penggunaan:
 * ```
 * // Membuat objek Canang
 * $canang = new Canang($db, 'Canang Sari');
 * 
 * // Menggunakan method dari parent
 * $canang->setNama('Canang Sari Mekar');
 * $canang->setHarga(25000);
 * 
 * // Menggunakan method khusus canang
 * $canang->setJenisCanang('Canang Upacara');
 * $info = $canang->getInfoLengkap();
 * 
 * // Menggunakan method overloading
 * $diskon = $canang->getHargaDiskon(20); // Diskon 20%
 * echo $diskon['harga_diskon'];
 * ```
 */
class Canang extends Product {
    
    /** @var string Jenis canang (misal: Canang Sari, Canang Harian, dll) */
    private $jenisCanang;
    
    /** @var array Bahan-bahan yang digunakan dalam pembuatan canang */
    private $bahan = [];
    
    /** @var bool Status apakah canang digunakan untuk upacara besar */
    private $untukUpacaraBesar = false;
    
    /** @var array Daftar semua jenis canang yang tersedia dengan deskripsinya */
    const JENIS_CANANG = [
        'Canang Sari' => 'Canang untuk sembahyang sehari-hari (bunga, porosan, dll)',
        'Canang Harian' => 'Canang untuk persembahan harian di merajan/sanggah',
        'Canang Upacara' => 'Canang untuk upacara adat dan piodalan',
        'Canang Besar' => 'Canang untuk upacara besar (pitra yadnya, dewa yadnya)',
        'Canang Rajahan' => 'Canang dengan rajahan khusus untuk upacara tertentu',
        'Lain-lain' => 'Jenis canang lainnya sesuai kebutuhan'
    ];
    
    /** @var array Mapping bahan berdasarkan jenis canang */
    const BAHAN_BY_JENIS = [
        'Canang Sari' => ['Bunga', 'Porosan', 'Kain Kuning', 'Kepeng'],
        'Canang Harian' => ['Bunga', 'Porosan', 'Kain', 'Kepeng', 'Dupa'],
        'Canang Upacara' => ['Bunga Pilihan', 'Porosan', 'Kain Kuning', 'Kepeng', 'Dupa', 'Banten'],
        'Canang Besar' => ['Bunga Langka', 'Porosan', 'Kain Sutra', 'Kepeng', 'Dupa', 'Banten', 'Rajahan'],
        'Canang Rajahan' => ['Bunga', 'Porosan', 'Kain Khusus', 'Kepeng', 'Rajahan'],
        'Lain-lain' => ['Bunga', 'Porosan', 'Kain', 'Kepeng']
    ];
    
    /**
     * Constructor
     * 
     * Menginisialisasi objek Canang dengan koneksi database
     * dan jenis canang (opsional).
     * 
     * @param PDO $db Koneksi database PDO
     * @param string $jenisCanang Jenis canang (opsional, default: '')
     * 
     * Contoh:
     * ```
     * $canang = new Canang($db, 'Canang Sari');
     * $canang2 = new Canang($db); // Tanpa menentukan jenis
     * ```
     */
    public function __construct($db, $jenisCanang = '') {
        parent::__construct($db);
        $this->jenisCanang = $jenisCanang;
        if (!empty($jenisCanang)) {
            $this->setBahanByJenis();
        }
    }
    
    /**
     * Override method getById (Polymorphism)
     * 
     * Mengambil data canang berdasarkan ID dengan logika khusus:
     * - Memanggil method parent untuk mendapatkan data dasar
     * - Menentukan jenis canang berdasarkan kategori
     * - Mengisi bahan berdasarkan jenis canang
     * - Menentukan status upacara besar
     * 
     * @param int $id ID produk canang
     * @return bool True jika data ditemukan, false jika tidak
     * 
     * Contoh:
     * ```
     * if ($canang->getById(1)) {
     *     echo $canang->getJenisCanang(); // Output: Canang Sari
     * }
     * ```
     */
    public function getById($id) {
        $result = parent::getById($id);
        
        if ($result) {
            // Set jenis canang berdasarkan kategori
            $this->jenisCanang = $this->getKategori();
            
            // Tentukan bahan berdasarkan jenis
            $this->setBahanByJenis();
            
            // Tentukan apakah untuk upacara besar
            $this->untukUpacaraBesar = ($this->jenisCanang == 'Canang Besar' || $this->jenisCanang == 'Canang Upacara');
            
            // Log untuk debugging
            error_log("Canang loaded - ID: {$id}, Jenis: {$this->jenisCanang}, Upacara Besar: " . ($this->untukUpacaraBesar ? 'Ya' : 'Tidak'));
        }
        
        return $result;
    }
    
    /**
     * Override method create (Polymorphism)
     * 
     * Menyimpan data canang baru dengan validasi khusus:
     * - Memvalidasi jenis canang harus ada
     * - Memeriksa apakah jenis canang valid (terdaftar di konstanta)
     * - Memanggil method parent untuk penyimpanan
     * 
     * @return bool True jika berhasil disimpan, false jika gagal
     * 
     * Contoh:
     * ```
     * $canang->setNama('Canang Sari Mekar');
     * $canang->setJenisCanang('Canang Sari');
     * if ($canang->create()) {
     *     echo "Canang berhasil disimpan";
     * }
     * ```
     */
    public function create() {
        // Validasi khusus untuk canang
        if (empty($this->jenisCanang)) {
            $this->jenisCanang = $this->getKategori();
        }
        
        if (!array_key_exists($this->jenisCanang, self::JENIS_CANANG)) {
            error_log("Error: Jenis canang tidak valid - " . $this->jenisCanang);
            return false;
        }
        
        // Set kategori sama dengan jenis canang
        $this->setKategori($this->jenisCanang);
        
        return parent::create();
    }
       
    /**
     * Overloading dengan magic method __call
     * 
     * Menangani pemanggilan method yang tidak didefinisikan secara eksplisit.
     * Mendukung method dinamis seperti:
     * - getHargaDiskon(n) : Menghitung harga setelah diskon
     * - getInfoLengkap() : Mendapatkan informasi lengkap canang
     * 
     * @param string $name Nama method yang dipanggil
     * @param array $arguments Array argumen yang diberikan
     * @return mixed Hasil dari method yang dipanggil
     * 
     * Contoh:
     * ```
     * // Method getHargaDiskon dengan parameter
     * $diskon = $canang->getHargaDiskon(15); // Diskon 15%
     * 
     * // Method getInfoLengkap tanpa parameter
     * $info = $canang->getInfoLengkap();
     * ```
     */
    public function __call($name, $arguments) {
        // Method getHargaDiskon - menghitung harga setelah diskon
        if (strpos($name, 'getHargaDiskon') === 0) {
            $diskon = isset($arguments[0]) ? (int)$arguments[0] : 10;
            $harga = $this->getHarga();
            
            // Validasi diskon (0-100)
            if ($diskon < 0 || $diskon > 100) {
                $diskon = 10;
            }
            
            $hargaDiskon = $harga - ($harga * $diskon / 100);
            
            return [
                'harga_awal' => $harga,
                'harga_awal_format' => 'Rp ' . number_format($harga, 0, ',', '.'),
                'diskon' => $diskon . '%',
                'harga_diskon' => $hargaDiskon,
                'harga_diskon_format' => 'Rp ' . number_format($hargaDiskon, 0, ',', '.'),
                'hemat' => $harga - $hargaDiskon,
                'hemat_format' => 'Rp ' . number_format($harga - $hargaDiskon, 0, ',', '.')
            ];
        }
        
        // Method getInfoLengkap - mendapatkan informasi lengkap canang
        if ($name == 'getInfoLengkap') {
            return [
                'id' => $this->getId(),
                'nama' => $this->getNama(),
                'jenis' => $this->jenisCanang,
                'deskripsi_jenis' => self::JENIS_CANANG[$this->jenisCanang] ?? '',
                'harga' => $this->getHarga(),
                'harga_format' => $this->getHargaFormat(),
                'stok' => $this->getStok(),
                'status_stok' => $this->getStatusStok(),
                'bahan' => $this->bahan,
                'bahan_string' => implode(', ', $this->bahan),
                'untuk_upacara_besar' => $this->untukUpacaraBesar,
                'kategori' => $this->getKategori(),
                'deskripsi' => $this->getDeskripsi()
            ];
        }
        
        // Method getBahan - mendapatkan daftar bahan
        if ($name == 'getBahan') {
            return $this->bahan;
        }
        
        // Trigger error jika method tidak ditemukan
        trigger_error("Method $name tidak ditemukan di class Canang", E_USER_WARNING);
        return null;
    }
    
    /**
     * Get deskripsi lengkap canang
     * 
     * Menggabungkan deskripsi umum dengan informasi spesifik canang
     * seperti jenis, bahan, dan status upacara besar.
     * 
     * @return string Deskripsi lengkap dalam format teks
     * 
     * Contoh:
     * ```
     * echo $canang->getDeskripsiLengkap();
     * // Output:
     * // Canang sari dengan bunga segar
     * //
     * // Jenis: Canang Sari
     * // Bahan: Bunga, Porosan, Kain Kuning, Kepeng
     * ```
     */
    public function getDeskripsiLengkap() {
        $deskripsi = $this->getDeskripsi();
        $jenis = $this->jenisCanang;
        
        $deskripsiLengkap = $deskripsi . "\n\n";
        $deskripsiLengkap .= "Jenis: " . $jenis . "\n";
        $deskripsiLengkap .= "Bahan: " . implode(', ', $this->bahan) . "\n";
        
        if ($this->untukUpacaraBesar) {
            $deskripsiLengkap .= "✓ Cocok untuk upacara besar (termasuk pitra yadnya/dewa yadnya)";
        } else {
            $deskripsiLengkap .= "✓ Untuk upacara sehari-hari";
        }
        
        return $deskripsiLengkap;
    }
    
    /**
     * Get semua jenis canang (static method)
     * 
     * Mengembalikan daftar semua jenis canang yang tersedia
     * beserta deskripsinya.
     * 
     * @return array Array jenis canang dengan deskripsi
     * 
     * Contoh:
     * ```
     * $jenisCanang = Canang::getSemuaJenis();
     * foreach ($jenisCanang as $jenis => $deskripsi) {
     *     echo "$jenis: $deskripsi\n";
     * }
     * ```
     */
    public static function getSemuaJenis() {
        return self::JENIS_CANANG;
    }
    
    /**
     * Get jenis canang
     * 
     * @return string Jenis canang saat ini
     */
    public function getJenisCanang() {
        return $this->jenisCanang;
    }
    
    /**
     * Set jenis canang
     * 
     * Mengubah jenis canang dan secara otomatis:
     * - Memperbarui kategori (parent)
     * - Mengisi bahan berdasarkan jenis yang dipilih
     * - Memperbarui status upacara besar
     * 
     * @param string $jenisCanang Jenis canang baru
     * @return self Untuk method chaining
     * 
     * Contoh:
     * ```
     * $canang->setJenisCanang('Canang Besar')
     *        ->setHarga(50000)
     *        ->setStok(10);
     * ```
     */
    public function setJenisCanang($jenisCanang) {
        if (array_key_exists($jenisCanang, self::JENIS_CANANG)) {
            $this->jenisCanang = $jenisCanang;
            $this->setKategori($jenisCanang);
            $this->setBahanByJenis();
            $this->untukUpacaraBesar = ($jenisCanang == 'Canang Besar' || $jenisCanang == 'Canang Upacara');
        }
        return $this;
    }
    
    /**
     * Set bahan berdasarkan jenis canang
     * 
     * Method private untuk mengisi array bahan sesuai dengan
     * jenis canang yang dipilih.
     * 
     * @return void
     */
    private function setBahanByJenis() {
        if (isset(self::BAHAN_BY_JENIS[$this->jenisCanang])) {
            $this->bahan = self::BAHAN_BY_JENIS[$this->jenisCanang];
        } else {
            $this->bahan = ['Bunga', 'Porosan', 'Kain', 'Kepeng'];
        }
    }
    
    /**
     * Cek apakah untuk upacara besar
     * 
     * @return bool True jika canang untuk upacara besar
     */
    public function isUntukUpacaraBesar() {
        return $this->untukUpacaraBesar;
    }
    
    /**
     * Tambah bahan canang
     * 
     * Menambahkan bahan baru ke dalam komposisi canang
     * 
     * @param string $bahan Nama bahan yang akan ditambahkan
     * @return self Untuk method chaining
     * 
     * Contoh:
     * ```
     * $canang->tambahBahan('Daun Dapdap')
     *        ->tambahBahan('Kelapa Muda');
     * ```
     */
    public function tambahBahan($bahan) {
        if (!in_array($bahan, $this->bahan)) {
            $this->bahan[] = $bahan;
        }
        return $this;
    }
    
    /**
     * Hapus bahan canang
     * 
     * Menghapus bahan dari komposisi canang
     * 
     * @param string $bahan Nama bahan yang akan dihapus
     * @return self Untuk method chaining
     */
    public function hapusBahan($bahan) {
        $key = array_search($bahan, $this->bahan);
        if ($key !== false) {
            unset($this->bahan[$key]);
            $this->bahan = array_values($this->bahan); // Reindex array
        }
        return $this;
    }
    
    /**
     * Magic method untuk representasi string
     * 
     * @return string Representasi string dari objek Canang
     */
    public function __toString() {
        return sprintf(
            "Canang: %s (%s) - Stok: %d, Harga: %s",
            $this->getNama(),
            $this->jenisCanang,
            $this->getStok(),
            $this->getHargaFormat()
        );
    }
    
    /**
     * Magic method untuk debugging
     * 
     * @return array Data untuk debugging
     */
    public function __debugInfo() {
        return [
            'id' => $this->getId(),
            'nama' => $this->getNama(),
            'jenis_canang' => $this->jenisCanang,
            'harga' => $this->getHarga(),
            'stok' => $this->getStok(),
            'bahan' => $this->bahan,
            'upacara_besar' => $this->untukUpacaraBesar
        ];
    }
}
?>