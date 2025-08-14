<?php
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $status = $_POST['status'];

    if (in_array($status, ['pending', 'proses', 'disetujui', 'ditolak'])) {
        $stmt = $koneksi->prepare("UPDATE reservasi SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $status, $id);
        $stmt->execute();
        $stmt->close();
    }
}

header("Location: Dashboard2.php");
exit();
?>
