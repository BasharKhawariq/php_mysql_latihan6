<?php
include "koneksi.php";

$sql = "SELECT * FROM barang";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table border='1' cellpadding='6' cellspacing='0'>
            <tr><th>ID</th><th>Nama Barang</th><th>Harga</th><th>Stok</th></tr>";
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".$row["id"]."</td>
                <td>".$row["nama_barang"]."</td>
                <td>".$row["harga"]."</td>
                <td>".$row["stok"]."</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "Tidak ada data.";
}
$conn->close();
?>