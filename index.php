<?php
require_once '../../config/database.php';
require_once '../../includes/auth_check.php';
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-01');
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');

$sql = "SELECT p.*, m.nama as nama_member, pk.nama_paket 
        FROM pembayaran p 
        JOIN member m ON p.member_id = m.member_id 
        JOIN paket_membership pk ON p.paket_id = pk.paket_id 
        WHERE p.tgl_bayar BETWEEN '$start_date' AND '$end_date'
        ORDER BY p.tgl_bayar DESC";
$result = $conn->query($sql);

$total_income = 0;
?>

<div class="card-header-action">
    <h2>Laporan Transaksi</h2>
</div>

<div class="card" style="margin-bottom: 20px;">
    <form method="GET" action="" style="display: flex; gap: 15px; align-items: flex-end;">
        <div class="form-group" style="margin-bottom: 0;">
            <label>Dari Tanggal</label>
            <input type="date" name="start_date" class="form-control" value="<?= $start_date ?>" style="width: 200px;">
        </div>
        <div class="form-group" style="margin-bottom: 0;">
            <label>Sampai Tanggal</label>
            <input type="date" name="end_date" class="form-control" value="<?= $end_date ?>" style="width: 200px;">
        </div>
        <div style="margin-left: auto; display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filter</button>
            <button type="button" onclick="window.print()" class="btn btn-secondary"><i class="fas fa-print"></i> Cetak Laporan</button>
        </div>
    </form>
</div>

<div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>ID Bayar</th>
                <th>Member</th>
                <th>Paket</th>
                <th>Metode</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            while ($row = $result->fetch_assoc()):
                $total_income += $row['jumlah_bayar'];
            ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= date('d/m/Y', strtotime($row['tgl_bayar'])) ?></td>
                <td>#<?= $row['bayar_id'] ?></td>
                <td><?= htmlspecialchars($row['nama_member']) ?></td>
                <td><?= htmlspecialchars($row['nama_paket']) ?></td>
                <td><?= ucfirst($row['metode']) ?></td>
                <td style="text-align: right;">Rp <?= number_format($row['jumlah_bayar'], 0, ',', '.') ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
        <tfoot>
            <tr style="background: rgba(255,255,255,0.1); font-weight: bold;">
                <td colspan="5" style="text-align: right;">TOTAL PEMASUKAN</td>
                <td style="text-align: right; color: var(--success-color);">Rp <?= number_format($total_income, 0, ',', '.') ?></td>
            </tr>
        </tfoot>
    </table>
</div>

<style>
@media print {
    #sidebar, .navbar, .card-header-action, .btn {
        display: none !important;
    }
    #content {
        margin-left: 0 !important;
        background: white !important;
        color: black !important;
    }
    .table th, .table td {
        color: black !important;
        border-bottom: 1px solid #ddd !important;
    }
    body {
        background: white !important;
    }
}
</style>

<?php require_once '../../includes/footer.php'; ?>
