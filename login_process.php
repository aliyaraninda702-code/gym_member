<?php
session_start();
require_once '../config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];

    // Cek di tabel admin
    $sql_admin = "SELECT admin_id, username, password FROM admin WHERE username = '$username'";
    $result_admin = $conn->query($sql_admin);

    if ($result_admin->num_rows > 0) {
        $row = $result_admin->fetch_assoc();
        // Verify hashed password
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['admin_id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = 'admin';
            header("Location: " . BASE_URL . "index.php");
            exit;
        }
    }

    // Login Failed
    header("Location: " . BASE_URL . "login.php?error=Username atau Password salah!");
    exit;

} else {
    header("Location: " . BASE_URL . "login.php");
    exit;
}
?>
