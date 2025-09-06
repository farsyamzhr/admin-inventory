<?php
session_start();

//connection to db
$conn = mysqli_connect("localhost", "root", "", "stok_barang"); //host, user, pass, db

//add new barang
if(isset($_POST['addNewBarang'])) {
    $namaBarang = $_POST['namaBarang'];
    $deskripsiBarang = $_POST['deskripsiBarang'];
    $jumlahBarang = $_POST['jumlahBarang'];

    $addToTable = mysqli_query($conn, "INSERT INTO stok_barang (nama_barang, deskripsi, jumlah_barang) 
    values ('$namaBarang', '$deskripsiBarang', '$jumlahBarang')");
    if($addToTable){
        header('location:stok_barang.php');
    } else {
        header('location:index.php');
    }
};

//add incoming goods
if(isset($_POST['addIncomingGoods'])) {
    $namaBarang = $_POST['namaBarang'];
    $keterangan = $_POST['keterangan'];
    $jumlahBarang = $_POST['jumlahBarang'];

    $cekNewStock = mysqli_query($conn, "select * from stok_barang where id_barang='$namaBarang'");
    $getData = mysqli_fetch_array($cekNewStock);

    $newStock = $getData['jumlah_barang'];
    $addNewStock = $newStock+$jumlahBarang;

    $addToIncomingGoods = mysqli_query($conn, "INSERT INTO barang_masuk (id_barang, keterangan, jumlah_barang) 
    values ('$namaBarang', '$keterangan', '$jumlahBarang')");
    $updateStockIncomingGoods = mysqli_query($conn, "update stok_barang set jumlah_barang='$addNewStock' where id_barang='$namaBarang'");
    if($addToIncomingGoods && $updateStockIncomingGoods){
        header('location:barang_masuk.php');
    } else {
        header('location:index.php');
    }
};

//add items out
if(isset($_POST['addItemsOut'])) {
    $namaBarang = $_POST['namaBarang'];
    $namaPenerima = $_POST['namaPenerima'];
    $jumlahBarang = $_POST['jumlahBarang'];

    $cekNewStock = mysqli_query($conn, "select * from stok_barang where id_barang='$namaBarang'");
    $getData = mysqli_fetch_array($cekNewStock);

    $newStock = $getData['jumlah_barang'];
    $addNewStock = $newStock-$jumlahBarang;

    $addToItemsOut = mysqli_query($conn, "INSERT INTO barang_keluar (id_barang, nama_penerima, jumlah_barang) 
    values ('$namaBarang', '$namaPenerima', '$jumlahBarang')");
    $updateStockIncomingGoods = mysqli_query($conn, "update stok_barang set jumlah_barang='$addNewStock' where id_barang='$namaBarang'");
    if($addToItemsOut && $updateStockIncomingGoods){
        header('location:barang_keluar.php');
    } else {
        header('location:index.php');
    }
};

//edit items from stok barang
if(isset($_POST['editItems'])) {
    $idBarang = $_POST['idBarang'];
    $namaBarang = $_POST['namaBarang'];
    $deskripsi = $_POST['deskripsi'];

    $edit = mysqli_query($conn, "update stok_barang set nama_barang='$namaBarang', deskripsi='$deskripsi' where id_barang='$idBarang'");
    if($edit){
        header('location:stok_barang.php');
    } else {
        header('location:index.php');
    }
};

//delete items from stok barang 
if(isset($_POST['deleteItems'])) {
    $idBarang = $_POST['idBarang'];

    $delete = mysqli_query($conn, "DELETE FROM stok_barang WHERE id_barang='$idBarang'");
    if($delete){
        header('location:stok_barang.php');
    } else {
        header('location:index.php');
    }
};

//edit items from barang masuk
if(isset($_POST['editIncomingItems'])) {
    $idMasuk = $_POST['idMasuk'];
    $keterangan = $_POST['keterangan'];

    $editIncomingItems = mysqli_query($conn, "update barang_masuk set keterangan='$keterangan' where id_masuk='$idMasuk'");
    if($editIncomingItems){
        header('location:barang_masuk.php');
    } else {
        header('location:index.php');
    }
};

//delete items from barang masuk
if(isset($_POST['deleteIncomingItems'])) {
    $idMasuk = $_POST['idMasuk'];

    $delete = mysqli_query($conn, "DELETE FROM barang_masuk WHERE id_masuk='$idMasuk'");
    if($delete){
        header('location:barang_masuk.php');
    } else {
        header('location:index.php');
    }
};

//edit items from barang keluar
if(isset($_POST['editOutItems'])) {
    $idKeluar = $_POST['idKeluar'];
    $namaPenerima = $_POST['namaPenerima'];

    $editOutItems = mysqli_query($conn, "update barang_keluar set nama_penerima='$namaPenerima' where id_keluar='$idKeluar'");
    if($editOutItems){
        header('location:barang_keluar.php');
    } else {
        header('location:index.php');
    }
};

//add new user
if(isset($_POST['addNewUser'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $addUser = mysqli_query($conn, "INSERT INTO login (email, password) 
    values ('$email', '$password')");
    if($addUser){
        header('location:pengguna.php');
    } else {
        header('location:index.php');
    }
};

//edit user
if(isset($_POST['editUser'])) {
    $idUser = $_POST['idUser'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $editUser = mysqli_query($conn, "update login set email='$email', password='$password' where id_user='$idUser'");
    if($editUser){
        header('location:pengguna.php');
    } else {
        header('location:index.php');
    }
};

//delete user
if(isset($_POST['deleteUser'])) {
    $idUser = $_POST['idUser'];

    $deleteUser = mysqli_query($conn, "DELETE FROM login WHERE id_user='$idUser'");
    if($deleteUser){
        header('location:pengguna.php');
    } else {
        header('location:index.php');
    }
};
?>