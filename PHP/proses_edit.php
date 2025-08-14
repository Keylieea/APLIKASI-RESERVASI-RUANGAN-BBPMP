<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id']; // disesuaikan dari name="id"
    $nama = $_POST['nama']; // disesuaikan dari name="nama"
    $deskripsi = $_POST['deskripsi'];

    $foto = $_FILES['foto']['name'];
    $tmp = $_FILES['foto']['tmp_name'];

    $folder = "../ASSET/GALERIDB/";
    if (!is_dir($folder)) {
        mkdir($folder, 0755, true);
    }

    if (!empty($foto)) {
        $ext = strtolower(pathinfo($foto, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png'];
        if (in_array($ext, $allowed)) {
            $nama_file_baru = uniqid() . '_' . $foto;
            move_uploaded_file($tmp, $folder . $nama_file_baru);
            $query = "UPDATE ruangan 
                      SET nama_ruangan='$nama', deskripsi='$deskripsi', photo='$nama_file_baru' 
                      WHERE id_ruangan='$id'";
        } else {
            echo "Format file tidak didukung.";
            exit;
        }
    } else {
        // tanpa ganti foto
        $query = "UPDATE ruangan 
                  SET nama_ruangan='$nama', deskripsi='$deskripsi' 
                  WHERE id_ruangan='$id'";
    }

    $update = mysqli_query($koneksi, $query);

    if ($update) {
        echo "<script>
        alert('Berhasil edit ruangan!');
       history.go(-2)
    </script>";
    } else {
        echo "Gagal update: " . mysqli_error($koneksi);
    }
}
?>
