<?php
require "includes/functions.php";

$error = "";
$name = $email = $message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = post("name");
    $email = post("email");
    $message = post("message");

    if ($name === "" || $message === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please fill in your name, a valid email and a message.";
    } else {
        query(
            "INSERT INTO messages (name, email, message, message_date) VALUES (?, ?, ?, ?)",
            [$name, $email, $message, date("Y-m-d")]
        );
        redirect("contact.php?sent=1");
    }
}

$title = "Contact Us";
require "includes/header.php";
?>
    <h1>Contact us</h1>
    <?php if (isset($_GET["sent"])): ?><p class="alert alert-success">Your message was sent.</p><?php endif; ?>
    <?php if ($error): ?><p class="alert alert-danger"><?= e($error) ?></p><?php endif; ?>
    <form class="narrow" action="contact.php" method="post">
      <?= token_field() ?>
      <label for="name">Full name</label>
      <input class="form-control mb-3" type="text" id="name" name="name" value="<?= e($name) ?>" maxlength="100" required>

      <label for="email">Email</label>
      <input class="form-control mb-3" type="email" id="email" name="email" value="<?= e($email) ?>" maxlength="100" required>

      <label for="message">Message</label>
      <textarea class="form-control" id="message" name="message" rows="4" maxlength="500" required><?= e($message) ?></textarea>

      <br>
      <button class="btn button" type="submit">Send message</button>
    </form>

    <h2>Visit the bakery</h2>
    <p>Main Street, Amman, Jordan</p>
    <p>Phone: 0700000000</p>
<?php require "includes/footer.php"; ?>
