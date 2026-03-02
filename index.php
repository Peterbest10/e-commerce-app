<?php
// index.php
require_once "config.php";
$products = get_all_products($pdo);
?>
<?php include "header.php"; ?>

<div class="container">
  <h1>🛍️ Nos Produits</h1>

  <div class="grid">
    <?php foreach ($products as $p): ?>
      <div class="card">

        <!-- IMAGE PRODUIT -->
        <img 
          src="images/<?php echo htmlspecialchars($p['image'] ?? 'default.jpg'); ?>"
          alt="<?php echo htmlspecialchars($p['name']); ?>"
          class="product-img"
        >

        <!-- NOM -->
        <h3><?php echo htmlspecialchars($p['name']); ?></h3>

        <!-- PRIX -->
        <div class="price">
          <?php echo money((float)$p['price']); ?>
        </div>

        <!-- DESCRIPTION COURTE -->
        <p class="muted">
          <?php
            $desc = (string)$p['description'];
            $short = mb_strimwidth($desc, 0, 100, "...");
            echo htmlspecialchars($short);
          ?>
        </p>

        <!-- BOUTONS -->
        <div style="margin-top:12px; display:flex; gap:10px; flex-wrap:wrap;">
          
          <a class="btn secondary" 
             href="product_detail.php?id=<?php echo (int)$p['id']; ?>">
             Voir détails
          </a>

          <form method="POST" action="add_to_cart.php" style="margin:0;">
            <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
            <input type="hidden" name="product_id" value="<?php echo (int)$p['id']; ?>">
            <input type="hidden" name="quantity" value="1">
            <button class="btn" type="submit">Ajouter</button>
          </form>

        </div>

      </div>
    <?php endforeach; ?>
  </div>
</div>