<?php
// product_detail.php
require_once "config.php";

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    die("Produit invalide.");
}

$product = get_product($pdo, (int)$id);
if (!$product) {
    die("Produit introuvable.");
}

$image = $product['image'] ?? 'default.jpg';
?>
<?php include "header.php"; ?>

<div class="container">
  <a class="btn secondary" href="index.php" style="margin-bottom:14px;">← Retour</a>

  <div class="card" style="padding:18px;">
    <div style="display:grid; grid-template-columns: 1.1fr 1fr; gap:18px; align-items:start;">

      <!-- IMAGE -->
      <div>
        <img
          src="images/<?php echo htmlspecialchars($image); ?>"
          alt="<?php echo htmlspecialchars($product['name']); ?>"
          class="product-img-large"
        >
      </div>

      <!-- INFOS -->
      <div>
        <h1 style="margin:0 0 10px;"><?php echo htmlspecialchars($product['name']); ?></h1>

        <div class="price" style="margin-bottom:12px;">
          <?php echo money((float)$product['price']); ?>
        </div>

        <p class="muted" style="margin-top:0;">
          <?php echo nl2br(htmlspecialchars($product['description'])); ?>
        </p>

        <hr style="border:none; border-top:1px solid rgba(16,24,40,.10); margin:14px 0;">

        <h3 style="margin:0 0 10px;">Ajouter au panier</h3>

        <form method="POST" action="add_to_cart.php" style="margin:0;">
          <!--  CSRF Integrer -->
          <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
          <input type="hidden" name="product_id" value="<?php echo (int)$product['id']; ?>">

          <label>Quantité</label>
          <div style="display:flex; gap:10px; align-items:center; margin-top:6px;">
            <input type="number" name="quantity" min="1" value="1" required style="max-width:140px;">
            <button class="btn" type="submit">Ajouter</button>
          </div>
        </form>

        <p class="muted" style="margin-top:10px;">
          Livraison rapide • Paiement sécurisé • Produit de qualité
        </p>
      </div>
    </div>
  </div>
</div>