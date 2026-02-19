<?php
// Konfigurasi database
$host = "localhost";
$user = "support";
$pass = "PHCibunut88!";
$db   = "absensi_db";

// Koneksi ke database
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}

// Ambil data dari request MikroTik
$username = $_GET['username'] ?? '';
$mac = $_GET['mac'] ?? '';

if (!empty($username)) {
    // Simpan data logout ke database dengan waktu sekarang
    $query = "INSERT INTO logout (username, mac, logout_time) 
              VALUES ('$username', '$mac', NOW())";
    
    if ($conn->query($query) === TRUE) {
        echo "Logout berhasil dicatat.";
    } else {
        echo "Gagal menyimpan data: " . $conn->error;
    }
} else {
    echo "Username tidak ditemukan.";
}

$conn->close();
?>
