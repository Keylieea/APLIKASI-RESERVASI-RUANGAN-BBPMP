<?php
include '../PHP/koneksi.php';
$current_page = basename($_SERVER['PHP_SELF']);

// Ambil total data
$total_ruangan = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM ruangan"))['total'];
$total_reservasi = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as total FROM reservasi"))['total'];

// Ambil data berdasarkan status
$status_data = [];
$status_labels = ['pending', 'proses', 'disetujui', 'ditolak'];
foreach ($status_labels as $status) {
    $status_data[$status] = mysqli_fetch_assoc(mysqli_query(
        $koneksi,
        "SELECT COUNT(*) as total FROM reservasi WHERE status='$status'"
    ))['total'];
}

// Ambil data reservasi per bulan
$reservasi_per_bulan = mysqli_query($koneksi, "
    SELECT DATE_FORMAT(TanggalAwal, '%Y-%m') as bulan, COUNT(*) as jumlah
    FROM reservasi
    GROUP BY DATE_FORMAT(TanggalAwal, '%Y-%m')
    ORDER BY bulan ASC
");

$bulan_labels = [];
$bulan_data = [];
while ($row = mysqli_fetch_assoc($reservasi_per_bulan)) {
    $bulan_labels[] = $row['bulan'];
    $bulan_data[] = $row['jumlah'];
}

// Ruangan paling sering dipinjam
$ruangan_populer = mysqli_query($koneksi, "
    SELECT Ruangan, COUNT(*) as jumlah
    FROM reservasi
    GROUP BY Ruangan
    ORDER BY jumlah DESC
    LIMIT 5
");
$ruangan_labels = [];
$ruangan_jumlah = [];
while ($row = mysqli_fetch_assoc($ruangan_populer)) {
    $ruangan_labels[] = $row['Ruangan'];
    $ruangan_jumlah[] = $row['jumlah'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Statistik - BBPMP Jabar</title>
    <link rel="icon" href="../ASSET/logoicon.png" type="image/x-icon">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
            margin-left: 250px;
        }
        /* Modern Card */
        .small-box {
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.2s ease;
        }
        .small-box:hover {
            transform: translateY(-5px);
        }
        .card {
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        .card-header {
            font-weight: bold;
            background: linear-gradient(45deg, #007bff, #00bcd4);
            color: white;
            border-radius: 12px 12px 0 0 !important;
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

<!-- Content -->
<div class="content-wrapper p-3">
    <div class="container-fluid">
        <h2 class="mb-4">📊 Statistik Reservasi & Ruangan</h2>

        <!-- Cards Statistik -->
        <div class="row">
            <div class="col-lg-3 col-6">
                <a href="infomin.php" style="text-decoration:none;color:white;">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3><?= $total_ruangan ?></h3>
                        <p>Total Ruangan</p>
                    </div>
                    <div class="icon"><i class="fas fa-door-open"></i></div>
                </div>
                </a>
            </div>
            <div class="col-lg-3 col-6">
                <a href="Dashboard2.php" style="text-decoration:none;color:white;">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3><?= $total_reservasi ?></h3>
                        <p>Total Reservasi</p>
                    </div>
                    <div class="icon"><i class="fas fa-calendar-check"></i></div>
                </div>
                </a>
            </div>
            <?php foreach ($status_labels as $status): ?>
                <div class="col-lg-3 col-6">
                    <div class="small-box <?= 
                        $status == 'pending' ? 'bg-warning' : 
                        ($status == 'proses' ? 'bg-primary' : 
                        ($status == 'disetujui' ? 'bg-success' : 'bg-danger')) ?>">
                        <div class="inner">
                            <h3><?= $status_data[$status] ?></h3>
                            <p><?= ucfirst($status) ?></p>
                        </div>
                        <div class="icon"><i class="fas fa-tasks"></i></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Grafik -->
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">📈 Reservasi Per Bulan</div>
                    <div class="card-body">
                        <canvas id="chartBulan"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">🏆 Top 5 Ruangan Terpopuler</div>
                    <div class="card-body">
                        <canvas id="chartRuangan"></canvas>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
</div>

<script>
    // Grafik Reservasi per Bulan
    new Chart(document.getElementById('chartBulan'), {
        type: 'line',
        data: {
            labels: <?= json_encode($bulan_labels) ?>,
            datasets: [{
                label: 'Jumlah Reservasi',
                data: <?= json_encode($bulan_data) ?>,
                borderColor: '#007bff',
                backgroundColor: 'rgba(0,123,255,0.3)',
                fill: true,
                tension: 0.3,
                pointBackgroundColor: '#007bff',
                pointBorderColor: '#fff',
                pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } }
        }
    });

    // Grafik Ruangan Populer
    new Chart(document.getElementById('chartRuangan'), {
        type: 'bar',
        data: {
            labels: <?= json_encode($ruangan_labels) ?>,
            datasets: [{
                label: 'Jumlah Dipinjam',
                data: <?= json_encode($ruangan_jumlah) ?>,
                backgroundColor: ['#007bff','#28a745','#ffc107','#17a2b8','#dc3545'],
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>
</body>
</html>
