<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'member') {
    header("Location: index.php");
    exit;
}

$id = $_SESSION['user_id'];
$sql = "SELECT * FROM member WHERE member_id = $id";
$result = $conn->query($sql);
$member = $result->fetch_assoc();

// Get active package info if any (This part needs the payments table join or a status check)
// For now, let's just show basic info
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Dashboard - Gym Membership</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="sidebar">
        <div class="logo">
            <h2>Gym Member</h2>
        </div>
        <ul>
            <li><a href="member_dashboard.php" class="active"><i class="fas fa-home"></i> Dashboard</a></li>
            <!-- Add more menus like 'Riwayat Pembayaran', 'Profil', etc. -->
            <li><a href="auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
        </ul>
    </div>

    <div class="main-content">
        <header>
            <h1>Selamat Datang, <?= htmlspecialchars($member['nama']) ?></h1>
            <div class="user-info">
                <span><?= htmlspecialchars($member['username']) ?></span>
            </div>
        </header>

        <div class="cards">
            <div class="card">
                <div class="card-icon" style="background: #e1f5fe; color: #0288d1;">
                    <i class="fas fa-id-card"></i>
                </div>
                <div class="card-info">
                    <h3>ID Member</h3>
                    <p><?= htmlspecialchars($member['no_member']) ?></p>
                </div>
            </div>
            <div class="card">
                <div class="card-icon" style="background: #e8f5e9; color: #388e3c;">
                    <i class="fas fa-calendar-check"></i>
                </div>
                <div class="card-info">
                    <h3>Tanggal Daftar</h3>
                    <p><?= date('d M Y', strtotime($member['tgl_daftar'])) ?></p>
                </div>
            </div>
            <!-- Add Active Package Card here later -->
        </div>

        <div class="recent-orders">
            <h2>Profil Saya</h2>
            <table>
                <tr>
                    <th width="200">Nama Lengkap</th>
                    <td><?= htmlspecialchars($member['nama']) ?></td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td><?= htmlspecialchars($member['email']) ?></td>
                </tr>
                <tr>
                    <th>Alamat</th>
                    <td><?= htmlspecialchars($member['alamat']) ?></td>
                </tr>
                <tr>
                    <th>Telepon</th>
                    <td><?= htmlspecialchars($member['phone']) ?></td>
                </tr>
                 <tr>
                    <th>Jenis Kelamin</th>
                    <td><?= $member['jenis_kelamin'] ?></td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>
