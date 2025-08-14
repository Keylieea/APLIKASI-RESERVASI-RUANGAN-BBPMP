<?php
$current_page = basename($_SERVER['PHP_SELF']); // Ambil nama file halaman aktif
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Informasi Fasilitas BBPMP Jabar</title>
    <link rel="icon" href="../ASSET/logoicon.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <style>
        /* Sidebar hover & active */
        .nav-sidebar .nav-link {
            transition: all 0.2s ease-in-out;
            border-radius: 6px;
        }
        .nav-sidebar .nav-link:hover {
            background-color: #0056b3 !important;
            color: #fff !important;
        }
        .nav-sidebar .nav-link.active {
            background-color: #007bff !important;
            color: #fff !important;
            font-weight: bold;
        }

        /* Fixed sidebar */
        .main-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            overflow-y: auto;
        }
        .content-wrapper {
            margin-left: 250px; /* Sesuai lebar sidebar */
        }

        /* Tombol Edit & Hapus */
        .action-buttons {
            display: flex;
            gap: 10px;
            margin-top: auto;
        }
        .btn-edit,
        .btn-hapus {
            flex: 1;
            padding: 6px 12px;
            border: none;
            cursor: pointer;
            font-weight: bold;
            border-radius: 4px;
            transition: all 0.2s ease;
            text-align: center;
        }
        .btn-edit {
            background-color: #007bff;
            color: white;
        }
        .btn-edit:hover {
            background-color: #0056b3;
        }
        .btn-hapus {
            background-color: #dc3545;
            color: white;
        }
        .btn-hapus:hover {
            background-color: #a71d2a;
        }

        /* Kategori */
        .group1 a {
            display: inline-block;
            padding: 8px 16px;
            margin-right: 6px;
            background: #f1f1f1;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            color: #333;
            transition: background 0.2s;
        }
        .group1 a:hover {
            background: #ddd;
        }
        .group1 a.active {
            background: #007bff;
            color: white;
        }

        /* Card Grid */
        .card-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 20px;
        }
        .card {
            display: flex;
            flex-direction: column;
            border-radius: 6px;
            overflow: hidden;
            border: 1px solid #ddd;
            background: #fff;
            height: 100%;
        }
        .card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            cursor: pointer;
        }
        .card-content {
            display: flex;
            flex-direction: column;
            flex: 1;
            padding: 10px;
        }
        .card-content p {
            margin-bottom: 8px;
        }
        .status-kosong {
            color: green;
            font-weight: bold;
        }
        .status-pinjam {
            color: red;
            font-weight: bold;
        }
        .category {
            color: #007bff;
        }
        .title {
            font-weight: bold;
        }
        .nav-sidebar .nav-icon {
    margin-right: 8px; /* jarak icon ke teks */
}

    </style>
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">

