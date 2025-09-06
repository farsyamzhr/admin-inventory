<?php
require 'function.php';
require 'cek_login.php';
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Laporan</title>
        <link href="css/styles.css" rel="stylesheet" />
        <link href="https://cdn.datatables.net/1.10.20/css/dataTables.bootstrap4.min.css" rel="stylesheet" crossorigin="anonymous" />
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/js/all.min.js" crossorigin="anonymous"></script>
    </head>
    <body class="sb-nav-fixed">
        <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
            <a class="navbar-brand" href="index.html">Airnav Indonesia</a>
            <button class="btn btn-link btn-sm order-1 order-lg-0" id="sidebarToggle" href="#"><i class="fas fa-bars"></i></button>
            <!-- Navbar Search-->
            <form class="d-none d-md-inline-block form-inline ml-auto mr-0 mr-md-3 my-2 my-md-0">
                <div class="input-group">
                </div>
            </form>
            <!-- Navbar-->
            <ul class="navbar-nav ml-auto ml-md-0">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" id="userDropdown" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="fas fa-user fa-fw"></i></a>
                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
                        <a class="dropdown-item" href="login.php">Logout</a>
                    </div>
                </li>
            </ul>
        </nav>
        <div id="layoutSidenav">
            <div id="layoutSidenav_nav">
                <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
                    <div class="sb-sidenav-menu">
                        <div class="nav">
                            <a class="nav-link" href="index.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                                Dashboard
                            </a>
                            <a class="nav-link" href="stok_barang.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-clipboard-list"></i></div>
                                Stok Barang
                            </a>
                              <a class="nav-link" href="barang_masuk.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-box"></i></div>
                                Barang Masuk
                            </a>
                              <a class="nav-link" href="barang_keluar.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-box-open"></i></div>
                                Barang Keluar
                            </a>
                            <a class="nav-link" href="riwayat.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-history"></i></div>
                                Riwayat
                            </a>
                            <a class="nav-link" href="laporan.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-file-alt"></i></div>
                                Laporan
                            </a>
                            <a class="nav-link" href="pengguna.php">
                                <div class="sb-nav-link-icon"><i class="fas fa-file-user"></i></div>
                                Pengguna
                            </a>
                        </div>
                    </div>
                </nav>
            </div>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid">
                        <h1 class="mt-4">Laporan Barang</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                            <li class="breadcrumb-item active">Laporan</li>
                        </ol>
                         <div class="container-fluid">
                            <div class="card mb-4">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <span>Stok Barang</span>
                                    <a href="download_laporan_stok.php" class="btn btn-danger btn-sm"><i class="fas fa-file-pdf"></i> PDF</a>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <form method="GET" class="form-inline">
                                            <label class="mr-2">Dari:</label>
                                            <input type="date" name="dari" class="form-control mr-2" value="<?= isset($_GET['dari']) ? $_GET['dari'] : '' ?>">
                                            <label class="mr-2">Sampai:</label>
                                            <input type="date" name="sampai" class="form-control mr-2" value="<?= isset($_GET['sampai']) ? $_GET['sampai'] : '' ?>">
                                            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                                            <a href="riwayat.php" class="btn btn-secondary btn-sm ml-2">Reset</a>
                                        </form>
                                    </div>
                                    <table class="table table-bordered" id="dataTableStok" width="100%" cellspacing="0">
                                        <thead>
                                            <tr>
                                                <th>Nama Barang</th>
                                                <th>Deskripsi</th>
                                                <th>Stok</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $getStok = mysqli_query($conn, "SELECT * FROM stok_barang ORDER BY nama_barang ASC");
                                            while ($row = mysqli_fetch_array($getStok)) {
                                                echo "<tr>
                                                    <td>{$row['nama_barang']}</td>
                                                    <td>{$row['deskripsi']}</td>
                                                    <td>{$row['jumlah_barang']}</td>
                                                </tr>";
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="card mb-4">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <span>Barang Masuk</span>
                                    <a href="download_laporan_masuk.php" class="btn btn-danger btn-sm"><i class="fas fa-file-pdf"></i> PDF</a>
                                </div>
                                <div class="card-body">
                                     <div class="mb-3">
                                        <form method="GET" class="form-inline">
                                            <label class="mr-2">Dari:</label>
                                            <input type="date" name="dari" class="form-control mr-2" value="<?= isset($_GET['dari']) ? $_GET['dari'] : '' ?>">
                                            <label class="mr-2">Sampai:</label>
                                            <input type="date" name="sampai" class="form-control mr-2" value="<?= isset($_GET['sampai']) ? $_GET['sampai'] : '' ?>">
                                            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                                            <a href="riwayat.php" class="btn btn-secondary btn-sm ml-2">Reset</a>
                                        </form>
                                    </div>
                                    <table class="table table-bordered" id="dataTable1" width="100%" cellspacing="0">
                                        <thead>
                                            <tr>
                                                <th>Tanggal</th>
                                                <th>Nama Barang</th>
                                                <th>Jumlah</th>
                                                <th>Keterangan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $getMasuk = mysqli_query($conn, "
                                                SELECT m.tanggal, s.nama_barang, m.jumlah_barang, m.keterangan 
                                                FROM barang_masuk m 
                                                JOIN stok_barang s ON m.id_barang = s.id_barang 
                                                ORDER BY m.tanggal DESC
                                            ");
                                            while ($row = mysqli_fetch_array($getMasuk)) {
                                                echo "<tr>
                                                    <td>{$row['tanggal']}</td>
                                                    <td>{$row['nama_barang']}</td>
                                                    <td>{$row['jumlah_barang']}</td>
                                                    <td>{$row['keterangan']}</td>
                                                </tr>";
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="card mb-4">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <span>Barang Keluar</span>
                                    <a href="download_laporan_keluar.php" class="btn btn-danger btn-sm"><i class="fas fa-file-pdf"></i> PDF</a>
                                </div>
                                <div class="card-body">
                                     <div class="mb-3">
                                        <form method="GET" class="form-inline">
                                            <label class="mr-2">Dari:</label>
                                            <input type="date" name="dari" class="form-control mr-2" value="<?= isset($_GET['dari']) ? $_GET['dari'] : '' ?>">
                                            <label class="mr-2">Sampai:</label>
                                            <input type="date" name="sampai" class="form-control mr-2" value="<?= isset($_GET['sampai']) ? $_GET['sampai'] : '' ?>">
                                            <button type="submit" class="btn btn-primary btn-sm">Filter</button>
                                            <a href="riwayat.php" class="btn btn-secondary btn-sm ml-2">Reset</a>
                                        </form>
                                    </div>
                                    <table class="table table-bordered" id="dataTable2" width="100%" cellspacing="0">
                                        <thead>
                                            <tr>
                                                <th>Tanggal</th>
                                                <th>Nama Barang</th>
                                                <th>Jumlah</th>
                                                <th>Tujuan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $getKeluar = mysqli_query($conn, "
                                                SELECT k.tanggal, s.nama_barang, k.jumlah_barang, k.nama_penerima 
                                                FROM barang_keluar k 
                                                JOIN stok_barang s ON k.id_barang = s.id_barang 
                                                ORDER BY k.tanggal DESC
                                            ");
                                            while ($row = mysqli_fetch_array($getKeluar)) {
                                                echo "<tr>
                                                    <td>{$row['tanggal']}</td>
                                                    <td>{$row['nama_barang']}</td>
                                                    <td>{$row['jumlah_barang']}</td>
                                                    <td>{$row['nama_penerima']}</td>
                                                </tr>";
                                            }
                                            ?>
                                        </tbody>
                                    </table>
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
        <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" crossorigin="anonymous"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="js/scripts.js"></script>
        <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js" crossorigin="anonymous"></script>
        <script src="https://cdn.datatables.net/1.10.20/js/dataTables.bootstrap4.min.js" crossorigin="anonymous"></script>
        <script src="assets/demo/datatables-demo.js"></script>
        <script>
            $('#dataTableStok').DataTable();
            $('#dataTable1').DataTable();
            $('#dataTable2').DataTable();
        </script>
    </body>
</html>