<?php
session_start();
include 'koneksi.php';

$username = trim($_POST['username']);
$password = trim($_POST['password']);

if (empty($username) || empty($password)) {
    echo "<script>
        alert('Username dan password harus diisi!');
        window.location.href = 'formlogin.html';
    </script>";
    exit;
}

$stmt = $koneksi->prepare("SELECT * FROM akun WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();

    if (password_verify($password, $row['password'])) {
        $_SESSION['id'] = $row['id'];
        $_SESSION['username'] = $username;
        $_SESSION['status'] = "login";
        $_SESSION['role'] = $row['role'];

        // Tampilkan alert login berhasil lalu redirect
        if ($row['role'] == 'admin') {
            echo "<script>
                alert('Login berhasil sebagai Admin!');
                window.location.href = 'Dashboard2.php';
            </script>";
        } else {
            echo "<script>
                alert('Login berhasil!');
                window.location.href = 'Dashboard.php';
            </script>";
        }
        exit;
    }
}

// Jika gagal login
echo "<script>
    alert('Login gagal: Username atau password salah!');
    window.location.href = '../HTML/formlogin.html';
</script>";
?>
