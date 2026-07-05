<?php
require_once 'includes/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: order.php');
    exit;
}

$customer_name = $_POST['customer_name'] ?? '';
$customer_phone = $_POST['customer_phone'] ?? '';
$order_type = $_POST['order_type'] ?? 'dine_in';
$notes = $_POST['notes'] ?? '';
$items = json_decode($_POST['order_items'] ?? '[]', true);

if (empty($customer_name) || empty($items)) {
    $_SESSION['error'] = '⚠️ Nama dan pesanan harus diisi!';
    header('Location: order.php');
    exit;
}

try {
    $pdo->beginTransaction();
    
    $total = 0;
    foreach($items as $item) {
        $total += $item['price'] * $item['quantity'];
    }
    
    $order_number = 'SIKOLA-' . date('Ymd') . '-' . rand(1000, 9999);
    
    $stmt = $pdo->prepare("INSERT INTO orders (order_number, customer_name, customer_phone, order_type, total_amount, notes) 
                           VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$order_number, $customer_name, $customer_phone, $order_type, $total, $notes]);
    $order_id = $pdo->lastInsertId();
    
    foreach($items as $item) {
        $stmt = $pdo->prepare("INSERT INTO order_items (order_id, menu_item_id, quantity, price, notes) 
                               VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$order_id, $item['id'], $item['quantity'], $item['price'], $item['notes'] ?? '']);
    }
    
    $pdo->commit();
    
    $_SESSION['success'] = '✅ Pesanan berhasil! Nomor order: ' . $order_number;
    header('Location: order.php');
    
} catch(Exception $e) {
    $pdo->rollBack();
    $_SESSION['error'] = '❌ Gagal memproses: ' . $e->getMessage();
    header('Location: order.php');
}