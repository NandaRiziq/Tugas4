<?php
include "koneksi.php";

// contoh: hapus id = 1 (seperti slide)
$sql = "DELETE FROM barang WHERE id = 1";

if ($conn->query($sql) === TRUE) {
    echo "record deleted successfully<br/>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();

// tampilkan setelah delete
include "selectData.php";
?>