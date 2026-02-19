<?php
session_start(); // Mulai sesi

// Database credentials
$host = "localhost";
$username = "support";
$password = "PHCibunut88!"; // Sesuaikan dengan password MySQL Anda
$database = "absensi_db"; // Sesuaikan dengan nama database

// Create a connection
$conn = new mysqli($host, $username, $password, $database);

// Check the connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$username = "";
$mac = "";

// Cek metode request
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $mac = mysqli_real_escape_string($conn, $_POST['mac']);
} elseif ($_SERVER["REQUEST_METHOD"] == "GET") {
    $username = mysqli_real_escape_string($conn, $_GET['username']);
    $mac = mysqli_real_escape_string($conn, $_GET['mac']);
} else {
    die("No data received!");
}

// Pastikan username tidak kosong
if (!empty($username)) {
    // Insert data ke database
    $sql = "INSERT INTO login (username, mac, Time) VALUES ('$username', '$mac', NOW())";

    if ($conn->query($sql) === TRUE) {
        echo "Data submitted successfully!";
        echo '<br><br>';
        echo '<form action="logout.php" method="post">';
        echo '<button type="submit">Logout</button>';
        echo '</form>';
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
} else {
    echo "Username kosong, data tidak disimpan!";
}

// Close the connection
$conn->close();
?>
