<?php
require "../includes/functions.php";
require_admin();

$messages = query("SELECT * FROM messages ORDER BY message_date DESC, id DESC")->fetchAll();

$title = "Messages";
require "../includes/admin-header.php";
?>
    <h1>Messages</h1>

    <div class="table-responsive">
      <table class="table table-bordered table-striped align-middle">
        <tr>
          <th>Name</th>
          <th>Email</th>
          <th>Message</th>
          <th>Date</th>
        </tr>
        <?php foreach ($messages as $message): ?>
          <tr>
            <td><?= e($message["name"]) ?></td>
            <td><?= e($message["email"]) ?></td>
            <td><?= e($message["message"]) ?></td>
            <td><?= date("d/m/Y", strtotime($message["message_date"])) ?></td>
          </tr>
        <?php endforeach; ?>
      </table>
    </div>
<?php require "../includes/admin-footer.php"; ?>
