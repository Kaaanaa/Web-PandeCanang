<?php
// "localhost" adalah host, dan 3307 dipindahkan ke parameter ke-5
$conn = new mysqli("localhost", "root", "", "pustakakita", 3307);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
echo "Koneksi berhasil!";
?>