<?php
// header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$cartCount = 0;
if (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cartCount += (int)$item['quantity'];
    }
}
?>
<header>
 <a href="index.php">🛍️ Home</a>
<a href="cart.php">🛒 Cart (<?php echo (int)$cartCount; ?>)</a>
</header>
<link rel="stylesheet" href="styles.css">