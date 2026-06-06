<?php
function cart_load_from_db($pdo) {
    if (!isset($_SESSION['user_id'])) return;
    $stmt = $pdo->prepare("
        SELECT p.id, p.name, p.price, p.image_class, p.image, c.quantity
        FROM cart c
        JOIN products p ON c.product_id = p.id
        WHERE c.user_id = ?
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $rows = $stmt->fetchAll();
    $_SESSION['cart'] = [];
    foreach ($rows as $row) {
        $_SESSION['cart'][] = [
            'id' => $row['id'],
            'name' => $row['name'],
            'price' => $row['price'],
            'image_class' => $row['image_class'],
            'image' => $row['image'],
            'quantity' => (int)$row['quantity'],
        ];
    }
}

function cart_save_to_db($pdo) {
    if (!isset($_SESSION['user_id'])) return;
    $pdo->prepare("DELETE FROM cart WHERE user_id = ?")->execute([$_SESSION['user_id']]);
    if (!empty($_SESSION['cart'])) {
        $stmt = $pdo->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
        foreach ($_SESSION['cart'] as $item) {
            $stmt->execute([$_SESSION['user_id'], $item['id'], $item['quantity']]);
        }
    }
}
