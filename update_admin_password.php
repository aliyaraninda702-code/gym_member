<?php
require_once 'config/database.php';

$password = 'admin123';
$hash = password_hash($password, PASSWORD_DEFAULT);

$username = 'admin';
$stmt = $conn->prepare("UPDATE users SET password = ? WHERE username = ?");
$stmt->bind_param("ss", $hash, $username);

if ($stmt->execute()) {
    echo "Password updated successfully for user '$username'.\n";
    echo "New hash: " . $hash . "\n";
} else {
    echo "Error updating password: " . $conn->error . "\n";
}

$stmt->close();
$conn->close();
?>
