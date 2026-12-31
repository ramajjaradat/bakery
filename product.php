<?php
// Product details page: product.php?id=5
require "includes/functions.php";

$id = (int) ($_GET["id"] ?? 0);
$product = query(
    "SELECT products.*, categories.name AS category
     FROM products LEFT JOIN categories ON categories.id = products.category_id
     WHERE products.id = ?",
    [$id]
)->fetch();

if (!$product) {
    http_response_code(404);
    $title = "Product not found";
    require "includes/header.php";
    echo '<h1>Product not found</h1><p><a href="products.php">Back to products</a></p>';
    require "includes/footer.php";
    exit;
}

// Other products from the same category
$related = query(
    "SELECT * FROM products WHERE category_id = ? AND id <> ? LIMIT 3",
    [$product["category_id"], $id]
)->fetchAll();

$title = $product["name"];
require "includes/header.php";
?>
    <article class="row align-items-center g-4 mb-4">
      <div class="col-md-6"><img class="img-fluid rounded" src="images/<?= e($product["image"]) ?>" alt="<?= e($product["name"]) ?>"></div>
      <div class="col-md-6">
        <h1><?= e($product["name"]) ?></h1>
        <p class="price"><?= money($product["price"]) ?></p>
        <p><?= e($product["description"]) ?></p>
        <p><strong>Category:</strong> <?= e($product["category"]) ?></p>

        <?php if ($product["stock"] > 0): ?>
          <p>In stock (<?= (int) $product["stock"] ?> available)</p>
          <form action="cart.php" method="post">
            <?= token_field() ?>
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="id" value="<?= $id ?>">
            <label for="quantity">Quantity</label>
            <input class="form-control mb-3" type="number" id="quantity" name="quantity" value="1" min="1" max="<?= (int) $product["stock"] ?>" required>
            <br>
            <button class="btn button" type="submit">Add to Cart</button>
          </form>
        <?php else: ?>
          <p>Out of stock</p>
        <?php endif; ?>

        <p><a href="products.php">Back to products</a></p>
      </div>
    </article>

    <?php if ($related): ?>
      <section>
        <h2>You may also like</h2>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4 mb-4">
          <?php foreach ($related as $product) { include "includes/card.php"; } ?>
        </div>
      </section>
    <?php endif; ?>
<?php require "includes/footer.php"; ?>
