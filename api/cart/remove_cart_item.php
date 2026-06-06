<?php
session_start();
require '../../config/config.php';
require '../../includes/cart_db.php';

header('Content-Type: application/json');

cart_load_from_db($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $product_id = $input['product_id'] ?? null;

    if ($product_id && isset($_SESSION['cart'])) {
        foreach ($_SESSION['cart'] as $key => $item) {
            if ($item['id'] == $product_id) {
                unset($_SESSION['cart'][$key]);
                $_SESSION['cart'] = array_values($_SESSION['cart']);
                break;
            }
        }

        cart_save_to_db($pdo);
        
        $cart_count = array_sum(array_column($_SESSION['cart'], 'quantity'));
        echo json_encode(['success' => true, 'cart_count' => $cart_count]);
        exit;
    }
}

echo json_encode(['success' => false, 'message' => 'Invalid request']);
?>