<?php
// process_order.php
require_once "config.php";

// Sécurité Avec CSRF
verify_csrf();

$cart = $_SESSION['cart'] ?? [];
if (empty($cart) || !is_array($cart)) {
    die("Panier vide.");
}

$customer_name = trim((string)filter_input(INPUT_POST, 'customer_name', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
$customer_email = trim((string)filter_input(INPUT_POST, 'customer_email', FILTER_SANITIZE_EMAIL));
$delivery_address = trim((string)filter_input(INPUT_POST, 'delivery_address', FILTER_SANITIZE_FULL_SPECIAL_CHARS));

if ($customer_name === '' || $customer_email === '' || $delivery_address === '') {
    die("Veuillez remplir tous les champs.");
}
if (!filter_var($customer_email, FILTER_VALIDATE_EMAIL)) {
    die("Email invalide.");
}

// Recalculer le total côté serveur + valider les produits du panier
$total = 0.0;
foreach ($cart as $item) {
    $price = isset($item['price']) ? (float)$item['price'] : 0.0;
    $qty   = isset($item['quantity']) ? (int)$item['quantity'] : 0;

    if ($price <= 0 || $qty <= 0) {
        die("Panier invalide.");
    }

    $total += ($price * $qty);
}

try {
    $pdo->beginTransaction();

    // 1) Insert order
    $stmtOrder = $pdo->prepare("
        INSERT INTO orders (customer_name, customer_email, delivery_address, total_price)
        VALUES (?, ?, ?, ?)
    ");
    $stmtOrder->execute([$customer_name, $customer_email, $delivery_address, $total]);
    $order_id = (int)$pdo->lastInsertId();

    // 2) Insert order items
    $stmtItem = $pdo->prepare("
        INSERT INTO order_items (order_id, product_id, product_name, quantity, unit_price)
        VALUES (?, ?, ?, ?, ?)
    ");

    foreach ($cart as $item) {
        $stmtItem->execute([
            $order_id,
            (int)$item['product_id'],
            (string)$item['name'],
            (int)$item['quantity'],
            (float)$item['price']
        ]);
    }

    $pdo->commit();

    // Sauver l’ID pour confirmation
    $_SESSION['last_order_id'] = $order_id;

    // Vider panier
    $_SESSION['cart'] = [];

    header("Location: order_confirmation.php");
    exit;

} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log("Order Error: " . $e->getMessage());
    die("Erreur lors de la commande. Réessayez.");
}