<!-- Sidebar -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="Dashboard2.php" class="brand-link">
        <img src="../ASSET/logoicon.png" alt="Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light">BBPMP Jabar</span>
    </a>

    <div class="sidebar">
        <!-- User Panel + Logout -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <div class="image">
                    <img src="../ASSET/pp.jpeg" class="img-circle elevation-2" alt="User Image">
                </div>
                <div class="info">
                    <a href="#" class="d-block">admin</a>
                </div>
            </div>
            <div>
                <a href="logout.php" class="btn btn-danger btn-sm" title="Logout">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </div>

        <!-- Menu Navigasi -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" role="menu">
                <li class="nav-item">
                    <a href="statistik.php" class="nav-link <?= $current_page == 'statistik.php' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-chart-bar"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="infomin.php" class="nav-link <?= $current_page == 'infomin.php' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-info-circle"></i>
                        <p>Fasilitas</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="Dashboard2.php" class="nav-link <?= $current_page == 'Dashboard2.php' ? 'active' : '' ?>">
                        <i class="fas fa-file-alt"></i>
                        <p>Data Peminjam</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>


        <!-- Main Content -->
        <main class="content-wrapper p-3">
            <div class="container-fluid">

                <!-- Header -->
                <div class="p-4 mb-3" style="background-color:#007bff; color:#fff; border-radius:8px;">
                    <h2 class="mb-1">Informasi Fasilitas BBPMP Jabar</h2>
                    <p class="mb-0">Daftar ruangan dan kapasitas yang tersedia</p>
                </div>

                <!-- Tombol tambah -->
                <div class="mb-3">
                    <button onclick="window.location.href='tambah_ruangan.php'" class="btn btn-primary">+ Tambah Ruangan</button>
                </div>

                <!-- Kategori -->
                <div class="group1 mb-4">
                    <a class="active" onclick="filterKategori(this, 'semua')">Semua</a>
                    <a onclick="filterKategori(this, 'aula')">Aula</a>
                    <a onclick="filterKategori(this, 'kelas')">Kelas</a>
                    <a onclick="filterKategori(this, 'mess')">Mess</a>
                </div>

                <!-- Card Wrapper -->
                <div class="card-container">
                    <?php
                    include '../PHP/koneksi.php';
                    $query = "SELECT * FROM ruangan ORDER BY id_ruangan ASC";
                    $result = mysqli_query($koneksi, $query);
                    $today = date('Y-m-d');

                    while ($row = mysqli_fetch_assoc($result)) {
                        $id_ruangan = $row['id_ruangan'];
                        $nama = htmlspecialchars($row['nama_ruangan']);
                        $deskripsi = nl2br(htmlspecialchars($row['deskripsi']));
                        $foto = htmlspecialchars($row['photo']);
                        $url = "jadwal.php?jenis=" . urlencode($nama);

                        if (stripos($nama, 'aula') !== false) {
                            $kategori = 'aula';
                        } elseif (stripos($nama, 'kelas') !== false) {
                            $kategori = 'kelas';
                        } elseif (stripos($nama, 'mess') !== false) {
                            $kategori = 'mess';
                        } else {
                            $kategori = 'lainnya';
                        }

                        $cek = mysqli_query($koneksi, "
                            SELECT Status FROM reservasi
                            WHERE Ruangan = '$nama'
                            AND '$today' BETWEEN TanggalAwal AND TanggalAkhir
                            ORDER BY id DESC LIMIT 1
                        ");

                        $statusText = 'Kosong';
                        $statusClass = 'status-kosong';

                        if (mysqli_num_rows($cek) > 0) {
                            $statusRow = mysqli_fetch_assoc($cek);
                            $status = strtolower($statusRow['Status']);

                            switch ($status) {
                                case 'disetujui':
                                    $statusText = 'Sudah Dipinjam';
                                    $statusClass = 'status-pinjam';
                                    break;
                                case 'proses':
                                    $statusText = 'Sedang Diproses';
                                    $statusClass = 'status-pinjam';
                                    break;
                                case 'pending':
                                    $statusText = 'Menunggu Verifikasi';
                                    $statusClass = 'status-pinjam';
                                    break;
                                case 'ditolak':
                                    $statusText = 'Ditolak';
                                    $statusClass = 'status-pinjam';
                                    break;
                            }
                        }

                        echo "
                        <div class='card' data-kategori='$kategori'>
                            <img src='../ASSET/GALERIDB/$foto' alt='$nama' onclick=\"window.location.href='../PHP/$url'\">
                            <div class='card-content'>
                                <p class='category'>Ruangan</p>
                                <p class='title'>$nama</p>
                                <p class='desc'>$deskripsi</p>
                                <p class='status $statusClass'>$statusText</p>
                                <div class='action-buttons'>
                                    <button class='btn-edit' onclick=\"window.location.href='edit_ruangan.php?id=$id_ruangan'\">Edit</button>
                                    <button class='btn-hapus' onclick=\"hapusRuangan($id_ruangan)\">Hapus</button>
                                </div>
                            </div>
                        </div>
                        ";
                    }
                    ?>
                </div>
            </div>
        </main>
    </div>

    <script>
        function filterKategori(element, kategori) {
            document.querySelectorAll('.group1 a').forEach(a => a.classList.remove('active'));
            element.classList.add('active');

            const cards = document.querySelectorAll('.card');
            cards.forEach(card => {
                const cardKategori = card.getAttribute('data-kategori');
                if (kategori === 'semua' || cardKategori === kategori) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        }

        function hapusRuangan(id) {
            if (confirm("Apakah Anda yakin ingin menghapus ruangan ini?")) {
                window.location.href = `hapus_ruangan.php?id=${id}`;
            }
        }
    </script>
</body>
</html>
