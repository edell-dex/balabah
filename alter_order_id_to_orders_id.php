<?php
// alter_order_id_to_orders_id.php
$conn = new mysqli("localhost", "root", "", "balabah");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Rename 'order_id' column to 'orders_id' in 'order_items' table
$sql = "ALTER TABLE order_items CHANGE order_id orders_id INT(11) NOT NULL";

if ($conn->query($sql) === TRUE) {
    echo "Column 'order_id' renamed to 'orders_id' successfully in 'order_items' table.";
} else {
    echo "Error renaming column: " . $conn->error;
}

$conn->close();
?>
