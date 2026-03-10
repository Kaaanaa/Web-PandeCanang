<?php

require_once __DIR__ . '/../autoload.php';

use PandeCanang\Config\Database;
use PandeCanang\Models\Product;
use PandeCanang\Models\User; 

session_start();

/**
 * Class AuthController
 * Menangani autentikasi user (login dan logout)
 * 
 * Class ini mengimplementasikan controller untuk mengelola proses autentikasi
 * pengguna dalam aplikasi. Menyediakan fungsionalitas login, logout,
 * pengecekan status login, dan verifikasi role admin.
 * 
 * Fitur Utama:
 * - Login dengan validasi username dan password
 * - Logout dengan pembersihan session
 * - Session management
 * - Role-based access control (admin/user)
 * - Error handling dengan redirect messages
 * 
 * @package PandeCanang\Controllers
 * @author I Putu Pande Agus Krisna Wirata Putra
 * @version 1.0.0
 * 
 * Contoh Penggunaan:
 * ```
 * // Login process
 * if ($_POST['login']) {
 *     $auth = new AuthController();
 *     $auth->login($_POST['username'], $_POST['password']);
 * }
 * 
 * // Check authentication status
 * if (AuthController::isLoggedIn()) {
 *     // User is logged in
 *     if (AuthController::isAdmin()) {
 *         // User is admin
 *     }
 * }
 * 
 * // Logout
 * if ($_GET['logout']) {
 *     $auth = new AuthController();
 *     $auth->logout();
 * }
 * ```
 */
class AuthController {
    
    /** @var Database Instance database untuk koneksi */
    private $database;
    
    /** @var User Instance model User untuk operasi user */
    private $user;
    
    /**
     * Constructor
     * 
     * Menginisialisasi koneksi database dan model User.
     * Akan membuat koneksi ke database dan menyiapkan model User
     * untuk digunakan dalam proses autentikasi.
     * 
     * @throws PDOException Jika koneksi database gagal
     */
    public function __construct() {
        $this->database = new Database();
        $db = $this->database->connect();
        $this->user = new User($db);
    }
    
    /**
     * Proses login
     * 
     * Method untuk memproses login user dengan validasi:
     * - Memeriksa username dan password tidak kosong
     * - Memverifikasi kredensial melalui model User
     * - Menyimpan data user ke session jika berhasil
     * - Redirect ke dashboard atau kembali ke login dengan pesan error
     * 
     * @param string $username Username yang dimasukkan user
     * @param string $password Password yang dimasukkan user
     * @return void Redirect ke halaman yang sesuai
     * 
     * Contoh:
     * ```
     * $auth->login('johndoe', 'password123');
     * // Jika sukses: redirect ke dashboard
     * // Jika gagal: redirect ke login dengan pesan error
     * ```
     */
    public function login($username, $password) {
        // Validasi input tidak kosong
        if (empty($username) || empty($password)) {
            $this->redirectWithError("Username dan password harus diisi");
        }
        
        // Coba login
        if ($this->user->login($username, $password)) {
            // Set session variables
            $_SESSION['user_id'] = $this->user->getId();
            $_SESSION['username'] = $this->user->getUsername();
            $_SESSION['nama_lengkap'] = $this->user->getNamaLengkap();
            $_SESSION['role'] = $this->user->getRole();
            $_SESSION['login_time'] = time();
            
            // Log aktivitas login (jika diperlukan)
            error_log("User login successful - Username: {$username}, Time: " . date('Y-m-d H:i:s'));
            
            // Redirect ke dashboard
            $welcomeMessage = "Selamat datang, " . $this->user->getNamaLengkap();
            header("Location: ../views/dashboard.php?success=" . urlencode($welcomeMessage));
            exit();
        } else {
            // Log percobaan login gagal
            error_log("Failed login attempt - Username: {$username}, Time: " . date('Y-m-d H:i:s'));
            $this->redirectWithError("Username atau password salah");
        }
    }
    
    /**
     * Logout
     * 
     * Method untuk memproses logout user dengan:
     * - Menghapus semua data session
     * - Menghapus session cookie
     * - Menghancurkan session
     * - Redirect ke halaman login
     * 
     * @return void Redirect ke halaman login
     * 
     * Contoh:
     * ```
     * $auth->logout();
     * // User akan di-redirect ke login.php dengan pesan sukses
     * ```
     */
    public function logout() {
        // Log aktivitas logout
        if (isset($_SESSION['username'])) {
            error_log("User logout - Username: {$_SESSION['username']}, Time: " . date('Y-m-d H:i:s'));
        }
        
        // Hapus semua session
        $_SESSION = array();
        
        // Hapus session cookie
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        // Hancurkan session
        session_destroy();
        
        // Redirect ke halaman login
        header("Location: ../views/login.php?success=" . urlencode("Berhasil logout"));
        exit();
    }
    
