<?php
require 'function.php';
require_once 'dompdf/autoload.inc.php';
use Dompdf\Dompdf;

$getStok = mysqli_query($conn, "SELECT * FROM stok_barang ORDER BY nama_barang ASC");

$html = '
<h2 style="text-align:center;">Laporan Stok Barang</h2>
<table border="1" cellpadding="8" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>Nama Barang</th>
            <th>Deskripsi</th>
            <th>Stok</th>
        </tr>
    </thead>
    <tbody>';
while ($row = mysqli_fetch_array($getStok)) {
    $html .= "<tr>
        <td>{$row['nama_barang']}</td>
        <td>{$row['deskripsi']}</td>
        <td>{$row['jumlah_barang']}</td>
    </tr>";
}
$html .= '</tbody></table><p style="text-align:right;">Dicetak pada: ' . date("d-m-Y H:i") . '</p>';

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'landscape');
$dompdf->render();
$dompdf->stream("Laporan_Stok_Barang.pdf", ["Attachment" => 1]);
?>