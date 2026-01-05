<?php
// alter_table.php
$conn = new mysqli("localhost", "root", "", "sunshine");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "ALTER TABLE menu ADD COLUMN status ENUM('tersedia', 'habis') NOT NULL DEFAULT 'tersedia'";

if ($conn->query($sql) === TRUE) {
    echo "Column 'status' added successfully to 'menu' table.";
} else {
    echo "Error altering table: " . $conn->error;
}

$conn->close();
?>
