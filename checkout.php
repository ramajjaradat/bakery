<?php
require "includes/functions.php";
require_login();
require "includes/cart-items.php";

if (!$items) {
    redirect("cart.php");
}

$user = current_user();
$error = "";
$name = $user["name"];
$phone = $user["phone"];
$address = "";
$notes = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = post("name");
    $phone = post("phone");
    $address = post("address");
    $notes = post("notes");

    if ($name === "" || $address === "") {
        $error = "Please enter your name and address.";
    } elseif (!preg_match('/^07[0-9]{8}$/', $phone)) {
        $error = "Phone must be 10 digits and start with 07.";
    } else {
        // A transaction: save everything or nothing
        $pdo->beginTransaction();
        try {
            query(
                "INSERT INTO orders (user_id, name, phone, address, notes, total, status, order_date)
                 VALUES (?, ?, ?, ?, ?, ?, 'Pending', ?)",
                [$user["id"], $name, $phone, $address, $notes, $total, date("Y-m-d")]
            );
            $order_id = $pdo->lastInsertId();

            foreach ($items as $item) {
                // Reduce the stock only if there is still enough
                $update = query(
                    "UPDATE products SET stock = stock - ? WHERE id = ? AND stock >= ?",
                    [$item["quantity"], $item["id"], $item["quantity"]]
                );
                if ($update->rowCount() === 0) {
                    throw new Exception("Not enough stock");
                }
                query(
                    "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)",
                    [$order_id, $item["id"], $item["quantity"], $item["price"]]
                );
            }

            $pdo->commit();
            unset($_SESSION["cart"]);
            redirect("my-orders.php?placed=1");
        } catch (Exception $exception) {
            $pdo->rollBack();
            $error = "Sorry, the order could not be saved. Check your cart and try again.";
        }
    }
}

$title = "Checkout";
require "includes/header.php";
?>
    <h1>Checkout</h1>
    <p>Order total: <strong><?= money($total) ?></strong></p>
    <?php if ($error): ?><p class="alert alert-danger"><?= e($error) ?></p><?php endif; ?>
    <form class="narrow" action="checkout.php" method="post">
      <?= token_field() ?>
      <label for="name">Full name</label>
      <input class="form-control mb-3" type="text" id="name" name="name" value="<?= e($name) ?>" maxlength="100" required>

      <label for="phone">Phone</label>
      <input class="form-control mb-3" type="tel" id="phone" name="phone" value="<?= e($phone) ?>" placeholder="07XXXXXXXX" pattern="07[0-9]{8}" required>

      <label for="address">Address</label>
      <input class="form-control mb-3" type="text" id="address" name="address" value="<?= e($address) ?>" maxlength="255" required>

      <label for="notes">Notes (optional)</label>
      <textarea class="form-control" id="notes" name="notes" rows="4" maxlength="255"><?= e($notes) ?></textarea>

      <br>
      <button class="btn button" type="submit">Place order</button>
    </form>
<?php require "includes/footer.php"; ?>
