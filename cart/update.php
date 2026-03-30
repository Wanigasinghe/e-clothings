<?php
session_start();
header('Content-Type: application/json');

if (!isset($_POST['product_id']) || !isset($_POST['change'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
    exit;
}

$product_id = (int)$_POST['product_id'];
$change = (int)$_POST['change'];

if (!isset($_SESSION['cart'][$product_id])) {
    echo json_encode(['success' => false, 'message' => 'Product not in cart']);
    exit;
}

$_SESSION['cart'][$product_id] += $change;

if ($_SESSION['cart'][$product_id] <= 0) {
    unset($_SESSION['cart'][$product_id]);
}

$total_items = array_sum($_SESSION['cart']);

echo json_encode([
    'success' => true,
    'cart_count' => $total_items
]);
?>