<?php
require_once 'includes/db_connect.php';

$pass = 'admin123';
$hash = password_hash($pass, PASSWORD_DEFAULT);
$username = 'admin';

$stmt = $conn->prepare("UPDATE users SET password = ? WHERE username = ?");
$stmt->bind_param("ss", $hash, $username);

if ($stmt->execute()) {
    echo "<h1>Password updated successfully!</h1>";
    echo "<p>Admin password has been reset to: <strong>admin123</strong> (hashed).</p>";
    echo "<p>You can now <a href='admin/index.php'>login here</a>.</p>";
} else {
    echo "Error updating record: " . $conn->error;
}

$stmt->close();
$conn->close();
?>