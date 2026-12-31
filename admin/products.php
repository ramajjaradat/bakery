<?php
require "../includes/functions.php";
require_admin();

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = (int) post("id");

    if (post("action") === "delete") {
        // A product that is inside an order cannot be deleted
        if (query("SELECT id FROM order_items WHERE product_id = ?", [$id])->fetch()) {
            $error = "This product is used in orders. Set its stock to 0 instead.";
        } else {
            query("DELETE FROM products WHERE id = ?", [$id]);
            redirect("products.php");
        }
    } else {
        $name = post("name");
        $description = post("description");
        $price = post("price");
        $stock = post("stock");
        $category_id = (int) post("category_id");
        $image = "";

        if ($name === "" || $description === "" || !is_numeric($price) || $price <= 0 || !ctype_digit($stock)) {
            $error = "Please enter a name, a description, a price above 0 and a stock of 0 or more.";
        } elseif (!query("SELECT id FROM categories WHERE id = ?", [$category_id])->fetch()) {
            $error = "Please choose a category.";
        } elseif (!empty($_FILES["image"]["name"])) {
            // Accept only real images, and give the file a new name
            $types = [IMAGETYPE_JPEG => "jpg", IMAGETYPE_PNG => "png"];
            $info = $_FILES["image"]["error"] === UPLOAD_ERR_OK ? getimagesize($_FILES["image"]["tmp_name"]) : false;
            if (!$info || !isset($types[$info[2]])) {
                $error = "The image must be a JPG or PNG file (smaller than 2 MB).";
            } else {
                $image = "product-" . bin2hex(random_bytes(6)) . "." . $types[$info[2]];
                if (!move_uploaded_file($_FILES["image"]["tmp_name"], "../images/" . $image)) {
                    $error = "The image could not be saved.";
                }
            }
        } elseif ($id === 0) {
            $error = "Please choose an image for the new product.";
        }

        if ($error === "") {
            $values = [$name, $description, $price, (int) $stock, $category_id];
            if ($id === 0) {
                query(
                    "INSERT INTO products (name, description, price, stock, category_id, image) VALUES (?, ?, ?, ?, ?, ?)",
                    array_merge($values, [$image])
                );
            } else {
                query(
                    "UPDATE products SET name = ?, description = ?, price = ?, stock = ?, category_id = ? WHERE id = ?",
                    array_merge($values, [$id])
                );
                if ($image !== "") {
                    query("UPDATE products SET image = ? WHERE id = ?", [$image, $id]);
                }
            }
            redirect("products.php");
        }
    }
}

// Fill the form when the admin clicks Edit
$edit = ["id" => 0, "name" => "", "description" => "", "price" => "", "stock" => "", "category_id" => 0];
if (isset($_GET["edit"])) {
    $found = query("SELECT * FROM products WHERE id = ?", [(int) $_GET["edit"]])->fetch();
    if ($found) {
        $edit = $found;
    }
}
// Keep what the admin typed if there is an error
if ($error !== "" && post("action") === "save") {
    foreach (array_keys($edit) as $key) {
        $edit[$key] = post($key);
    }
}

$categories = query("SELECT * FROM categories ORDER BY id")->fetchAll();
$products = query(
    "SELECT products.*, categories.name AS category
     FROM products LEFT JOIN categories ON categories.id = products.category_id
     ORDER BY products.id"
)->fetchAll();

$title = "Products";
require "../includes/admin-header.php";
?>
    <h1>Products</h1>
    <?php if ($error): ?><p class="alert alert-danger"><?= e($error) ?></p><?php endif; ?>
    <p><a href="#product-form">Add or edit a product</a></p>

    <div class="table-responsive">
      <table class="table table-bordered table-striped align-middle">
        <tr>
          <th>Image</th>
          <th>Name</th>
          <th>Category</th>
          <th>Price</th>
          <th>Stock</th>
          <th>Actions</th>
        </tr>
        <?php foreach ($products as $product): ?>
          <tr>
            <td><img src="../images/<?= e($product["image"]) ?>" alt="" width="64"></td>
            <td><?= e($product["name"]) ?></td>
            <td><?= e($product["category"]) ?></td>
            <td><?= money($product["price"]) ?></td>
            <td><?= (int) $product["stock"] ?></td>
            <td>
              <a href="products.php?edit=<?= (int) $product["id"] ?>#product-form">Edit</a>
              <form action="products.php" method="post" data-confirm="Delete this product?">
                <?= token_field() ?>
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= (int) $product["id"] ?>">
                <button class="btn button" type="submit">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </table>
    </div>

    <h2><?= $edit["id"] ? "Edit product" : "Add a product" ?></h2>
    <form class="narrow" id="product-form" action="products.php" method="post" enctype="multipart/form-data">
      <?= token_field() ?>
      <input type="hidden" name="action" value="save">
      <input type="hidden" name="id" value="<?= (int) $edit["id"] ?>">

      <label for="name">Name</label>
      <input class="form-control mb-3" type="text" id="name" name="name" value="<?= e($edit["name"]) ?>" maxlength="100" required>

      <label for="description">Description</label>
      <textarea class="form-control" id="description" name="description" rows="3" maxlength="255" required><?= e($edit["description"]) ?></textarea>

      <label for="category">Category</label>
      <select class="form-select mb-3" id="category" name="category_id">
        <?php foreach ($categories as $category): ?>
          <option value="<?= (int) $category["id"] ?>" <?= $category["id"] == $edit["category_id"] ? "selected" : "" ?>><?= e($category["name"]) ?></option>
        <?php endforeach; ?>
      </select>

      <label for="price">Price (JOD)</label>
      <input class="form-control mb-3" type="number" id="price" name="price" value="<?= e($edit["price"]) ?>" step="0.01" min="0.01" required>

      <label for="stock">Stock</label>
      <input class="form-control mb-3" type="number" id="stock" name="stock" value="<?= e($edit["stock"]) ?>" min="0" required>

      <label for="image">Image (JPG or PNG)</label>
      <input class="form-control mb-3" type="file" id="image" name="image" accept="image/jpeg,image/png">

      <br>
      <button class="btn button" type="submit">Save</button>
      <?php if ($edit["id"]): ?><a href="products.php">Cancel</a><?php endif; ?>
    </form>
<?php require "../includes/admin-footer.php"; ?>
