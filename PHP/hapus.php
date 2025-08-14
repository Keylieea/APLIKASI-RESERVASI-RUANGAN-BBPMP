<?php
include 'koneksi.php';
$id = $_GET['id'];

mysqli_query($koneksi, "DELETE FROM reservasi WHERE id='$id'") or die(mysqli_error($koneksi));

echo "<script>alert('Data berhasil dihapus');window.location='Dashboard2.php';</script>";
?>