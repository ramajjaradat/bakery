<?php
require "../includes/functions.php";
require_admin();

$statuses = ["Pending", "Confirmed", "Delivered", "Cancelled"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = (int) post("id");
    $status = post("status");

    if (in_array($status, $statuses, true)) {
        $pdo->beginTransaction();
        // A cancelled order stays cancelled
        $update = query("UPDATE orders SET status = ? WHERE id = ? AND status <> 'Cancelled'", [$status, $id]);
        // When an order is cancelled, return its items to the stock
        if ($status === "Cancelled" && $update->rowCount() > 0) {
            foreach (query("SELECT * FROM order_items WHERE order_id = ?", [$id])->fetchAll() as $item) {
                query("UPDATE products SET stock = stock + ? WHERE id = ?", [$item["quantity"], $item["product_id"]]);
            }
        }
        $pdo->commit();
    }
    redirect("orders.php");
}

$orders = query("SELECT * FROM orders ORDER BY id DESC")->fetchAll();

$title = "Orders";
require "../includes/admin-header.php";
?>
    <h1>Orders</h1>

    <div class="table-responsive">
      <table class="table table-bordered table-striped align-middle">
        <tr>
          <th>Order</th>
          <th>Customer</th>
          <th>Phone</th>
          <th>Address</th>
          <th>Products</th>
          <th>Date</th>
          <th>Total</th>
          <th>Status</th>
        </tr>
        <?php foreach ($orders as $order): ?>
          <?php
          $items = query(
              "SELECT order_items.quantity, products.name FROM order_items
               JOIN products ON products.id = order_items.product_id
               WHERE order_items.order_id = ?",
              [$order["id"]]
          )->fetchAll();
          ?>
          <tr>
            <td><?= (int) $order["id"] ?></td>
            <td><?= e($order["name"]) ?></td>
            <td><?= e($order["phone"]) ?></td>
            <td>
              <?= e($order["address"]) ?>
              <?php if ($order["notes"] !== "" && $order["notes"] !== null): ?><br><em><?= e($order["notes"]) ?></em><?php endif; ?>
            </td>
            <td>
              <?php foreach ($items as $item): ?>
                <?= (int) $item["quantity"] ?> x <?= e($item["name"]) ?><br>
              <?php endforeach; ?>
            </td>
            <td><?= date("d/m/Y", strtotime($order["order_date"])) ?></td>
            <td><?= money($order["total"]) ?></td>
            <td>
              <?php if ($order["status"] === "Cancelled"): ?>
                Cancelled
              <?php else: ?>
                <form action="orders.php" method="post">
                  <?= token_field() ?>
                  <input type="hidden" name="id" value="<?= (int) $order["id"] ?>">
                  <select class="form-select mb-3" name="status">
                    <?php foreach ($statuses as $status): ?>
                      <option <?= $status === $order["status"] ? "selected" : "" ?>><?= $status ?></option>
                    <?php endforeach; ?>
                  </select>
                  <button class="btn button" type="submit">Save</button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </table>
    </div>
<?php require "../includes/admin-footer.php"; ?>
