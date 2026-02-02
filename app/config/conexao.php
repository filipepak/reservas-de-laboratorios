<?php
declare(strict_types=1);

global $pdo;

$host = "localhost";
$db   = "reservas_lab";
$user = "root";
$pass = "";

$options = [
  PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
  PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
  $pdo = new PDO(
    "mysql:host={$host};dbname={$db};charset=utf8mb4",
    $user,
    $pass,
    $options
  );
} catch (PDOException $e) {
  http_response_code(500);
  die("Erro de conexão com o banco: " . $e->getMessage());
}

return $pdo; // ✅ ESSENCIAL
