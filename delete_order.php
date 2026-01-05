<?php
require 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = (int)$_POST['order_id'];
    
    try {
        // Mulai transaksi
        $conn->begin_transaction();
        
        // Hapus item pesanan terlebih dahulu karena ada foreign key constraint
        $stmt = $conn->prepare("DELETE FROM order_items WHERE orders_id = ?");
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        
        // Hapus pesanan utama
        $stmt = $conn->prepare("DELETE FROM orders WHERE id = ?");
        $stmt->bind_param("i", $order_id);
        $stmt->execute();
        
        // Commit transaksi
        $conn->commit();
        
        header("Location: admin_orders.php?success=1");
        exit;
    } catch (Exception $e) {
        // Rollback jika ada error
        $conn->rollback();
        header("Location: admin_orders.php?error=" . urlencode("Gagal menghapus pesanan: " . $e->getMessage()));
        exit;
    }
} else {
    header("Location: admin_orders.php");
    exit;
}
?>