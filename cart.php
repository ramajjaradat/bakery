<?php
require "includes/functions.php";

// The cart is saved in the session: product id => quantity
$cart = $_SESSION["cart"] ?? [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $action = post("action");
    $id = (int) post("id");

    if ($action === "add") {
        $product = query("SELECT stock FROM products WHERE id = ?", [$id])->fetch();
        if ($product && $product["stock"] > 0) {
            $quantity = max(1, (int) (post("quantity") ?: 1));
            $cart[$id] = min(($cart[$id] ?? 0) + $quantity, (int) $product["stock"]);
        }
    } elseif ($action === "remove") {
        unset($cart[$id]);
    } elseif ($action === "update" && isset($_POST["quantities"]) && is_array($_POST["quantities"])) {
        foreach ($_POST["quantities"] as $product_id => $quantity) {
            if (isset($cart[$product_id])) {
                if ((int) $quantity > 0) {
                    $cart[$product_id] = (int) $quantity;
                } else {
                    unset($cart[$product_id]);
                }
            }
        }
    }

    $_SESSION["cart"] = $cart;
    redirect("cart.php");
}

require "includes/cart-items.php";

$title = "Cart";
require "includes/header.php";
?>
    <h1>Your cart</h1>

    <?php if (!$items): ?>
      <p>Your cart is empty. <a href="products.php">Shop products</a></p>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
          <tr>
            <th>Product</th>
            <th>Price</th>
            <th>Quantity</th>
            <th>Subtotal</th>
            <th>Remove</th>
          </tr>
          <?php foreach ($items as $item): ?>
            <tr>
              <td><a href="product.php?id=<?= (int) $item["id"] ?>"><?= e($item["name"]) ?></a></td>
              <td><?= money($item["price"]) ?></td>
              <td>
                <input class="form-control cart-quantity" form="update-cart" type="number" data-price="<?= (float) $item["price"] ?>" name="quantities[<?= (int) $item["id"] ?>]"
                       value="<?= (int) $item["quantity"] ?>" min="0" max="<?= (int) $item["stock"] ?>">
              </td>
              <td class="subtotal"><?= money($item["price"] * $item["quantity"]) ?></td>
              <td>
                <form action="cart.php" method="post" data-confirm="Remove this product from the cart?">
                  <?= token_field() ?>
                  <input type="hidden" name="action" value="remove">
                  <input type="hidden" name="id" value="<?= (int) $item["id"] ?>">
                  <button class="btn button" type="submit">Remove</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </table>
      </div>

      <form id="update-cart" action="cart.php" method="post">
        <?= token_field() ?>
        <input type="hidden" name="action" value="update">
        <p>Total: <strong id="cart-total"><?= money($total) ?></strong></p>
        <button class="btn button" type="submit">Update cart</button>
        <a class="btn button" href="checkout.php">Go to checkout</a>
      </form>
    <?php endif; ?>
<?php require "includes/footer.php"; ?>
