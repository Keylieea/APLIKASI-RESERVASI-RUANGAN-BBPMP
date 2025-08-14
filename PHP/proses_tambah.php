<?php
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $deskripsi = $_POST['deskripsi'];
    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];

    $folder = "../ASSET/GALERIDB/";

    if (!is_dir($folder)) {
        mkdir($folder, 0755, true);
    }

    $ext = strtolower(pathinfo($foto, PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png'];

    if (in_array($ext, $allowed)) {
        $nama_file_baru = uniqid() . '_' . $foto;

        if (move_uploaded_file($tmp, $folder . $nama_file_baru)) {
            $query = "INSERT INTO ruangan (nama_ruangan, deskripsi, photo) 
                      VALUES ('$nama', '$deskripsi', '$nama_file_baru')";
            $insert = mysqli_query($koneksi, $query);

            if ($insert) {
    echo "<script>
        alert('Berhasil menambah ruangan!');
        window.location.href = 'infomin.php';
    </script>";
}

            } else {
                echo "Gagal simpan ke database: " . mysqli_error($koneksi);
            }
        } else {
            echo "Gagal memindahkan file.";
        }
    } else {
        echo "Format file tidak didukung. Harus JPG, JPEG, atau PNG.";
    }

?>