<?php
// checkout.php
require_once "config.php";

$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
    header("Location: cart.php");
    exit;
}

// Total
$total = 0.0;
foreach ($cart as $item) {
    $total += ((float)$item['price'] * (int)$item['quantity']);
}
?>
<?php include "header.php"; ?>

<div class="container">
  <h1>Checkout</h1>

  <div class="card">
    <h3>Résumé</h3>
    <p><strong>Total:</strong> $<?php echo money($total); ?></p>
  </div>

  <div class="card" style="margin-top:14px;">
    <h3>Informations client</h3>

    <form method="POST" action="process_order.php">
      <!-- CSRF -->
      <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">

      <div class="row">
        <div>
          <label>Nom complet</label>
          <input type="text" name="customer_name" required>
        </div>
        <div>
          <label>Email</label>
          <input type="email" name="customer_email" required>
        </div>
      </div>

      <br>
      <label>Adresse de livraison</label>
      <textarea name="delivery_address" rows="4" required></textarea>

      <br><br>
      <button class="btn" type="submit">Confirmer la commande</button>
      <a class="btn" href="cart.php" style="margin-left:8px;">Retour panier</a>
    </form>
  </div>
</div>