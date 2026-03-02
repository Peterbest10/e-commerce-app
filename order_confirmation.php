<?php
require_once "config.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$order_id = $_SESSION['last_order_id'] ?? null;
if (!$order_id) {
    die("Aucune commande récente.");
}

// Charger order
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([(int)$order_id]);
$order = $stmt->fetch();

if (!$order) {
    die("Commande introuvable.");
}

// Charger items
$stmtItems = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ? ORDER BY id ASC");
$stmtItems->execute([(int)$order_id]);
$items = $stmtItems->fetchAll();

// Optionnel: empêcher refresh de répéter la “dernière commande”
unset($_SESSION['last_order_id']);
?>
<?php include "header.php"; ?>

<div class="container">
  <h1>Commande confirmée ✅</h1>

  <div class="card">
    <p><strong>Order ID:</strong> <?php echo (int)$order['id']; ?></p>
    <p><strong>Client:</strong> <?php echo htmlspecialchars($order['customer_name']); ?></p>
    <p><strong>Email:</strong> <?php echo htmlspecialchars($order['customer_email']); ?></p>
    <p><strong>Adresse:</strong><br><?php echo nl2br(htmlspecialchars($order['delivery_address'])); ?></p>
    <p><strong>Date:</strong> <?php echo htmlspecialchars($order['order_date']); ?></p>
  </div>

  <div class="card" style="margin-top:14px;">
    <h3>Articles</h3>
    <table style="width:100%; border-collapse: collapse;">
      <thead>
        <tr>
          <th style="text-align:left; padding:8px; border-bottom:1px solid #ddd;">Produit</th>
          <th style="text-align:left; padding:8px; border-bottom:1px solid #ddd;">Prix</th>
          <th style="text-align:left; padding:8px; border-bottom:1px solid #ddd;">Qté</th>
          <th style="text-align:left; padding:8px; border-bottom:1px solid #ddd;">Sous-total</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($items as $it): ?>
          <?php
            $sub = ((float)$it['unit_price'] * (int)$it['quantity']);
          ?>
          <tr>
            <td style="padding:8px; border-bottom:1px solid #eee;"><?php echo htmlspecialchars($it['product_name']); ?></td>
            <td style="padding:8px; border-bottom:1px solid #eee;">$<?php echo number_format((float)$it['unit_price'], 2); ?></td>
            <td style="padding:8px; border-bottom:1px solid #eee;"><?php echo (int)$it['quantity']; ?></td>
            <td style="padding:8px; border-bottom:1px solid #eee;">$<?php echo number_format($sub, 2); ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <h3 style="margin-top:12px;">Total: $<?php echo number_format((float)$order['total_price'], 2); ?></h3>

    <p style="margin-top:12px;">
      <a class="btn" href="index.php">Retour à la boutique</a>
    </p>
  </div>
</div>