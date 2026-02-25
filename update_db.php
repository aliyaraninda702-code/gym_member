<?php
require_once 'config/database.php';

// Add username and password columns to members table if they don't exist
$sql = "SHOW COLUMNS FROM members LIKE 'username'";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    $sql = "ALTER TABLE members ADD COLUMN username VARCHAR(50) UNIQUE AFTER id";
    if ($conn->query($sql) === TRUE) {
        echo "Column 'username' added successfully.<br>";
    } else {
        echo "Error adding 'username': " . $conn->error . "<br>";
    }
} else {
    echo "Column 'username' already exists.<br>";
}

$sql = "SHOW COLUMNS FROM members LIKE 'password'";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    $sql = "ALTER TABLE members ADD COLUMN password VARCHAR(255) NOT NULL AFTER username";
    if ($conn->query($sql) === TRUE) {
        echo "Column 'password' added successfully.<br>";
    } else {
        echo "Error adding 'password': " . $conn->error . "<br>";
    }
} else {
    echo "Column 'password' already exists.<br>";
}

echo "Database update check complete.";
?>
