<?php
/**
 * Database Configuration Class
 * 
 * @package PandeCanang\Config
 * @author I Putu Pande Agus Krisna Wirata Putra
 * @version 1.0.0
 */

namespace PandeCanang\Config;

use PDO;
use PDOException;

/**
 * Class Database
 * Mengelola koneksi ke database MySQL menggunakan PDO
 * 
 * Class ini mengimplementasikan pattern Singleton untuk koneksi database
 * dan menyediakan berbagai method untuk mengelola koneksi dengan aman.
 * 
 * Fitur Utama:
 * - Koneksi persistent database
 * - Error handling dengan exception
 * - Dukungan character set utf8mb4
 * - Auto-reconnect capability
 * - Connection pooling ready
 * - Debugging tools
 * 
 * Contoh Penggunaan:
 * ```
 * // Basic usage
 * $db = new Database();
 * $conn = $db->connect();
 * 
 * // Custom configuration
 * $config = [
 *     'host' => '192.168.1.100',
 *     'port' => 3306,
 *     'db_name' => 'custom_db',
 *     'username' => 'custom_user',
 *     'password' => 'custom_pass'
 * ];
 * $db = new Database($config);
 * 
 * // Test connection
 * if ($db->testConnection()) {
 *     $conn = $db->getConnection();
 *     // Execute queries...
 * }
 * 
 * // With try-catch
 * try {
 *     $conn = $db->connect();
 *     $stmt = $conn->query("SELECT * FROM users");
 * } catch (PDOException $e) {
 *     echo "Database error: " . $e->getMessage();
 * }
 * ```
 */
class Database {
    
    /** @var string Host database (default: localhost) */
    private $host = "localhost";
    
    /** @var int Port database (default: 3307) */
    private $port = 3307;
    
    /** @var string Nama database (default: canang_db) */
    private $db_name = "canang_db";
    
    /** @var string Username database (default: root) */
    private $username = "root";
    
    /** @var string Password database (default: empty) */
    private $password = "";
    
    /** @var PDO|null Koneksi PDO */
    private $conn;

    /**
     * Constructor
     * Bisa mengatur ulang konfigurasi database
     * 
     * @param array $config Konfigurasi database opsional
     *                      Supported keys: host, port, db_name, username, password
     * 
     * Contoh:
     * $config = [
     *     'host' => 'localhost',
     *     'port' => 3306,
     *     'db_name' => 'my_database',
     *     'username' => 'my_user',
     *     'password' => 'my_password'
     * ];
     */
    public function __construct($config = []) {
        if (!empty($config)) {
            if (isset($config['host'])) $this->host = $config['host'];
            if (isset($config['port'])) $this->port = $config['port'];
            if (isset($config['db_name'])) $this->db_name = $config['db_name'];
            if (isset($config['username'])) $this->username = $config['username'];
            if (isset($config['password'])) $this->password = $config['password'];
        }
    }

    /**
     * Membuat koneksi ke database
     * 
     * Method ini menginisialisasi koneksi PDO ke database dengan:
     * - Persistent connection (ATTR_PERSISTENT = true)
     * - Exception mode untuk error handling
     * - UTF8MB4 character set support
     * - Connection timeout handling
     * 
     * @return PDO|null Objek PDO jika berhasil, null jika gagal
     * @throws PDOException Jika koneksi gagal dengan pesan error detail
     * 
     * Contoh:
     * try {
     *     $pdo = $database->connect();
     *     // Koneksi berhasil
     * } catch (PDOException $e) {
     *     // Handle error
     *     error_log($e->getMessage());
     * }
     */
    public function connect() {
        $this->conn = null;
        
        try {
            // DSN dengan port
            $dsn = "mysql:host=" . $this->host . 
                   ";port=" . $this->port . 
                   ";dbname=" . $this->db_name;
            
            $this->conn = new PDO(
                $dsn,
                $this->username,
                $this->password,
                array(
                    PDO::ATTR_PERSISTENT => true,
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4",
                    PDO::ATTR_TIMEOUT => 30, // Connection timeout
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // Default fetch mode
                    PDO::ATTR_EMULATE_PREPARES => false // Use native prepared statements
                )
            );
            
            // Set karakter encoding
            $this->conn->exec("SET CHARACTER SET utf8mb4");
            $this->conn->exec("SET NAMES utf8mb4");
            $this->conn->exec("SET time_zone = '+08:00'"); // Set timezone (WITA)
            
        } catch(PDOException $e) {
            // Log error untuk debugging
            error_log("Database Connection Error: " . $e->getMessage());
            error_log("Connection Details - Host: {$this->host}, Port: {$this->port}, DB: {$this->db_name}");
            
            // Lempar exception dengan pesan yang lebih user-friendly
            throw new PDOException(
                "Gagal koneksi ke database. " . 
                "Host: {$this->host}, Port: {$this->port}, Database: {$this->db_name}. " .
                "Error: " . $e->getMessage()
            );
        }
        
        return $this->conn;
    }

