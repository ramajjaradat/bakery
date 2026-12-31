<?php
// Builds $items and $total from the cart in the session.
// Prices always come from the database, not from the browser.
$items = [];
$total = 0;

foreach ($_SESSION["cart"] ?? [] as $product_id => $quantity) {
    $product = query("SELECT * FROM products WHERE id = ?", [$product_id])->fetch();
    if (!$product || $product["stock"] <= 0) {
        unset($_SESSION["cart"][$product_id]);
        continue;
    }
    $product["quantity"] = min($quantity, (int) $product["stock"]);
    $_SESSION["cart"][$product_id] = $product["quantity"];
    $total += $product["price"] * $product["quantity"];
    $items[] = $product;
}
