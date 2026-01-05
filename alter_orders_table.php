<?php
// alter_orders_table.php
$conn = new mysqli("localhost", "root", "", "balabah");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Add 'status' column to 'orders' table with ENUM values and default
$sql = "ALTER TABLE orders ADD COLUMN status ENUM('pending', 'paid', 'cancelled') NOT NULL DEFAULT 'pending'";

if ($conn->query($sql) === TRUE) {
    echo "Column 'status' added successfully to 'orders' table.";
} else {
    echo "Error altering table: " . $conn->error;
}

// Add 'catatan' column (TEXT, nullable) to 'orders' table
$sql2 = "ALTER TABLE orders ADD COLUMN catatan TEXT NULL";

if ($conn->query($sql2) === TRUE) {
    echo "Column 'catatan' added successfully to 'orders' table.";
} else {
    echo "Error altering table (catatan): " . $conn->error;
}

$conn->close();
?>
