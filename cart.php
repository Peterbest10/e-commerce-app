<?php
// cart.php
require_once "config.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Actions: update / remove / clear
$action = filter_input(INPUT_POST, 'action', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

// Vérification CSRF pour toute requête POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action) {

    // Mettre à jour les quantités
    if ($action === 'update') {
        $quantities = $_POST['quantities'] ?? [];
        if (is_array($quantities)) {
            foreach ($quantities as $pid => $qty) {
                $pid = (int)$pid;
                $qty = (int)$qty;

                if (isset($_SESSION['cart'][$pid])) {
                    if ($qty <= 0) {
                        unset($_SESSION['cart'][$pid]);
                    } else {
                        $_SESSION['cart'][$pid]['quantity'] = $qty;
                    }
                }
            }
        }
        header("Location: cart.php");
        exit;
    }

    // Supprimer un produit
    if ($action === 'remove') {
        $product_id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
        if ($product_id && isset($_SESSION['cart'][$product_id])) {
            unset($_SESSION['cart'][$product_id]);
        }
        header("Location: cart.php");
        exit;
    }

    // Vider panier
    if ($action === 'clear') {
        $_SESSION['cart'] = [];
        header("Location: cart.php");
        exit;
    }
}

// Calcul total
$total = 0.0;
foreach ($_SESSION['cart'] as $item) {
    $total += ((float)$item['price'] * (int)$item['quantity']);
}
?>
<?php include "header.php"; ?>

<div class="container">
  <h1>Panier</h1>

  <?php if (empty($_SESSION['cart'])): ?>
    <p class="alert">Votre panier est vide.</p>
    <p><a class="btn" href="index.php">Retour aux produits</a></p>

  <?php else: ?>

    <!-- IL Y'a  UN SEUL FORMULAIRE (pas de forms imbriqués) -->
    <form method="POST" action="cart.php">
      <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">

      <div class="card">
        <table style="width:100%; border-collapse: collapse;">
          <thead>
            <tr>
              <th style="text-align:left; padding:8px; border-bottom:1px solid #ddd;">Produit</th>
              <th style="text-align:left; padding:8px; border-bottom:1px solid #ddd;">Prix</th>
              <th style="text-align:left; padding:8px; border-bottom:1px solid #ddd;">Quantité</th>
              <th style="text-align:left; padding:8px; border-bottom:1px solid #ddd;">Sous-total</th>
              <th style="text-align:left; padding:8px; border-bottom:1px solid #ddd;">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($_SESSION['cart'] as $pid => $item): ?>
              <?php
                $pid = (int)$pid;
                $name = (string)$item['name'];
                $price = (float)$item['price'];
                $qty = (int)$item['quantity'];
                $sub = $price * $qty;
              ?>
              <tr>
                <td style="padding:8px; border-bottom:1px solid #eee;">
                  <?php echo htmlspecialchars($name); ?>
                </td>
                <td style="padding:8px; border-bottom:1px solid #eee;">
                  $<?php echo number_format($price, 2); ?>
                </td>
                <td style="padding:8px; border-bottom:1px solid #eee; max-width:140px;">
                  <input
                    type="number"
                    name="quantities[<?php echo $pid; ?>]"
                    min="0"
                    value="<?php echo $qty; ?>"
                    required
                  >
                  <small>(0 = supprimer)</small>
                </td>
                <td style="padding:8px; border-bottom:1px solid #eee;">
                  $<?php echo number_format($sub, 2); ?>
                </td>
                <td style="padding:8px; border-bottom:1px solid #eee;">
               
                  <button
                    class="btn"
                    type="submit"
                    name="action"
                    value="remove"
                    formaction="cart.php"
                    formmethod="POST"
                    onclick="return confirm('Supprimer cet article du panier ?');"
                  >
                    Supprimer
                  </button>
                  <input type="hidden" name="product_id" value="<?php echo $pid; ?>">
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <p style="margin-top:12px;">

        <button class="btn" type="submit" name="action" value="update">Mettre à jour</button>

               <button class="btn" type="submit" name="action" value="clear"
                style="margin-left:8px;"
                onclick="return confirm('Vider tout le panier ?');">
          Vider le panier
        </button>

        <a class="btn" href="index.php" style="margin-left:8px;">Continuer achats</a>
      </p>
    </form>

    <div class="card" style="margin-top:14px;">
      <h3>Total: $<?php echo number_format($total, 2); ?></h3>
      <a class="btn" href="checkout.php">Passer à la commande</a>
    </div>

  <?php endif; ?>
</div>