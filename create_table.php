<?php
include "koneksi.php";

$sql = "CREATE TABLE IF NOT EXISTS barang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_barang VARCHAR(100) NOT NULL,
    harga INT NOT NULL,
    stok INT NOT NULL
)";

if ($conn->query($sql) === TRUE) {
    echo "Tabel 'barang' berhasil dibuat.";
} else {
    echo "Error membuat tabel: " . $conn->error;
}
$conn->close();
?>