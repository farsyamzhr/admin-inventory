<?php
require 'function.php';
require_once 'dompdf/autoload.inc.php';

use Dompdf\Dompdf;

$getAll = mysqli_query($conn, "
    SELECT m.tanggal, s.nama_barang, m.jumlah_barang, 'Masuk' as jenis, m.keterangan as info 
    FROM barang_masuk m
    JOIN stok_barang s ON m.id_barang = s.id_barang
    UNION
    SELECT k.tanggal, s.nama_barang, k.jumlah_barang, 'Keluar' as jenis, k.nama_penerima as info 
    FROM barang_keluar k
    JOIN stok_barang s ON k.id_barang = s.id_barang
    ORDER BY tanggal DESC
");

$html = '
<h2 style="text-align:center;">Laporan Riwayat Barang Masuk dan Keluar</h2>
<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>Nama Barang</th>
            <th>Jumlah</th>
            <th>Jenis</th>
            <th>Keterangan / Tujuan</th>
        </tr>
    </thead>
    <tbody>';

while ($row = mysqli_fetch_array($getAll)) {
    $html .= "<tr>
        <td>{$row['tanggal']}</td>
        <td>{$row['nama_barang']}</td>
        <td>{$row['jumlah_barang']}</td>
        <td>{$row['jenis']}</td>
        <td>{$row['info']}</td>
    </tr>";
}

$html .= '</tbody></table><br><br><p style="text-align:right;">Dicetak pada: ' . date("d-m-Y H:i") . '</p>';

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream("Laporan_Riwayat_Barang.pdf", array("Attachment" => 1));
?>