<?php
include "koneksi.php";

$sql = "INSERT INTO barang (nama_barang, harga, stok)
VALUES ('Laptop Asus', 8500000, 10)";

if ($conn->query($sql) === TRUE) {
    echo "Data berhasil ditambahkan.";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}
$conn->close();
?>