<?php
include "koneksi.php";

// Dua INSERT terpisah pakai multi_query (seperti di slide)
$sql  = "INSERT INTO barang (id, nama, hrg, jml, keterangan, foto)
         VALUES (3, 'aglonemaRoDudAnjamani', 65000, 10, NULL, 'aglonemaRoDudAnjamani.jpg');";
$sql .= "INSERT INTO barang (id, nama, hrg, jml, keterangan, foto)
         VALUES (4, 'aglonemaVenus', 65000, 10, NULL, 'aglonemaVenus.jpg');";

if ($conn->multi_query($sql) === TRUE) {
    echo "New records created successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>