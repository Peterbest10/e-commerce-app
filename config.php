<?php
// config.php

declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$DB_HOST = "localhost";
$DB_NAME = "ecommerce_app";
$DB_USER = "root";
$DB_PASS = ""; // J'utilise XAMPP 

try {
    $pdo = new PDO(
        "mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    error_log("DB Connection Error: " . $e->getMessage());
    die("Erreur de connexion. Réessayez plus tard.");
}

function get_all_products(PDO $pdo): array {
    // ✅ virgule ajoutée
    $stmt = $pdo->query("SELECT id, name, price, description, image FROM products ORDER BY id DESC");
    return $stmt->fetchAll();
}

function get_product(PDO $pdo, int $id): ?array {
    // ✅ virgule ajoutée
    $stmt = $pdo->prepare("SELECT id, name, price, description, image FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();
    return $product ?: null;
}

function money(float $v): string {
    return number_format($v, 2);
}

function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return (string)$_SESSION['csrf_token'];
}

function verify_csrf(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        return;
    }

    $token = $_POST['csrf_token'] ?? '';
    if (!$token || empty($_SESSION['csrf_token']) || !hash_equals((string)$_SESSION['csrf_token'], (string)$token)) {
        die("Requête invalide (CSRF).");
    }
}