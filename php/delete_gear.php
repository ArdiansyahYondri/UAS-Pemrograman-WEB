<?php
include '../connect.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $stmt = $koneksi->prepare("DELETE FROM gear WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: ../html/admin.php?message=Gear berhasil dihapus");
        exit();
    } else {
        header("Location: ../html/admin.php?error=Gagal menghapus gear");
        exit();
    }

    $stmt->close();
} else {
    header("Location: ../html/admin.html");
    exit();
}

$koneksi->close();
?>
