<?php
include '../connect.php';
echo "Koneksi Berhasil";

$result = $koneksi->query("SELECT * FROM gear ORDER BY id ASC");

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . $row['nama_gear'] . "</td>";
        echo "<td>" . $row['merk'] . "</td>";
        echo "<td>Rp " . number_format($row['harga_4jam'], 0, ',', '.') . "</td>";
        echo "<td>Rp " . number_format($row['harga_6jam'], 0, ',', '.') . "</td>";
        echo "<td>Rp " . number_format($row['harga_12jam'], 0, ',', '.') . "</td>";
        echo "<td>Rp " . number_format($row['harga_24jam'], 0, ',', '.') . "</td>";
        echo "<td>" . $row['jaminan'] . "</td>";
        echo "<td>" . $row['status'] . "</td>";
        echo "<td>";
        echo "<button onclick=\"editGear(" . $row['id'] . ")\">Edit</button> ";
        echo "<button onclick=\"deleteGear(" . $row['id'] . ")\">Hapus</button>";
        echo "</td>";
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='9'>Tidak ada data gear</td></tr>";
}

$koneksi->close();
?>
