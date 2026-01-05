<?php
require 'koneksi.php';

$name = $_POST['name'];
$description = $_POST['description'];
$price = $_POST['price'];
$category = $_POST['category'];
$availability_status = isset($_POST['status']) ? $_POST['status'] : 'tersedia';

$target_dir = "uploads/";
$image_name = basename($_FILES["image"]["name"]);
$target_file = $target_dir . $image_name;

if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
  $stmt = $conn->prepare("INSERT INTO menu (name, description, price, category, image, availability_status) VALUES (?, ?, ?, ?, ?, ?)");
  $stmt->bind_param("ssisss", $name, $description, $price, $category, $image_name, $availability_status);
  if ($stmt->execute()) {
    header("Location: admin_menu.php");
    exit;
  } else {
    echo "Gagal menambahkan menu.";
  }
  $stmt->close();
} else {
  echo "Gagal mengupload gambar.";
}
$conn->close();
?>
