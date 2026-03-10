<?php
echo "<h1>Test User Model</h1>";

// Cek apakah file User.php ada
$user_file = __DIR__ . '/models/User.php';
echo "<p>Mencari file User.php di: " . $user_file . "</p>";

if (file_exists($user_file)) {
    echo "<p style='color:green'>✅ File User.php ditemukan!</p>";
    require_once $user_file;
    
    // Cek class User
    if (class_exists('User')) {
        echo "<p style='color:green'>✅ Class User ditemukan!</p>";
    } else {
        echo "<p style='color:red'>❌ Class User tidak ditemukan dalam file!</p>";
    }
} else {
    echo "<p style='color:red'>❌ File User.php TIDAK ditemukan!</p>";
}

// Cek file Database.php
$db_file = __DIR__ . '/config/Database.php';
echo "<p>Mencari file Database.php di: " . $db_file . "</p>";

if (file_exists($db_file)) {
    echo "<p style='color:green'>✅ File Database.php ditemukan!</p>";
} else {
    echo "<p style='color:red'>❌ File Database.php TIDAK ditemukan!</p>";
}
?>