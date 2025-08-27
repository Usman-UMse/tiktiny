<?php
// config.php
session_start();

$dbHost = 'localhost';
$dbName = 'tiktiny';
$dbUser = 'root';      // change if needed
$dbPass = '';          // change if needed

try {
  $pdo = new PDO("mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4", $dbUser, $dbPass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  ]);
} catch (PDOException $e) {
  die("DB connection failed: " . htmlspecialchars($e->getMessage()));
}

function is_logged_in(): bool {
  return isset($_SESSION['user_id']);
}

function require_login(): void {
  if (!is_logged_in()) {
    header('Location: login.php');
    exit;
  }
}

function current_user_id(): ?int {
  return $_SESSION['user_id'] ?? null;
}