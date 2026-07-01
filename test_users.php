<?php
require 'db_config.php';
$result = $conn->query('SELECT id, email, password FROM users LIMIT 10');
while($row = $result->fetch_assoc()) {
    echo $row['email'] . ' => ' . substr($row['password'], 0, 20) . "...\n";
}
?>
