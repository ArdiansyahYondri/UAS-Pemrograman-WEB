<?php
include '../connect.php';

$result = $koneksi->query("SELECT nama_gear, merk, harga_4jam, harga_6jam, harga_12jam, harga_24jam, jaminan, status FROM gear ORDER BY id ASC");

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['nama_gear'] . "</td>";
        echo "<td>" . $row['merk'] . "</td>";
        echo "<td>Rp " . number_format($row['harga_4jam'], 0, ',', '.') . "</td>";
        echo "<td>Rp " . number_format($row['harga_6jam'], 0, ',', '.') . "</td>";
        echo "<td>Rp " . number_format($row['harga_12jam'], 0, ',', '.') . "</td>";
        echo "<td>Rp " . number_format($row['harga_24jam'], 0, ',', '.') . "</td>";
        echo "<td>" . $row['jaminan'] . "</td>";
        echo "<td>" . $row['status'] . "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='8'>Tidak ada data gear</td></tr>";
}

$koneksi->close();
?>
