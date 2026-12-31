<?php
require "includes/functions.php";

$error = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = post("email");
    $user = query("SELECT * FROM users WHERE email = ?", [$email])->fetch();

    if ($user && password_verify(post("password"), $user["password"])) {
        session_regenerate_id(true);
        unset($user["password"]);
        $_SESSION["user"] = $user;
        redirect($user["role"] === "admin" ? "admin/products.php" : "index.php");
    }
    $error = "Wrong email or password.";
}

$title = "Login";
require "includes/header.php";
?>
    <h1>Login</h1>
    <?php if (isset($_GET["registered"])): ?><p class="alert alert-success">Account created. You can login now.</p><?php endif; ?>
    <?php if ($error): ?><p class="alert alert-danger"><?= e($error) ?></p><?php endif; ?>
    <form class="narrow" action="login.php" method="post">
      <?= token_field() ?>
      <label for="email">Email</label>
      <input class="form-control mb-3" type="email" id="email" name="email" value="<?= e($email) ?>" required>

      <label for="password">Password</label>
      <input class="form-control mb-3" type="password" id="password" name="password" required>

      <br>
      <button class="btn button" type="submit">Login</button>
      <p>New here? <a href="register.php">Create an account</a></p>
    </form>
<?php require "includes/footer.php"; ?>
