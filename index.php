<?php
require 'function.php';
require 'cek_login.php';

// get data
$stok = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM stok_barang"))['total'];
$masuk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM barang_masuk"))['total'];
$keluar = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM barang_keluar"))['total'];
$pengguna = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM login"))['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Dashboard</title>
    <link href="css/styles.css" rel="stylesheet" />
    <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/js/all.min.js"></script>
</head>
<body class="sb-nav-fixed">
    <!-- Navbar -->
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <a class="navbar-brand" href="#">Airnav Indonesia</a>
        <button class="btn btn-link btn-sm order-1 order-lg-0" id="sidebarToggle"><i class="fas fa-bars"></i></button>
        <ul class="navbar-nav ml-auto">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="userDropdown" role="button" data-toggle="dropdown"><i class="fas fa-user fa-fw"></i></a>
                <div class="dropdown-menu dropdown-menu-right">
                    <a class="dropdown-item" href="logout.php">Logout</a>
                </div>
            </li>
        </ul>
    </nav>

    <!-- Sidebar -->
    <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <a class="nav-link" href="index.php"><div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>Dashboard</a>
                        <a class="nav-link" href="stok_barang.php"><div class="sb-nav-link-icon"><i class="fas fa-table"></i></div>Stok Barang</a>
                        <a class="nav-link" href="barang_masuk.php"><div class="sb-nav-link-icon"><i class="fas fa-box"></i></div>Barang Masuk</a>
                        <a class="nav-link" href="barang_keluar.php"><div class="sb-nav-link-icon"><i class="fas fa-box-open"></i></div>Barang Keluar</a>
                        <a class="nav-link" href="riwayat.php"><div class="sb-nav-link-icon"><i class="fas fa-history"></i></div>Riwayat</a>
                        <a class="nav-link" href="laporan.php"><div class="sb-nav-link-icon"><i class="fas fa-file-alt"></i></div>Laporan</a>
                        <a class="nav-link" href="pengguna.php"><div class="sb-nav-link-icon"><i class="fas fa-file-user"></i></div>Pengguna</a>
                    </div>
                </div>
            </nav>
        </div>

        <!-- Main Content -->
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid">
                    <h1 class="mt-4">Selamat datang, silakan akses data inventaris di sini!</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ol>

                    <div class="row">
                        <div class="col-xl-3 col-md-6">
                            <div class="card bg-primary text-white mb-4">
                                <div class="card-body">Stok Barang <?= $stok; ?></div>
                                <div class="card-footer d-flex justify-content-between align-items-center">
                                    <a class="small text-white stretched-link" href="stok_barang.php">View Details</a>
                                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="card bg-warning text-white mb-4">
                                <div class="card-body">Barang Masuk <?= $masuk; ?></div>
                                <div class="card-footer d-flex justify-content-between align-items-center">
                                    <a class="small text-white stretched-link" href="barang_masuk.php">View Details</a>
                                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="card bg-success text-white mb-4">
                                <div class="card-body">Barang Keluar <?= $keluar; ?></div>
                                <div class="card-footer d-flex justify-content-between align-items-center">
                                    <a class="small text-white stretched-link" href="barang_keluar.php">View Details</a>
                                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                                </div>
                            </div>
                        </div>
                        <div class="col-xl-3 col-md-6">
                            <div class="card bg-danger text-white mb-4">
                                <div class="card-body">Pengguna <?= $pengguna; ?></div>
                                <div class="card-footer d-flex justify-content-between align-items-center">
                                    <a class="small text-white stretched-link" href="pengguna.php">View Details</a>
                                    <div class="small text-white"><i class="fas fa-angle-right"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </main>
            <footer class="py-4 bg-light mt-auto">
                <div class="container-fluid text-muted text-center small">
                    &copy; Data Inventaris Bandar Udara Tunggul Wulung 2025
                </div>
            </footer>
        </div>
    </div>

    <!-- JS Scripts -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/scripts.js"></script>
</body>
</html>