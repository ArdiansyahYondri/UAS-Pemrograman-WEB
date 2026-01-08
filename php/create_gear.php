<?php
include '../connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_gear = $_POST['nama-gear'];
    $merk = $_POST['merk'];
    $harga_4jam = str_replace('.', '', $_POST['harga-4jam']);
    $harga_6jam = str_replace('.', '', $_POST['harga-6jam']);
    $harga_12jam = str_replace('.', '', $_POST['harga-12jam']);
    $harga_24jam = str_replace('.', '', $_POST['harga-24jam']);
    $jaminan = $_POST['jaminan'];

    // Validate jaminan contains only letters and spaces
    if (!preg_match('/^[A-Za-z\s]+$/', $jaminan)) {
        echo "Error: Jaminan hanya boleh berisi huruf dan spasi.";
        exit();
    }

    $status = $_POST['status'];

    $stmt = $koneksi->prepare("INSERT INTO gear (nama_gear, merk, harga_4jam, harga_6jam, harga_12jam, harga_24jam, jaminan, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssiiiiss", $nama_gear, $merk, $harga_4jam, $harga_6jam, $harga_12jam, $harga_24jam, $jaminan, $status);

    if ($stmt->execute()) {
        header('Location: ../html/admin.php');
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $koneksi->close();
}
?>
