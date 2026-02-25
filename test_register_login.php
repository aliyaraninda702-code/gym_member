<?php
require_once 'config/database.php';
session_start();

// 1. Test Registration
echo "Testing Registration...\n";
$username = 'testmember_' . time();
$password = 'password123';
$nama = 'Test Member';
$kode_member = 'GM_TEST_' . time();

$hashed = password_hash($password, PASSWORD_DEFAULT);
$sql = "INSERT INTO members (kode_member, nama, username, password, jenis_kelamin, tgl_daftar) 
        VALUES ('$kode_member', '$nama', '$username', '$hashed', 'L', NOW())";

if ($conn->query($sql) === TRUE) {
    echo "[PASS] Registration (Insert Member) successful.\n";
} else {
    echo "[FAIL] Registration failed: " . $conn->error . "\n";
    exit;
}

// 2. Test Login Logic (Simulate login_process.php)
echo "Testing Login Logic...\n";
$sql_check = "SELECT * FROM members WHERE username = '$username'";
$result = $conn->query($sql_check);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    if (password_verify($password, $row['password'])) {
        echo "[PASS] Password verification successful.\n";
        echo "[PASS] Login simulation successful. Role: Member.\n";
    } else {
        echo "[FAIL] Password verification failed.\n";
    }
} else {
    echo "[FAIL] User not found after insertion.\n";
}

// Cleanup
$conn->query("DELETE FROM members WHERE username = '$username'");
echo "Test data cleaned up.\n";
?>
