<?php
// koneksi.php — Koneksi mysqli untuk file CRUD lain
$servername = "localhost";
$username   = "root";
$password   = "123";
$db         = "dborder";

// Create connection
$conn = new mysqli($servername, $username, $password, $db);

// Set charset
if (!$conn->set_charset("utf8mb4")) {
    die("Error loading character set utf8mb4: " . $conn->error);
}

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
//echo "Connected successfully";
?>