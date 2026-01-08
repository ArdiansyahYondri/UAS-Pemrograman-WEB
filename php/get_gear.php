<?php
include '../connect.php';

header('Content-Type: application/json');

try {
    if (isset($_GET['id'])) {
        // Get single gear by ID
        $id = $_GET['id'];
        $stmt = $koneksi->prepare("SELECT * FROM gear WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $gears = $result->fetch_all(MYSQLI_ASSOC);
    } else {
        // Get all gears
        $result = $koneksi->query("SELECT * FROM gear ORDER BY id ASC");
        $gears = $result->fetch_all(MYSQLI_ASSOC);
    }

    echo json_encode($gears);

} catch (Exception $e) {
    echo json_encode(['error' => $e->getMessage()]);
}

$koneksi->close();
?>
