<?php
// File: fix_admin_password.php
require 'koneksi.php';

$username = 'admin';
$password = 'ichiucil'; // password asli
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("UPDATE admin SET password = ? WHERE username = ?");
$stmt->bind_param("ss", $hashed_password, $username);
$stmt->execute();

echo "Password admin telah diupdate dengan hash!";
?>