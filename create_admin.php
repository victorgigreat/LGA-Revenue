<?php
include 'config.php';

$username = 'admin';
$password = 'admin123';  // Change this anytime
$fullname = 'System Administrator';

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("INSERT INTO officers (fullname, username, password) VALUES (?, ?, ?) 
                       ON DUPLICATE KEY UPDATE fullname = ?, password = ?");
$stmt->execute([$fullname, $username, $hash, $fullname, $hash]);

echo "<h2>Admin user created/updated successfully!</h2> - create_admin.php:14";
echo "<p><strong>Username:</strong> admin</p> - create_admin.php:15";
echo "<p><strong>Password:</strong> admin123</p> - create_admin.php:16";
echo "<p><a href='login.php'>Go to Login →</a></p> - create_admin.php:17";
?>