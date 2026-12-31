<?php
require "includes/functions.php";

$error = "";
$name = $email = $phone = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = post("name");
    $email = post("email");
    $phone = post("phone");
    $password = post("password");

    if ($name === "") {
        $error = "Please enter your name.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email.";
    } elseif (!preg_match('/^07[0-9]{8}$/', $phone)) {
        $error = "Phone must be 10 digits and start with 07.";
    } elseif (strlen($password) < 8) {
        $error = "Password must be at least 8 characters.";
    } elseif ($password !== post("confirm_password")) {
        $error = "The passwords do not match.";
    } elseif (query("SELECT id FROM users WHERE email = ?", [$email])->fetch()) {
        $error = "This email is already registered.";
    } else {
        query(
            "INSERT INTO users (name, email, phone, password, role) VALUES (?, ?, ?, ?, 'customer')",
            [$name, $email, $phone, password_hash($password, PASSWORD_DEFAULT)]
        );
        redirect("login.php?registered=1");
    }
}

$title = "Register";
require "includes/header.php";
?>
    <h1>Create an account</h1>
    <?php if ($error): ?><p class="alert alert-danger"><?= e($error) ?></p><?php endif; ?>
    <form class="narrow" action="register.php" method="post">
      <?= token_field() ?>
      <label for="name">Full name</label>
      <input class="form-control mb-3" type="text" id="name" name="name" value="<?= e($name) ?>" maxlength="100" required>

      <label for="email">Email</label>
      <input class="form-control mb-3" type="email" id="email" name="email" value="<?= e($email) ?>" maxlength="100" required>

      <label for="phone">Phone</label>
      <input class="form-control mb-3" type="tel" id="phone" name="phone" value="<?= e($phone) ?>" placeholder="07XXXXXXXX" pattern="07[0-9]{8}" required>

      <label for="password">Password</label>
      <input class="form-control mb-3" type="password" id="password" name="password" minlength="8" required>

      <label for="confirm-password">Confirm password</label>
      <input class="form-control mb-3" type="password" id="confirm-password" name="confirm_password" minlength="8" required>

      <br>
      <button class="btn button" type="submit">Register</button>
      <p>Already have an account? <a href="login.php">Login</a></p>
    </form>
<?php require "includes/footer.php"; ?>
