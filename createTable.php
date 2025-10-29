<?php
include "koneksi.php";

// SQL create table barang (sesuai struktur di slide)
$sql = "CREATE TABLE IF NOT EXISTS barang (
  id INT(11) NOT NULL,
  nama VARCHAR(40) DEFAULT NULL,
  hrg DOUBLE DEFAULT NULL,
  jml INT(11) DEFAULT NULL,
  keterangan VARCHAR(100) DEFAULT NULL,
  foto VARCHAR(200) DEFAULT NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if ($conn->query($sql) === TRUE) {
    echo "Table barang created successfully";
} else {
    echo "Error creating table: " . $conn->error;
}

$conn->close();
?>