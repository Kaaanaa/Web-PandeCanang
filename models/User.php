<?php
/**
 * User Model
 * 
 * @package PandeCanang\Models
 * @author I Putu Pande Agus Krisna Wirata Putra
 * @version 1.0.0
 */

namespace PandeCanang\Models;

use PDO;

/**
 * Class User
 * Model untuk mengelola data user/admin
 */
class User {
    
    /** @var PDO Koneksi database */
    private $conn;
    
    /** @var string Nama tabel */
    private $table = 'users';
    
    /** @var int|null ID user */
    private $id;
    
    /** @var string Username */
    private $username;
    
    /** @var string Password (hashed) */
    private $password;
    
    /** @var string Nama lengkap */
    private $nama_lengkap;
    
    /** @var string Email */
    private $email;
    
    /** @var string Role (admin, operator) */
    private $role = 'admin';
    
    /** @var bool Status aktif */
    private $is_active = true;
    
    /**
     * Constructor
     * 
     * @param PDO $db Koneksi database
     */
    public function __construct($db) {
        $this->conn = $db;
    }
    
    /**
     * Login user
     * 
     * @param string $username Username
     * @param string $password Password (plain)
     * @return bool
     */
    public function login($username, $password) {
        try {
            $query = 'SELECT * FROM ' . $this->table . ' 
                      WHERE username = :username AND is_active = 1 
                      LIMIT 0,1';
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':username', $username);
            $stmt->execute();
            
            if ($stmt->rowCount() > 0) {
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                
                // Verifikasi password
                if (md5($password) === $row['password']) {
                    $this->id = $row['id'];
                    $this->username = $row['username'];
                    $this->nama_lengkap = $row['nama_lengkap'];
                    $this->email = $row['email'];
                    $this->role = $row['role'];
                    
                    // Update last login
                    $this->updateLastLogin();
                    
                    return true;
                }
            }
            return false;
        } catch (\PDOException $e) {
            error_log("Error User::login: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update last login
     * 
     * @return bool
     */
    private function updateLastLogin() {
        try {
            $query = 'UPDATE ' . $this->table . ' SET last_login = NOW() WHERE id = :id';
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $this->id);
            return $stmt->execute();
        } catch (\PDOException $e) {
            error_log("Error User::updateLastLogin: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Register user baru
     * 
     * @return bool
     */
    public function register() {
        try {
            // Cek username sudah ada
            if ($this->usernameExists($this->username)) {
                return false;
            }
            
            $query = 'INSERT INTO ' . $this->table . ' 
                      SET username = :username,
                          password = :password,
                          nama_lengkap = :nama_lengkap,
                          email = :email,
                          role = :role,
                          created_at = NOW()';
            
            $stmt = $this->conn->prepare($query);
            
            // Hash password
            $hashed_password = md5($this->password);
            
            $stmt->bindParam(':username', $this->username);
            $stmt->bindParam(':password', $hashed_password);
            $stmt->bindParam(':nama_lengkap', $this->nama_lengkap);
            $stmt->bindParam(':email', $this->email);
            $stmt->bindParam(':role', $this->role);
            
            if ($stmt->execute()) {
                $this->id = $this->conn->lastInsertId();
                return true;
            }
            return false;
        } catch (\PDOException $e) {
            error_log("Error User::register: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Cek apakah username sudah ada
     * 
     * @param string $username
     * @return bool
     */
    public function usernameExists($username) {
        $query = 'SELECT id FROM ' . $this->table . ' WHERE username = :username';
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }
    
    /**
     * Logout
     * 
     * @return void
     */
    public function logout() {
        session_destroy();
    }
    
    // ==================== GETTERS & SETTERS ====================
    
    /**
     * Get ID user
     * 
     * @return int|null
     */
    public function getId() {
        return $this->id;
    }
    
    /**
     * Get username
     * 
     * @return string
     */
    public function getUsername() {
        return $this->username;
    }
    
    /**
     * Set username
     * 
     * @param string $username
     * @return self
     */
    public function setUsername($username) {
        $this->username = htmlspecialchars(strip_tags($username));
        return $this;
    }
    
    /**
     * Get password
     * 
     * @return string
     */
    public function getPassword() {
        return $this->password;
    }
    
    /**
     * Set password
     * 
     * @param string $password
     * @return self
     */
    public function setPassword($password) {
        $this->password = $password;
        return $this;
    }
    
    /**
     * Get nama lengkap
     * 
     * @return string
     */
    public function getNamaLengkap() {
        return $this->nama_lengkap;
    }
    
    /**
     * Set nama lengkap
     * 
     * @param string $nama_lengkap
     * @return self
     */
    public function setNamaLengkap($nama_lengkap) {
        $this->nama_lengkap = htmlspecialchars(strip_tags($nama_lengkap));
        return $this;
    }
    
    /**
     * Get email
     * 
     * @return string
     */
    public function getEmail() {
        return $this->email;
    }
    
    /**
     * Set email
     * 
     * @param string $email
     * @return self
     */
    public function setEmail($email) {
        $this->email = htmlspecialchars(strip_tags($email));
        return $this;
    }
    
    /**
     * Get role
     * 
     * @return string
     */
    public function getRole() {
        return $this->role;
    }
    
    /**
     * Set role
     * 
     * @param string $role
     * @return self
     */
    public function setRole($role) {
        $allowed_roles = ['admin', 'operator'];
        if (in_array($role, $allowed_roles)) {
            $this->role = $role;
        }
        return $this;
    }
    
    /**
     * Cek apakah admin
     * 
     * @return bool
     */
    public function isAdmin() {
        return $this->role === 'admin';
    }
    
    /**
     * Get status aktif
     * 
     * @return bool
     */
    public function getIsActive() {
        return $this->is_active;
    }
    
    /**
     * Set status aktif
     * 
     * @param bool $is_active
     * @return self
     */
    public function setIsActive($is_active) {
        $this->is_active = (bool)$is_active;
        return $this;
    }
}
?>