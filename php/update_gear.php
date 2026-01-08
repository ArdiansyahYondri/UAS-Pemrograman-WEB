<?php
include '../connect.php';

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = $_POST['id'];
        $nama_gear = $_POST['nama-gear'];
        $merk = $_POST['merk'];
        $harga_4jam = $_POST['harga-4jam'];
        $harga_6jam = $_POST['harga-6jam'];
        $harga_12jam = $_POST['harga-12jam'];
        $harga_24jam = $_POST['harga-24jam'];
        $jaminan = $_POST['jaminan'];
        $status = $_POST['status'];

        $stmt = $koneksi->prepare("UPDATE gear SET nama_gear = ?, merk = ?, harga_4jam = ?, harga_6jam = ?, harga_12jam = ?, harga_24jam = ?, jaminan = ?, status = ? WHERE id = ?");
        $stmt->bind_param("ssiiiissi", $nama_gear, $merk, $harga_4jam, $harga_6jam, $harga_12jam, $harga_24jam, $jaminan, $status, $id);

        if ($stmt->execute()) {
            header('Location: ../html/admin.php?message=Gear berhasil diupdate');
            exit();
        } else {
            header('Location: ../html/admin.php?error=Gagal mengupdate gear');
            exit();
        }

        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'tidak diizinkan']);
    }

} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

$koneksi->close();
?>
