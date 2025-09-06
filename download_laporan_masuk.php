<?php
require 'function.php';
require_once 'dompdf/autoload.inc.php';
use Dompdf\Dompdf;

$getMasuk = mysqli_query($conn, "
    SELECT m.tanggal, s.nama_barang, m.jumlah_barang, m.keterangan 
    FROM barang_masuk m 
    JOIN stok_barang s ON m.id_barang = s.id_barang 
    ORDER BY m.tanggal DESC
");

$html = '
<h2 style="text-align:center;">Laporan Barang Masuk</h2>
<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>Nama Barang</th>
            <th>Jumlah</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>';
while ($row = mysqli_fetch_array($getMasuk)) {
    $html .= "<tr>
        <td>{$row['tanggal']}</td>
        <td>{$row['nama_barang']}</td>
        <td>{$row['jumlah_barang']}</td>
        <td>{$row['keterangan']}</td>
    </tr>";
}
$html .= '</tbody></table><p style="text-align:right;">Dicetak pada: ' . date("d-m-Y H:i") . '</p>';

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream("Laporan_Barang_Masuk.pdf", ["Attachment" => 1]);
?>