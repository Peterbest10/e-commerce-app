<?php
// add_to_cart.php
require_once "config.php";

// Sécurité CSRF (il ne fait rien si c'est pas POST, mais ici c'est POST)
verify_csrf();

$product_id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
$quantity   = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);

if (!$product_id || !$quantity || $quantity <= 0) {
    die("Données invalides.");
}

$product = get_product($pdo, (int)$product_id);
if (!$product) {
    die("Produit introuvable.");
}

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Si produit déjà dans panier → additionner quantité
if (isset($_SESSION['cart'][(int)$product_id])) {
    $_SESSION['cart'][(int)$product_id]['quantity'] += (int)$quantity;
} else {
    $_SESSION['cart'][(int)$product_id] = [
        'product_id' => (int)$product['id'],
        'name'       => (string)$product['name'],
        'price'      => (float)$product['price'],
        'quantity'   => (int)$quantity
    ];
}

// Redirection vers panier
header("Location: cart.php");
exit;