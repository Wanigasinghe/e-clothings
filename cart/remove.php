<?php
session_start();
header('Content-Type: application/json');

if (!isset($_POST['product_id'])) {
    echo json_encode(['success' => false, 'message' => 'Product ID required']);
    exit;
}

$product_id = (int)$_POST['product_id'];

if (isset($_SESSION['cart'][$product_id])) {
    unset($_SESSION['cart'][$product_id]);
}

$total_items = array_sum($_SESSION['cart']);

echo json_encode([
    'success' => true,
    'message' => 'Product removed from cart',
    'cart_count' => $total_items
]);
?>