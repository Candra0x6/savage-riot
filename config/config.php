<?php
$host = getenv('DB_HOST') ?: 'mysql_savage_riot';
$db   = getenv('DB_NAME') ?: 'savage_riot_db';
$user = getenv('DB_USER') ?: 'savage_user';
$pass = getenv('DB_PASS') ?: 'savage_password';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
?>