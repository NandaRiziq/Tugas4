<?php
include "koneksi.php";

// contoh: set jml = 50 untuk id = 1 (seperti slide)
$sql = "UPDATE barang SET jml = 50 WHERE id = 1";

if ($conn->query($sql) === TRUE) {
    echo "record updated successfully<br/>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();

// tampilkan setelah update
include "selectData.php";
?>