<?php
require_once 'config/database.php';

$error = '';
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $conn->real_escape_string($_POST['nama']);
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $alamat = $conn->real_escape_string($_POST['alamat']);
    $no_telp = $conn->real_escape_string($_POST['no_telp']);
    $jenis_kelamin = $_POST['jenis_kelamin'];

    if ($password !== $confirm_password) {
        $error = "Password tidak cocok!";
    } else {
        // Cek username sudah ada atau belum
        $check = $conn->query("SELECT id FROM members WHERE username = '$username'");
        if ($check->num_rows > 0) {
            $error = "Username sudah digunakan!";
        } else {
            // Generate Kode Member (Format: GM + Ymd + Random 3 digit)
            // Example: GM20231025001 (Simplification: GM + Timestamp)
            // Better: GM + ID (But ID is auto increment, so we insert first? No, trigger or select max)
            // Let's use a simple Unique ID logic
            $prefix = "GM" . date("y");
            // Cari kode terakhir
            $sql_last = "SELECT kode_member FROM members WHERE kode_member LIKE '$prefix%' ORDER BY kode_member DESC LIMIT 1";
            $res_last = $conn->query($sql_last);
            if ($res_last->num_rows > 0) {
                $row_last = $res_last->fetch_assoc();
                $last_no = (int)substr($row_last['kode_member'], 4);
                $new_no = $last_no + 1;
            } else {
                $new_no = 1;
            }
            $kode_member = $prefix . str_pad($new_no, 4, "0", STR_PAD_LEFT);

            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $tgl_daftar = date("Y-m-d");

            $sql_insert = "INSERT INTO members (kode_member, nama, username, password, alamat, no_telp, jenis_kelamin, tgl_daftar) 
                           VALUES ('$kode_member', '$nama', '$username', '$hashed_password', '$alamat', '$no_telp', '$jenis_kelamin', '$tgl_daftar')";

            if ($conn->query($sql_insert) === TRUE) {
                $success = "Registrasi berhasil! Silakan login.";
            } else {
                $error = "Terjadi kesalahan: " . $conn->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Member - Gym Membership</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        /* Tambahan style khusus halaman login/register */
        .login-body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Poppins', sans-serif;
        }
        .login-container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 500px;
        }
        .login-header h2 {
            text-align: center;
            color: #333;
            margin-bottom: 10px;
        }
        .login-header p {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #333;
        }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box; /* Penting agar padding tidak menambah lebar */
        }
        .btn-login {
            width: 100%;
            padding: 12px;
            background: #764ba2;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s;
        }
        .btn-login:hover {
            background: #5a3780;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body class="login-body">
    <div class="login-container">
        <div class="login-header">
            <h2>Daftar Member Baru</h2>
            <p>Isi formulir untuk mendaftar</p>
        </div>
        
        <?php if($error): ?>
            <div class="alert-error"><?= $error ?></div>
        <?php endif; ?>
        <?php if($success): ?>
            <div class="alert-success" style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                <?= $success ?> <br>
                <a href="index.php" style="color: #155724; font-weight: bold;">Klik di sini untuk Login</a>
            </div>
        <?php endif; ?>

        <?php if(!$success): ?>
        <form action="" method="POST">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" required placeholder="Masukkan nama lengkap">
            </div>
            <div class="form-group">
                <label>Username (untuk login)</label>
                <input type="text" name="username" required placeholder="Buat username unik">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required placeholder="Buat password">
            </div>
            <div class="form-group">
                <label>Konfirmasi Password</label>
                <input type="password" name="confirm_password" required placeholder="Ulangi password">
            </div>
            <div class="form-group">
                <label>Nomor Telepon</label>
                <input type="text" name="no_telp" placeholder="Contoh: 08123456789">
            </div>
            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" rows="2" placeholder="Alamat lengkap"></textarea>
            </div>
            <div class="form-group">
                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin" required>
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                </select>
            </div>
            <button type="submit" class="btn-login">Daftar Sekarang</button>
            <div style="text-align: center; margin-top: 10px; font-size: 0.9em; color: #666;">
                Sudah punya akun? <a href="index.php" style="color: #667eea; text-decoration: none; font-weight: bold;">Login di sini</a>
            </div>
        </form>
        <?php endif; ?>
    </div>
</body>
</html>
