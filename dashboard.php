<?php
require_once 'config/database.php';
require_once 'includes/header.php';

// Fetch quick stats
$total_members = $conn->query("SELECT COUNT(*) as count FROM member")->fetch_assoc()['count'];
$total_income = $conn->query("SELECT SUM(jumlah_bayar) as total FROM pembayaran")->fetch_assoc()['total'];
$total_packages = $conn->query("SELECT COUNT(*) as count FROM paket_membership")->fetch_assoc()['count'];
$active_members = $conn->query("SELECT COUNT(*) as count FROM member WHERE status='active'")->fetch_assoc()['count'];
?>

<div class="dashboard-cards">
    <div class="card">
        <div class="card-icon blue">
            <i class="fas fa-users"></i>
        </div>
        <div class="card-info">
            <h3><?= $total_members ?></h3>
            <p>Total Member</p>
        </div>
    </div>
    
    <div class="card">
        <div class="card-icon green">
            <i class="fas fa-money-bill-wave"></i>
        </div>
        <div class="card-info">
            <h3>Rp <?= number_format($total_income, 0, ',', '.') ?></h3>
            <p>Total Pendapatan</p>
        </div>
    </div>

    <div class="card">
        <div class="card-icon orange">
            <i class="fas fa-dumbbell"></i>
        </div>
        <div class="card-info">
            <h3><?= $total_packages ?></h3>
            <p>Paket Tersedia</p>
        </div>
    </div>
</div>

<div class="welcome-section">
    <h2>Halo, Admin!</h2>
    <p>Selamat datang di Panel Kontrol Gym Membership. Silakan pilih menu di samping untuk mengelola data.</p>
</div>

<?php require_once 'includes/footer.php'; ?>
