<?php
include "koneksi.php";

$sql = "DELETE FROM barang WHERE nama_barang = 'Laptop Asus'";

if ($conn->query($sql) === TRUE) {
    echo "Data berhasil dihapus.";
} else {
    echo "Error menghapus data: " . $conn->error;
}
$conn->close();
?>