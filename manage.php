<?php
require_once '../../config/database.php';
require_once '../../includes/auth_check.php';
require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

$member_id = '';
$paket_id = '';
$tgl_bayar = date('Y-m-d');
$jumlah_bayar = '';
$metode = 'cash';
$status = 'paid';

// Fetch Options
$members = $conn->query("SELECT * FROM member ORDER BY nama ASC");
$packages = $conn->query("SELECT * FROM paket_membership WHERE is_active = 1 ORDER BY harga ASC");

// Prepare JS array for package prices and durations
$package_data = [];
while($pack = $packages->fetch_assoc()) {
    $package_data[$pack['paket_id']] = $pack;
}
// Reset pointer for dropdown
$packages->data_seek(0);


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $member_id = $_POST['member_id'];
    $paket_id = $_POST['paket_id'];
    $tgl_bayar = $_POST['tgl_bayar'];
    $jumlah_bayar = $_POST['jumlah_bayar'];
    $metode = $_POST['metode'];
    $status = $_POST['status'];

    // Calculate jatuh_tempo
    $durasi_bulan = $package_data[$paket_id]['durasi_bulan'];
    $jatuh_tempo = date('Y-m-d', strtotime("+$durasi_bulan month", strtotime($tgl_bayar)));

    $sql = "INSERT INTO pembayaran (member_id, paket_id, tgl_bayar, jatuh_tempo, jumlah_bayar, metode, status) 
            VALUES ('$member_id', '$paket_id', '$tgl_bayar', '$jatuh_tempo', '$jumlah_bayar', '$metode', '$status')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>window.location='index.php';</script>";
    } else {
        echo "<div class='alert alert-danger'>Error: " . $sql . "<br>" . $conn->error . "</div>";
    }
}
?>

<div class="form-container">
    <h2>Tambah Transaksi</h2>
    <form method="POST" action="">
        <div class="form-group">
            <label>Member</label>
            <select name="member_id" class="form-control" required>
                <option value="">-- Pilih Member --</option>
                <?php while ($m = $members->fetch_assoc()): ?>
                    <option value="<?= $m['member_id'] ?>"><?= $m['no_member'] ?> - <?= $m['nama'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Paket Membership</label>
            <select name="paket_id" id="paket_select" class="form-control" required onchange="updateInfo()">
                <option value="">-- Pilih Paket --</option>
                <?php foreach ($package_data as $p): ?>
                    <option value="<?= $p['paket_id'] ?>" data-price="<?= $p['harga'] ?>" data-duration="<?= $p['durasi_bulan'] ?>"><?= $p['nama_paket'] ?> (<?= $p['durasi_bulan'] ?> Bln) - Rp <?= number_format($p['harga'], 0, ',', '.') ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Metode Pembayaran</label>
            <select name="metode" class="form-control" required>
                <option value="cash">Cash</option>
                <option value="transfer">Transfer Bank</option>
                <option value="kartu">Kartu Kredit/Debit</option>
                <option value="ewallet">E-Wallet</option>
            </select>
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="status" class="form-control" required>
                <option value="paid">Paid (Lunas)</option>
                <option value="pending">Pending (Menunggu)</option>
            </select>
        </div>

        <div class="form-group">
            <label>Tanggal Bayar</label>
            <input type="date" name="tgl_bayar" id="tgl_bayar" class="form-control" value="<?= $tgl_bayar ?>" required onchange="updateInfo()">
        </div>

        <div class="form-group">
            <label>Total Bayar (Rp)</label>
            <input type="number" name="jumlah_bayar" id="jumlah_bayar" class="form-control" required readonly placeholder="Pilih paket dahulu">
        </div>

        <div class="form-group">
            <label>Jatuh Tempo (Estimasi)</label>
            <input type="text" id="estimasi_tempo" class="form-control" readonly style="background: rgba(255,255,255,0.05);">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Transaksi</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<script>
function updateInfo() {
    var select = document.getElementById("paket_select");
    var selectedOption = select.options[select.selectedIndex];
    if(!selectedOption.value) return;

    var price = selectedOption.getAttribute("data-price");
    var duration = parseInt(selectedOption.getAttribute("data-duration"));
    document.getElementById("jumlah_bayar").value = price;

    var tglBayar = document.getElementById("tgl_bayar").value;
    if(tglBayar) {
        var date = new Date(tglBayar);
        date.setMonth(date.getMonth() + duration);
        var dd = String(date.getDate()).padStart(2, '0');
        var mm = String(date.getMonth() + 1).padStart(2, '0'); 
        var yyyy = date.getFullYear();
        document.getElementById("estimasi_tempo").value = dd + '/' + mm + '/' + yyyy;
    }
}
</script>

<?php require_once '../../includes/footer.php'; ?>
