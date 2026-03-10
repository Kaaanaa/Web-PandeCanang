<?php
/**
 * Timestamp Trait
 * 
 * Trait untuk menangani timestamp dan format tanggal/waktu dalam aplikasi.
 * Menyediakan berbagai method untuk memformat tanggal ke berbagai format
 * yang mudah dibaca, termasuk format Indonesia dan relative time.
 * 
 * @package PandeCanang\Traits
 * @author I Putu Pande Agus Krisna Wirata Putra
 * @version 1.0.0
 */

namespace PandeCanang\Traits;

/**
 * Trait untuk menangani timestamp dan format tanggal
 * 
 * Trait ini menyediakan fungsionalitas untuk memformat dan memanipulasi
 * tanggal/waktu dalam berbagai format yang user-friendly. Dapat digunakan
 * di model atau class lain yang membutuhkan penanganan timestamp.
 * 
 * Fitur Utama:
 * - Format tanggal ke format Indonesia (dd Bulan yyyy)
 * - Format datetime ke format Indonesia dengan waktu WITA
 * - Relative time (misal: "2 hari yang lalu")
 * - Getter untuk created_at dan updated_at
 * 
 * @author I Putu Pande Agus Krisna Wirata Putra
 * @version 1.0.0
 * 
 * Contoh Penggunaan:
 * ```
 * class User {
 *     use TimestampTrait;
 *     
 *     private $created_at;
 *     private $updated_at;
 *     
 *     public function displayCreatedAt() {
 *         // Menggunakan method dari trait
 *         return $this->formatDateIndonesia($this->created_at);
 *     }
 * }
 * 
 * // Atau dalam controller/view
 * $trait = new Class { use TimestampTrait; };
 * echo $trait->formatDateTimeIndonesia('2023-12-25 10:30:00');
 * // Output: 25 Desember 2023 10:30 WITA
 * 
 * echo $trait->getRelativeTime('2023-12-25 10:30:00');
 * // Output (jika sekarang 2023-12-27): 2 hari yang lalu
 * ```
 */
trait TimestampTrait {
    
    /** @var string Waktu dibuat (format: Y-m-d H:i:s) */
    protected $created_at;
    
    /** @var string Waktu diupdate (format: Y-m-d H:i:s) */
    protected $updated_at;
    
    /**
     * Format tanggal ke format Indonesia
     * 
     * Mengubah format tanggal dari database (Y-m-d H:i:s) menjadi
     * format tanggal Indonesia yang mudah dibaca: dd Bulan yyyy.
     * Contoh: 25 Desember 2023
     * 
     * @param string $date Tanggal dalam format Y-m-d H:i:s
     * @return string Tanggal terformat dalam bahasa Indonesia, atau '-' jika kosong
     * 
     * Contoh:
     * ```
     * echo $this->formatDateIndonesia('2023-12-25 10:30:00');
     * // Output: 25 Desember 2023
     * 
     * echo $this->formatDateIndonesia('');
     * // Output: -
     * ```
     */
    public function formatDateIndonesia($date) {
        if (empty($date)) {
            return '-';
        }
        
        $bulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];
        
        $timestamp = strtotime($date);
        $tgl = date('d', $timestamp);
        $bln = (int)date('m', $timestamp);
        $thn = date('Y', $timestamp);
        
