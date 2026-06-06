<?php
session_start();
require '../../config/config.php';
require '../../includes/cart_db.php';

header('Content-Type: application/json');

cart_load_from_db($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $product_id = $input['product_id'] ?? null;

    if ($product_id) {
        $stmt = $pdo->prepare("SELECT id, name, price, image_class, image FROM products WHERE id = ?");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch();

        if ($product) {
            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }

            $found = false;
            foreach ($_SESSION['cart'] as &$item) {
                if ($item['id'] == $product_id) {
                    $item['quantity']++;
                    $found = true;
                    break;
                }
            }

            if (!$found) {
                $product['quantity'] = 1;
                $_SESSION['cart'][] = $product;
            }

            cart_save_to_db($pdo);

            $cart_count = array_sum(array_column($_SESSION['cart'], 'quantity'));
            echo json_encode(['success' => true, 'cart_count' => $cart_count]);
            exit;
        }
    }
}

echo json_encode(['success' => false, 'message' => 'Invalid request']);
?>