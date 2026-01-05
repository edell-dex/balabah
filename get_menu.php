<?php
require_once 'koneksi.php';

header('Content-Type: application/json');

$query = "SELECT id, name, description, price, image, category FROM menu WHERE availability_status = 'tersedia'";
$result = mysqli_query($conn, $query);

$menu = [];

if ($result && mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $menu[] = [
            'id' => (int)$row['id'],
            'name' => $row['name'],
            'description' => $row['description'],
            'price' => (int)$row['price'],
            'image' => $row['image'],
            'category' => $row['category']
        ];
    }
}

echo json_encode($menu);
?>
