<?php
require 'function.php';
require_once 'dompdf/autoload.inc.php';
use Dompdf\Dompdf;

$getKeluar = mysqli_query($conn, "
    SELECT k.tanggal, s.nama_barang, k.jumlah_barang, k.nama_penerima 
    FROM barang_keluar k 
    JOIN stok_barang s ON k.id_barang = s.id_barang 
    ORDER BY k.tanggal DESC
");

$html = '
<h2 style="text-align:center;">Laporan Barang Keluar</h2>
<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>Nama Barang</th>
            <th>Jumlah</th>
            <th>Tujuan</th>
        </tr>
    </thead>
    <tbody>';
while ($row = mysqli_fetch_array($getKeluar)) {
    $html .= "<tr>
        <td>{$row['tanggal']}</td>
        <td>{$row['nama_barang']}</td>
        <td>{$row['jumlah_barang']}</td>
        <td>{$row['nama_penerima']}</td>
    </tr>";
}
$html .= '</tbody></table><p style="text-align:right;">Dicetak pada: ' . date("d-m-Y H:i") . '</p>';

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream("Laporan_Barang_Keluar.pdf", ["Attachment" => 1]);
?>