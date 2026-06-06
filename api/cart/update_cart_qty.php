<?php
session_start();
require '../../config/config.php';
require '../../includes/cart_db.php';

header('Content-Type: application/json');

cart_load_from_db($pdo);

$input = json_decode(file_get_contents('php://input'), true);
$product_id = $input['product_id'] ?? null;
$action = $input['action'] ?? null;

if (!$product_id || !in_array($action, ['increase', 'decrease'], true)) {
    echo json_encode(['success' => false, 'message' => 'Missing or invalid parameters']);
    exit;
}

if (!isset($_SESSION['cart'])) {
    echo json_encode(['success' => false, 'message' => 'Cart is empty']);
    exit;
}

$found = false;
foreach ($_SESSION['cart'] as &$item) {
    if ($item['id'] == $product_id) {
        if ($action === 'increase') {
            $item['quantity']++;
        } elseif ($action === 'decrease') {
            $item['quantity']--;
            if ($item['quantity'] <= 0) {
                $_SESSION['cart'] = array_values(array_filter($_SESSION['cart'], fn($i) => $i['id'] != $product_id));
            }
        }
        $found = true;
        break;
    }
}
unset($item);

cart_save_to_db($pdo);

$cart_count = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0;
$cart_total = isset($_SESSION['cart']) ? array_sum(array_map(fn($i) => $i['price'] * $i['quantity'], $_SESSION['cart'])) : 0;

echo json_encode([
    'success' => $found,
    'cart_count' => $cart_count,
    'cart_total' => number_format($cart_total, 2)
]);
