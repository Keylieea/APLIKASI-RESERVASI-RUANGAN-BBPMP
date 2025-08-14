<?php
include 'koneksi.php';

$username = trim($_POST['username']);
$password = trim($_POST['password']);

if (empty($username) || empty($password)) {
    echo "<script>
        alert('Username dan password tidak boleh kosong.');
        window.location.href = 'formdaftar.html';
    </script>";
    exit;
}


$hashed_password = password_hash($password, PASSWORD_DEFAULT);


$stmt = $koneksi->prepare("SELECT * FROM akun WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "<script>
        alert('REGISTRASI GAGAL! Username sudah digunakan.');
        window.location.href = 'formdaftar.html';
    </script>";
} else {
    $stmt = $koneksi->prepare("INSERT INTO akun (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $hashed_password);

    if ($stmt->execute()) {
        echo "<script>
            alert('REGISTRASI BERHASIL.');
            window.location.href = 'Dashboard.php';
        </script>";
    } else {
        echo "<script>
            alert('Gagal menyimpan data.');
            window.location.href = 'formdaftar.html';
        </script>";
    }
}
?>