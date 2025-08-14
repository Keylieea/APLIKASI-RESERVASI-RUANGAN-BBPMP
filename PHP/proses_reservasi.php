<?php
session_start();
include 'koneksi.php';

$nama          = $_POST['nama'];
$nohp          = $_POST['NoHP'];
$email         = $_POST['Email'];
$namakegiatan  = $_POST['NamaKegiatan'];
$pengusul      = $_POST['Pengusul'];
$namainstansi  = $_POST['Namainstansi'];
$alamat        = $_POST['Alamat'];
$tanggalawal   = $_POST['TanggalAwal'];
$tanggalakhir  = $_POST['TanggalAkhir'];
$waktuawal     = $_POST['WaktuAwal'];
$waktuakhir    = $_POST['WaktuAkhir'];
$jenisusulan   = $_POST['JenisUsulan'];
$ruangan       = $_POST['Ruangan'];

$lampiranName = '';
if (isset($_FILES['lampiran']) && $_FILES['lampiran']['error'] == 0) {
    $targetDir = "../ASSET/GALERIDB/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }
    $lampiranName = time() . "_" . basename($_FILES['lampiran']['name']);
    $targetFile   = $targetDir . $lampiranName;

    if (!move_uploaded_file($_FILES['lampiran']['tmp_name'], $targetFile)) {
        echo "<script>alert('Gagal mengunggah file lampiran');window.history.back();</script>";
        exit;
    }
}

$sql = mysqli_query($koneksi, "INSERT INTO reservasi 
(Nama, NoHP, Email, NamaKegiatan, Pengusul, Namainstansi, Alamat, TanggalAwal, TanggalAkhir, WaktuAwal, WaktuAkhir, JenisUsulan, Ruangan, lampiran)
VALUES 
('$nama', '$nohp', '$email', '$namakegiatan', '$pengusul', '$namainstansi', '$alamat', '$tanggalawal', '$tanggalakhir', '$waktuawal', '$waktuakhir', '$jenisusulan', '$ruangan', '$lampiranName')");

if ($sql) {
    echo "<script>
        alert('Berhasil Reservasi!');
        history.go(-2);
    </script>";
} else {
    echo "Data Tidak Tersimpan: " . mysqli_error($koneksi);
}
?>
