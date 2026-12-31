<?php // One product card. Needs $product ?>
<div class="col product-item" data-name="<?= e($product["name"]) ?>">
<article class="card h-100 text-center pb-3">
  <a href="product.php?id=<?= (int) $product["id"] ?>">
    <img class="card-img-top" src="images/<?= e($product["image"]) ?>" alt="<?= e($product["name"]) ?>">
  </a>
  <h3 class="h5 mt-3"><a href="product.php?id=<?= (int) $product["id"] ?>"><?= e($product["name"]) ?></a></h3>
  <p class="price"><?= money($product["price"]) ?></p>
  <?php if ($product["stock"] > 0): ?>
    <form action="cart.php" method="post">
      <?= token_field() ?>
      <input type="hidden" name="action" value="add">
      <input type="hidden" name="id" value="<?= (int) $product["id"] ?>">
      <button class="btn button" type="submit">Add to Cart</button>
    </form>
  <?php else: ?>
    <p>Out of stock</p>
  <?php endif; ?>
</article>
</div>
