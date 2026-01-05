<?php
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

require 'koneksi.php';

$response = ['success' => false, 'message' => ''];

try {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!$data) {
        throw new Exception("Data pesanan tidak valid");
    }

    // Mulai transaksi
    $conn->begin_transaction();

    // Prepare order utama insert statement
    // Removed table_number as the column was deleted from DB

    $stmt = $conn->prepare("INSERT INTO orders (code, customer_name, catatan, total, status) VALUES (?, ?, ?, ?, 'pending')");
    $stmt->bind_param("sssi", $data['code'], $data['customer_name'], $data['catatan'], $data['total']);
    
    if (!$stmt->execute()) {
        throw new Exception("Gagal menyimpan pesanan: " . $stmt->error);
    }

    $order_id = $conn->insert_id;
    
    // Insert item pesanan
    $stmt_items = $conn->prepare("INSERT INTO order_items (orders_id, menu_name, price, quantity) VALUES (?, ?, ?, ?)");
    
    foreach ($data['items'] as $item) {
        $stmt_items->bind_param("isii", $order_id, $item['name'], $item['price'], $item['quantity']);
        if (!$stmt_items->execute()) {
            throw new Exception("Gagal menyimpan item pesanan: " . $stmt_items->error);
        }
    }

    // Commit transaksi jika semua berhasil
    $conn->commit();

    $response = [
        'success' => true,
        'code' => $data['code'],
        'order_id' => $order_id,
        'message' => 'Pesanan berhasil diproses'
    ];

} catch (Exception $e) {
    // Rollback jika ada error
    if (isset($conn)) $conn->rollback();

    // Log error message to a file for diagnosis
    error_log("Order processing error: " . $e->getMessage());

    $response['success'] = false;
    $response['message'] = "Error processing order: " . $e->getMessage();
    http_response_code(500);
} finally {
    echo json_encode($response);
    if (isset($conn)) $conn->close();
}
?>
