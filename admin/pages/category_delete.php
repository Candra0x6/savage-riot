<?php
require '../../config/config.php';
require '../../config/auth.php';
require_admin();

$id = $_GET['id'];
if ($id) {
    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->execute([$id]);
}
header('Location: categories.php');
exit;
?>