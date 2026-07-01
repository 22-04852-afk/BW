<?php
require 'db_config.php';

$test_email = 'angeli.uybomping@andisonindustrial.com';
$test_password = 'test123';
$hashed_password = password_hash($test_password, PASSWORD_BCRYPT);

$stmt = $conn->prepare('UPDATE users SET password = ? WHERE email = ?');
$stmt->bind_param('ss', $hashed_password, $test_email);
$stmt->execute();

echo "Password updated for " . $test_email . " to: " . $test_password;
?>
