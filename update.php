<?php
include "koneksi.php";

$sql = "UPDATE barang SET harga = 9000000 WHERE nama_barang = 'Laptop Asus'";

if ($conn->query($sql) === TRUE) {
    echo "Data berhasil diperbarui.";
} else {
    echo "Error memperbarui data: " . $conn->error;
}
$conn->close();
?>