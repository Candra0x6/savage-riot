<?php
session_start();
require '../config/config.php';
require '../includes/cart_db.php';
cart_save_to_db($pdo);
$_SESSION = [];
session_destroy();
header('Location: index.php');
exit;
?>