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
        <title>Barang Keluar</title>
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
                        <h1 class="mt-4">Barang Keluar</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                            <li class="breadcrumb-item active">Barang Keluar</li>
                        </ol>
                        <div class="card mb-4">
                            <div class="card-header">
                                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#myModal">
                                    Tambah Barang keluar
                                </button>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Tanggal</th>
                                                <th>Nama Barang</th>
                                                <th>Nama Penerima</th>
                                                <th>Jumlah Barang</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                                $getAllData = mysqli_query($conn, "
                                                    SELECT s.id_barang, k.id_keluar, k.tanggal, s.nama_barang, k.nama_penerima, k.jumlah_barang 
                                                    FROM barang_keluar k 
                                                    JOIN stok_barang s ON k.id_barang = s.id_barang
                                                    ORDER BY k.tanggal DESC
                                                ");
                                                $i = 1;
                                                while($data = mysqli_fetch_array($getAllData)) {
                                                    $idBarang = $data['id_barang'];
                                                    $idKeluar = $data['id_keluar'];
                                                    $tanggal = $data['tanggal'];
                                                    $namaBarang = $data['nama_barang'];
                                                    $namaPenerima = $data['nama_penerima'];
                                                    $jumlahBarang = $data['jumlah_barang'];
                                            ?>
                                            <tr>
                                                <td><?= $i++; ?></td>
                                                <td><?= $tanggal; ?></td>
                                                <td><?= $namaBarang; ?></td>
                                                <td><?= $namaPenerima; ?></td>
                                                <td><?= $jumlahBarang; ?></td>
                                                <td>
                                                    <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#edit<?=$idKeluar;?>">
                                                        Edit
                                                    </button>
                                                    <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#delete<?=$idKeluar;?>">
                                                        Hapus
                                                    </button>
                                                </td>
                                            </tr>
                                             <!-- Modals edit-->
                                            <div class="modal fade" id="edit<?=$idKeluar;?>">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <!-- Modal Header -->
                                                        <div class="modal-header">
                                                            <h4 class="modal-title">Edit Barang</h4>
                                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                        </div>
                                                        <!-- Modal body -->
                                                        <form method="post">
                                                            <div class="modal-body">
                                                                <label class="mb-1">Nama Penerima</label>
                                                                <input type="text" name="namaPenerima" value="<?=$namaPenerima;?>" class="form-control" required>
                                                                <br>
                                                                <input type="hidden" name="idKeluar" value="<?=$idKeluar;?>">
                                                                <div class="text-right">
                                                                    <button type="submit" name="editOutItems" class="btn btn-primary">Kirim</button> 
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                             <!-- Modals delete-->
                                            <div class="modal fade" id="delete<?=$idKeluar;?>">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <!-- Modal Header -->
                                                        <div class="modal-header">
                                                            <h4 class="modal-title">Hapus Barang</h4>
                                                            <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                        </div>
                                                        <!-- Modal body -->
                                                        <form method="post">
                                                            <div class="modal-body">
                                                                Apakah Anda yakin ingin menghapusnya?
                                                                <input type="hidden" name="idKeluar" value="<?=$idKeluar;?>">
                                                                <br>
                                                                <br>
                                                                <div class="text-right">
                                                                    <button type="submit" name="deleteOutItems" class="btn btn-danger">Hapus</button> 
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php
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
    </body>
    <!-- Modal tambah barang -->
    <div class="modal" id="myModal">
        <div class="modal-dialog">
            <div class="modal-content">
                <!-- Modal Header -->
                <div class="modal-header">
                    <h4 class="modal-title">Tambah Barang Keluar</h4>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <!-- Modal body -->
                <form method="post">
                    <div class="modal-body">
                        <label class="mb-1">Nama Barang</label>
                        <select name="namaBarang" class="form-control">
                            <?php 
                                $getStokBarang = mysqli_query($conn, "select * from stok_barang");
                                while ($fetcharray = mysqli_fetch_array($getStokBarang)) {
                                    $namaBarang = $fetcharray['nama_barang'];
                                    $idBarang = $fetcharray['id_barang'];

                            ?>

                            <option value ="<?=$idBarang;?>"><?=$namaBarang;?></option>

                            <?php
                                }
                            ?>
                        </select>
                        <br>
                        <label class="mb-1">Nama Penerima</label>
                        <input type="text" name="namaPenerima" placeholder="Masukkan Nama Penerima" class="form-control" required>
                        <br>
                        <label class="mb-1">Jumlah Barang</label>
                        <input type="number" name="jumlahBarang" placeholder="Masukkan Jumlah Barang" class="form-control" required>
                        <br>
                        <div class="text-right">
                            <button type="submit" name="addItemsOut" class="btn btn-primary">Kirim</button> 
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</html>