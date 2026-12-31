<?php
require "includes/functions.php";

$search = isset($_GET["search"]) && is_string($_GET["search"]) ? trim($_GET["search"]) : "";
$categories = query("SELECT * FROM categories ORDER BY id")->fetchAll();
$products = query("SELECT * FROM products WHERE name LIKE ? ORDER BY id", ["%$search%"])->fetchAll();

$title = "Products";
require "includes/header.php";
?>
    <h1>Our products</h1>

    <form class="narrow" action="products.php">
      <label for="live-search">Search by name</label>
      <input class="form-control mb-3" type="search" id="live-search" name="search" value="<?= e($search) ?>" placeholder="Example: bread">
      <br>
      <button class="btn button" type="submit">Search</button>
    </form>

    <p>
      <?php foreach ($categories as $category): ?>
        <a href="#category-<?= (int) $category["id"] ?>"><?= e($category["name"]) ?></a>
      <?php endforeach; ?>
    </p>

    <p id="no-results" class="alert alert-warning d-none">No products match your search.</p>

    <?php if (!$products): ?>
      <p>No products found. <a href="products.php">Show all</a></p>
    <?php endif; ?>

    <?php foreach ($categories as $category): ?>
      <?php
      $items = array_filter($products, fn($p) => $p["category_id"] == $category["id"]);
      if (!$items) continue;
      ?>
      <section class="category" id="category-<?= (int) $category["id"] ?>">
        <h2><?= e($category["name"]) ?></h2>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4 mb-4">
          <?php foreach ($items as $product) { include "includes/card.php"; } ?>
        </div>
      </section>
    <?php endforeach; ?>
<?php require "includes/footer.php"; ?>