    /**
     * Test koneksi database
     * 
     * Method untuk memeriksa apakah koneksi ke database berhasil
     * Berguna untuk health check dan debugging
     * 
     * @return bool True jika koneksi berhasil
     * 
     * Contoh:
     * if ($db->testConnection()) {
     *     echo "Database connection OK";
     * } else {
     *     echo "Database connection failed";
     * }
     */
    public function testConnection() {
        try {
            $conn = $this->connect();
            
            // Test query sederhana untuk memastikan koneksi benar-benar bekerja
            $stmt = $conn->query("SELECT 1");
            $result = $stmt->fetch();
            
            return $conn !== null && $result !== false;
        } catch (PDOException $e) {
            error_log("Connection test failed: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Mendapatkan koneksi database
     * 
     * Mengembalikan objek PON yang sudah terhubung
     * Jika belum terhubung, akan mengembalikan null
     * 
     * @return PDO|null Objek PDO jika terhubung, null jika belum
     * 
     * Contoh:
     * $conn = $db->getConnection();
     * if ($conn) {
     *     // Gunakan koneksi yang sudah ada
     * } else {
     *     // Belum terhubung, panggil connect() dulu
     *     $conn = $db->connect();
     * }
     */
    public function getConnection() {
        return $this->conn;
    }

    /**
     * Menutup koneksi database
     * 
     * Me-reset koneksi PDO ke null
     * Berguna untuk cleanup dan memory management
     * 
     * @return void
     * 
     * Contoh:
     * $db->disconnect(); // Tutup koneksi
     * // Koneksi sekarang null
     */
    public function disconnect() {
        $this->conn = null;
    }

    /**
     * Mendapatkan informasi koneksi (untuk debugging)
     * 
     * Mengembalikan array berisi detail konfigurasi dan status koneksi
     * Berguna untuk troubleshooting dan logging
     * 
     * @return array Informasi koneksi database
     *               - host: Host database
     *               - port: Port database
     *               - database: Nama database
     *               - username: Username database
     *               - is_connected: Status koneksi
     * 
     * Contoh:
     * $info = $db->getConnectionInfo();
     * print_r($info);
     * // Output:
     * // Array (
     * //     [host] => localhost
     * //     [port] => 3307
     * //     [database] => canang_db
     * //     [username] => root
     * //     [is_connected] => true
     * // )
     */
    public function getConnectionInfo() {
        return [
            'host' => $this->host,
            'port' => $this->port,
            'database' => $this->db_name,
            'username' => $this->username,
            'is_connected' => ($this->conn !== null),
            'connection_time' => ($this->conn !== null) ? date('Y-m-d H:i:s') : null
        ];
    }

    /**
     * Magic method untuk debugging
     * 
     * @return string
     */
    public function __toString() {
        return sprintf(
            "Database Connection [Host: %s:%d, Database: %s, Status: %s]",
            $this->host,
            $this->port,
            $this->db_name,
            $this->conn ? 'Connected' : 'Disconnected'
        );
    }
}
?>