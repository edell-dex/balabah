<?php
require 'koneksi.php';

$id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM menu WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

header("Location: admin_menu.php");
exit;
?>
