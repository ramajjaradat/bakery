<?php
require "includes/functions.php";
require_login();

$orders = query("SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC", [current_user()["id"]])->fetchAll();

$title = "My Orders";
require "includes/header.php";
?>
    <h1>My orders</h1>
    <?php if (isset($_GET["placed"])): ?><p class="alert alert-success">Your order was placed. Thank you!</p><?php endif; ?>

    <?php if (!$orders): ?>
      <p>You have no orders yet.</p>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
          <tr>
            <th>Order number</th>
            <th>Date</th>
            <th>Total</th>
            <th>Status</th>
          </tr>
          <?php foreach ($orders as $order): ?>
            <tr>
              <td><?= (int) $order["id"] ?></td>
              <td><?= date("d/m/Y", strtotime($order["order_date"])) ?></td>
              <td><?= money($order["total"]) ?></td>
              <td><?= e($order["status"]) ?></td>
            </tr>
          <?php endforeach; ?>
        </table>
      </div>
    <?php endif; ?>
<?php require "includes/footer.php"; ?>
