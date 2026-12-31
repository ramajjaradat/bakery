<?php
require "includes/functions.php";

// Featured products
$products = query("SELECT * FROM products WHERE id IN (9, 5, 1, 10)")->fetchAll();
if (!$products) {
    $products = query("SELECT * FROM products ORDER BY id DESC LIMIT 4")->fetchAll();
}

$title = "Home";
require "includes/header.php";
?>
    <section class="row align-items-center g-4 mb-4">
      <div class="col-md-6">
        <h1>Fresh from our oven every morning</h1>
        <p>We are a small local bakery. We make bread, cakes and pastries by hand, and you can order them here.</p>
        <a class="btn button" href="products.php">Shop all products</a>
      </div>
      <div class="col-md-6"><img class="img-fluid rounded" src="images/hero.jpg" alt="Different kinds of fresh bread"></div>
    </section>

    <section>
      <h2>Featured products</h2>
      <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4 mb-4">
        <?php foreach ($products as $product) { include "includes/card.php"; } ?>
      </div>
    </section>
<?php require "includes/footer.php"; ?>
