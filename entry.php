<?php
require_once '../../config/database.php';
require_once '../../includes/header.php';

// Generate Transaction Number (TRX + timestamp)
$no_transaksi = "TRX" . date("YmdHis");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $member_id = $_POST['member_id'];
    $paket_id = $_POST['paket_id'];
    $jumlah_bayar = $_POST['jumlah_bayar'];
    $metode = $_POST['metode'];
    $tgl_bayar = date('Y-m-d');
    
    // Get duration for jatuh_tempo
    $res = $conn->query("SELECT durasi_bulan FROM paket_membership WHERE paket_id = $paket_id");
    $p = $res->fetch_assoc();
    $durasi = $p['durasi_bulan'];
    $jatuh_tempo = date('Y-m-d', strtotime("+$durasi month"));

    $stmt = $conn->prepare("INSERT INTO pembayaran (member_id, paket_id, tgl_bayar, jatuh_tempo, jumlah_bayar, metode, status) VALUES (?, ?, ?, ?, ?, ?, 'paid')");
    $stmt->bind_param("iissds", $member_id, $paket_id, $tgl_bayar, $jatuh_tempo, $jumlah_bayar, $metode);
    
    if ($stmt->execute()) {
         echo "<script>window.location='index.php';</script>";
    } else {
        echo "<div class='alert-error'>Error: " . $conn->error . "</div>";
    }
}
?>

<div class="form-container">
    <h2>Input Pembayaran Member</h2>
    <form method="POST" action="">
        <div class="form-group">
            <label>Pilih Member</label>
            <select name="member_id" class="form-control" required>
                <option value="">-- Pilih Member --</option>
                <?php
                $members = $conn->query("SELECT * FROM member ORDER BY nama ASC");
                while ($m = $members->fetch_assoc()) {
                    echo "<option value='{$m['member_id']}'>{$m['no_member']} - {$m['nama']}</option>";
                }
                ?>
            </select>
        </div>

        <div class="form-group">
            <label>Pilih Paket</label>
            <select name="paket_id" id="package_select" class="form-control" required onchange="updatePrice()">
                <option value="" data-price="0">-- Pilih Paket --</option>
                <?php
                $packages = $conn->query("SELECT * FROM paket_membership WHERE is_active = 1 ORDER BY nama_paket ASC");
                while ($p = $packages->fetch_assoc()) {
                    echo "<option value='{$p['paket_id']}' data-price='{$p['harga']}'>{$p['nama_paket']} - Rp " . number_format($p['harga'],0,',','.') . "</option>";
                }
                ?>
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
            <label>Total Bayar (Rp)</label>
            <input type="number" name="jumlah_bayar" id="jumlah_bayar" class="form-control" readonly style="background: rgba(0,0,0,0.3);">
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-success">Proses Pembayaran</button>
            <a href="index.php" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<script>
function updatePrice() {
    var select = document.getElementById('package_select');
    var price = select.options[select.selectedIndex].getAttribute('data-price');
    document.getElementById('jumlah_bayar').value = price;
}
</script>
<?php require_once '../../includes/footer.php'; ?>
