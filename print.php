<?php
require_once '../../config/database.php';

$id = $_GET['id'];
$sql = "SELECT p.*, m.nama as nama_member, m.alamat, pk.nama_paket 
        FROM pembayaran p 
        JOIN member m ON p.member_id = m.member_id 
        JOIN paket_membership pk ON p.paket_id = pk.paket_id 
        WHERE p.bayar_id = $id";
$result = $conn->query($sql);
$data = $result->fetch_assoc();

if (!$data) {
    die("Transaksi tidak ditemukan");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Kwitansi - <?= $data['no_transaksi'] ?></title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; width: 80mm; margin: 0 auto; color: #000; }
        .header { text-align: center; border-bottom: 2px dashed #000; padding-bottom: 10px; margin-bottom: 10px; }
        .header h2 { margin: 0; }
        .details { margin-bottom: 10px; }
        .details table { width: 100%; font-size: 14px; }
        .total { border-top: 2px dashed #000; padding-top: 10px; text-align: right; font-weight: bold; }
        .footer { text-align: center; margin-top: 20px; font-size: 12px; }
    </style>
</head>
<body onload="window.print()">
    <div class="header">
        <h2>GYM MEMBERSHIP</h2>
        <p>Jl. Hanya Sebatas Teman No.55, Patah Hati</p>
    </div>
    
    <div class="details">
        <table>
            <tr>
                <td>ID Bayar</td>
                <td>: #<?= $data['bayar_id'] ?></td>
            </tr>
            <tr>
                <td>Metode</td>
                <td>: <?= ucfirst($data['metode']) ?></td>
            </tr>
            <tr>
                <td>Tempo</td>
                <td>: <?= date('d/m/Y', strtotime($data['jatuh_tempo'])) ?></td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td>: <?= date('d/m/Y', strtotime($data['tgl_bayar'])) ?></td>
            </tr>
            <tr>
                <td>Member</td>
                <td>: <?= $data['nama_member'] ?></td>
            </tr>
            <tr>
                <td>Paket</td>
                <td>: <?= $data['nama_paket'] ?></td>
            </tr>
        </table>
    </div>

    <div class="total">
        TOTAL: Rp <?= number_format($data['jumlah_bayar'], 0, ',', '.') ?>
    </div>

    <div class="footer">
        <p>Terima kasih telah bergabung!</p>
        <p>-- Simpan struk ini sebagai bukti pembayaran --</p>
    </div>
</body>
</html>
