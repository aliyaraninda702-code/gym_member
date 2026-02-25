<nav id="sidebar">
    <div class="sidebar-header">
        <h3><i class="fas fa-dumbbell"></i> Gym System</h3>
    </div>

    <ul class="list-unstyled components">
        <li class="<?= (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'active' : '' ?>">
            <a href="<?= BASE_URL ?>index.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        </li>
        <li class="<?= (strpos($_SERVER['PHP_SELF'], 'modules/members') !== false) ? 'active' : '' ?>">
            <a href="<?= BASE_URL ?>modules/members/index.php"><i class="fas fa-users"></i> Data Member</a>
        </li>
        <li class="<?= (strpos($_SERVER['PHP_SELF'], 'modules/packages') !== false) ? 'active' : '' ?>">
            <a href="<?= BASE_URL ?>modules/packages/index.php"><i class="fas fa-box"></i> Paket Membership</a>
        </li>
        <li class="<?= (strpos($_SERVER['PHP_SELF'], 'modules/payments') !== false) ? 'active' : '' ?>">
            <a href="<?= BASE_URL ?>modules/payments/index.php"><i class="fas fa-money-bill-wave"></i> Pembayaran</a>
        </li>
        <li class="<?= (strpos($_SERVER['PHP_SELF'], 'modules/reports') !== false) ? 'active' : '' ?>">
            <a href="<?= BASE_URL ?>modules/reports/index.php"><i class="fas fa-file-alt"></i> Laporan</a>
        </li>
    </ul>

    <div class="sidebar-footer">
        <a href="<?= BASE_URL ?>auth/logout.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>
</nav>

<!-- Page Content  -->
<div id="content">
    <nav class="navbar">
        <button type="button" id="sidebarCollapse" class="btn-toggle">
            <i class="fas fa-bars"></i>
        </button>
        <div class="user-info" style="color: var(--text-color);">
            Selamat Datang, <strong><?= isset($_SESSION['nama_lengkap']) ? htmlspecialchars($_SESSION['nama_lengkap']) : 'Admin' ?></strong>
        </div>
    </nav>

    <div class="main-content">