    /**
     * Cek apakah user sudah login
     * 
     * Method static untuk memeriksa status autentikasi user
     * berdasarkan session yang aktif.
     * 
     * @return bool True jika user sudah login, false jika belum
     * 
     * Contoh:
     * ```
     * if (AuthController::isLoggedIn()) {
     *     echo "Welcome back!";
     * } else {
     *     header("Location: login.php");
     * }
     * ```
     */
    public static function isLoggedIn() {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }
    
    /**
     * Cek apakah user adalah admin
     * 
     * Method static untuk memeriksa apakah user yang sedang login
     * memiliki role sebagai administrator.
     * 
     * @return bool True jika user adalah admin, false jika bukan
     * 
     * Contoh:
     * ```
     * if (AuthController::isAdmin()) {
     *     // Tampilkan menu admin
     *     showAdminMenu();
     * } else {
     *     // Tampilkan menu user biasa
     *     showUserMenu();
     * }
     * ```
     */
    public static function isAdmin() {
        return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
    }
    
    /**
     * Mendapatkan data user yang sedang login
     * 
     * Method static untuk mendapatkan informasi user
     * yang sedang login dari session.
     * 
     * @return array|null Array data user atau null jika tidak login
     * 
     * Contoh:
     * ```
     * $user = AuthController::getCurrentUser();
     * if ($user) {
     *     echo "Hello, " . $user['nama_lengkap'];
     * }
     * ```
     */
    public static function getCurrentUser() {
        if (self::isLoggedIn()) {
            return [
                'user_id' => $_SESSION['user_id'] ?? null,
                'username' => $_SESSION['username'] ?? null,
                'nama_lengkap' => $_SESSION['nama_lengkap'] ?? null,
                'role' => $_SESSION['role'] ?? null,
                'login_time' => $_SESSION['login_time'] ?? null
            ];
        }
        return null;
    }
    
    /**
     * Redirect dengan pesan error
     * 
     * Method private untuk redirect ke halaman login
     * dengan membawa pesan error.
     * 
     * @param string $message Pesan error yang akan ditampilkan
     * @return void Redirect ke login.php dengan parameter error
     * 
     * Contoh:
     * ```
     * $this->redirectWithError("Invalid credentials");
     * // Redirect ke: login.php?error=Invalid%20credentials
     * ```
     */
    private function redirectWithError($message) {
        header("Location: ../views/login.php?error=" . urlencode($message));
        exit();
    }
    
    /**
     * Require login
     * 
     * Method static untuk memastikan user sudah login
     * sebelum mengakses halaman tertentu. Jika belum login,
     * akan redirect ke halaman login.
     * 
     * @param string $redirectTo Halaman tujuan setelah login (opsional)
     * @return void
     * 
     * Contoh:
     * ```
     * // Di halaman yang memerlukan autentikasi
     * AuthController::requireLogin();
     * // Atau dengan redirect back
     * AuthController::requireLogin($_SERVER['REQUEST_URI']);
     * ```
     */
    public static function requireLogin($redirectTo = '') {
        if (!self::isLoggedIn()) {
            $redirect = '../views/login.php';
            if (!empty($redirectTo)) {
                $redirect .= '?redirect=' . urlencode($redirectTo);
            }
            header("Location: " . $redirect);
            exit();
        }
    }
    
    /**
     * Require admin role
     * 
     * Method static untuk memastikan user adalah admin.
     * Jika bukan admin, akan redirect ke halaman unauthorized.
     * 
     * @return void
     * 
     * Contoh:
     * ```
     * // Di halaman admin
     * AuthController::requireAdmin();
     * ```
     */
    public static function requireAdmin() {
        self::requireLogin();
        if (!self::isAdmin()) {
            header("Location: ../views/unauthorized.php");
            exit();
        }
    }
}

// Handle request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $auth = new AuthController();
    
    if (isset($_POST['login'])) {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        $auth->login($username, $password);
    }
}

if (isset($_GET['logout'])) {
    $auth = new AuthController();
    $auth->logout();
}
?>