        return $tgl . ' ' . $bulan[$bln] . ' ' . $thn;
    }
    
    /**
     * Format tanggal ke format datetime Indonesia
     * 
     * Mengubah format datetime dari database menjadi format lengkap
     * dengan waktu dan zona WITA (Waktu Indonesia Tengah).
     * Contoh: 25 Desember 2023 10:30 WITA
     * 
     * @param string $datetime Tanggal dalam format Y-m-d H:i:s
     * @return string Datetime terformat dalam bahasa Indonesia dengan waktu WITA, atau '-' jika kosong
     * 
     * Contoh:
     * ```
     * echo $this->formatDateTimeIndonesia('2023-12-25 10:30:00');
     * // Output: 25 Desember 2023 10:30 WITA
     * 
     * echo $this->formatDateTimeIndonesia('2024-01-01 00:00:00');
     * // Output: 1 Januari 2024 00:00 WITA
     * ```
     */
    public function formatDateTimeIndonesia($datetime) {
        if (empty($datetime)) {
            return '-';
        }
        
        $tanggal = $this->formatDateIndonesia($datetime);
        $jam = date('H:i', strtotime($datetime));
        
        return $tanggal . ' ' . $jam . ' WITA';
    }
    
    /**
     * Mendapatkan waktu relative
     * 
     * Menghitung dan memformat selisih waktu antara waktu yang diberikan
     * dengan waktu sekarang dalam format yang mudah dipahami.
     * Contoh: "2 hari yang lalu", "5 menit yang lalu"
     * 
     * Aturan relative time:
     * - < 60 detik: "X detik yang lalu"
     * - < 1 jam: "X menit yang lalu"
     * - < 1 hari: "X jam yang lalu"
     * - < 1 bulan (30 hari): "X hari yang lalu"
     * - < 1 tahun (365 hari): "X bulan yang lalu"
     * - >= 1 tahun: format tanggal Indonesia
     * 
     * @param string $datetime Waktu dalam format Y-m-d H:i:s
     * @return string Waktu relative, format Indonesia jika > 1 tahun
     * 
     * Contoh:
     * ```
     * // Jika sekarang 2023-12-27 14:00:00
     * echo $this->getRelativeTime('2023-12-27 13:55:00');
     * // Output: 5 menit yang lalu
     * 
     * echo $this->getRelativeTime('2023-12-25 10:30:00');
     * // Output: 2 hari yang lalu
     * 
     * echo $this->getRelativeTime('2022-12-25 10:30:00');
     * // Output: 25 Desember 2022 (karena > 1 tahun)
     * ```
     */
    public function getRelativeTime($datetime) {
        if (empty($datetime)) {
            return '-';
        }
        
        $time = strtotime($datetime);
        $now = time();
        $diff = $now - $time;
        
        if ($diff < 60) {
            return $diff . ' detik yang lalu';
        } elseif ($diff < 3600) {
            $menit = floor($diff / 60);
            return $menit . ' menit yang lalu';
        } elseif ($diff < 86400) {
            $jam = floor($diff / 3600);
            return $jam . ' jam yang lalu';
        } elseif ($diff < 2592000) { // 30 hari
            $hari = floor($diff / 86400);
            return $hari . ' hari yang lalu';
        } elseif ($diff < 31536000) { // 365 hari
            $bulan = floor($diff / 2592000);
            return $bulan . ' bulan yang lalu';
        } else {
            return $this->formatDateIndonesia($datetime);
        }
    }
    
    /**
     * Mendapatkan created_at
     * 
     * Mengembalikan nilai properti created_at yang berisi waktu
     * pembuatan record.
     * 
     * @return string|null Waktu pembuatan dalam format Y-m-d H:i:s, atau null jika tidak ada
     * 
     * Contoh:
     * ```
     * $created = $this->getCreatedAt();
     * if ($created) {
     *     echo "Dibuat pada: " . $this->formatDateTimeIndonesia($created);
     * }
     * ```
     */
    public function getCreatedAt() {
        return $this->created_at;
    }
    
    /**
     * Mendapatkan updated_at
     * 
     * Mengembalikan nilai properti updated_at yang berisi waktu
     * terakhir record diupdate.
     * 
     * @return string|null Waktu update dalam format Y-m-d H:i:s, atau null jika tidak ada
     * 
     * Contoh:
     * ```
     * $updated = $this->getUpdatedAt();
     * if ($updated) {
     *     echo "Terakhir diupdate: " . $this->getRelativeTime($updated);
     * }
     * ```
     */
    public function getUpdatedAt() {
        return $this->updated_at;
    }
    
    /**
     * Set created_at
     * 
     * Method untuk mengatur nilai created_at (jika diperlukan).
     * 
     * @param string $created_at Waktu pembuatan
     * @return self Untuk method chaining
     */
    public function setCreatedAt($created_at) {
        $this->created_at = $created_at;
        return $this;
    }
    
    /**
     * Set updated_at
     * 
     * Method untuk mengatur nilai updated_at (jika diperlukan).
     * 
     * @param string $updated_at Waktu update
     * @return self Untuk method chaining
     */
    public function setUpdatedAt($updated_at) {
        $this->updated_at = $updated_at;
        return $this;
    }
    
    /**
     * Mendapatkan selisih waktu antara created_at dan updated_at
     * 
     * Menghitung berapa lama waktu antara pembuatan dan update terakhir.
     * Berguna untuk analisis dan reporting.
     * 
     * @return string|null Selisih waktu dalam format yang mudah dibaca, atau null jika data tidak lengkap
     * 
     * Contoh:
     * ```
     * echo $this->getUpdateDuration();
     * // Output: 3 hari 2 jam
     * ```
     */
    public function getUpdateDuration() {
        if (empty($this->created_at) || empty($this->updated_at)) {
            return null;
        }
        
        $created = strtotime($this->created_at);
        $updated = strtotime($this->updated_at);
        $diff = $updated - $created;
        
        if ($diff < 60) {
            return $diff . ' detik';
        } elseif ($diff < 3600) {
            return floor($diff / 60) . ' menit';
        } elseif ($diff < 86400) {
            return floor($diff / 3600) . ' jam';
        } else {
            $hari = floor($diff / 86400);
            $sisaJam = floor(($diff % 86400) / 3600);
            return $hari . ' hari ' . $sisaJam . ' jam';
        }
    }
    
    /**
     * Cek apakah data baru (dibuat dalam 24 jam terakhir)
     * 
     * @return bool True jika dibuat dalam 24 jam terakhir
     * 
     * Contoh:
     * ```
     * if ($this->isNew()) {
     *     echo '<span class="badge bg-success">Baru</span>';
     * }
     * ```
     */
    public function isNew() {
        if (empty($this->created_at)) {
            return false;
        }
        
        $created = strtotime($this->created_at);
        $now = time();
        $diff = $now - $created;
        
        return $diff < 86400; // 24 jam
    }
    
    /**
     * Cek apakah baru diupdate (dalam 24 jam terakhir)
     * 
     * @return bool True jika diupdate dalam 24 jam terakhir
     * 
     * Contoh:
     * ```
     * if ($this->isUpdated()) {
     *     echo '<span class="badge bg-info">Diperbarui</span>';
     * }
     * ```
     */
    public function isUpdated() {
        if (empty($this->updated_at)) {
            return false;
        }
        
        $updated = strtotime($this->updated_at);
        $now = time();
        $diff = $now - $updated;
        
        return $diff < 86400; // 24 jam
    }
}
?>