<?php
// File: update_status.php
$conn = new mysqli("localhost", "root", "", "balabah");

if (!empty($_POST)) {
    if (isset($_POST['orders_id'], $_POST['status'])) {
        $orders_id = (int)$_POST['orders_id'];
        $status = $conn->real_escape_string($_POST['status']);
        $conn->query("UPDATE orders SET status='$status' WHERE id=$orders_id");
        header("Location: admin_orders.php");
        exit;
    } elseif (isset($_POST['menu_id'], $_POST['availability_status'])) {
        $menu_id = (int)$_POST['menu_id'];
        $availability_status = $conn->real_escape_string($_POST['availability_status']);
        $conn->query("UPDATE menu SET availability_status='$availability_status' WHERE id=$menu_id");
        header("Location: admin_menu.php");
        exit;
    }
}

// Fallback: redirect if POST missing expected keys or empty
header("Location: dashboard.php");
?>