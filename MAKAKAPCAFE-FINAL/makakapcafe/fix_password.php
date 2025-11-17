<?php
require_once 'config.php';

$hashedPassword = password_hash('password', PASSWORD_DEFAULT);

$stmt = $pdo->prepare("UPDATE users SET password = ? WHERE username = 'cashier'");
$stmt->execute([$hashedPassword]);

echo "Cashier password updated successfully.";
?>
