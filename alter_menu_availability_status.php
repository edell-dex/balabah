<?php
// alter_menu_availability_status.php
$conn = new mysqli("localhost", "root", "", "sunshine");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Add new 'availability_status' column to 'menu' table
$sql = "ALTER TABLE menu ADD COLUMN availability_status ENUM('tersedia', 'habis') NOT NULL DEFAULT 'tersedia'";

if ($conn->query($sql) === TRUE) {
    echo "Column 'availability_status' added successfully to 'menu' table.";
} else {
    echo "Error altering table: " . $conn->error;
}

$conn->close();
?>
