<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin <?= e($title) ?> | Sanabel Bakery</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>

  <!-- Header -->
  <header id="site-header" class="navbar navbar-expand-lg">
    <div class="container-fluid">
      <a class="navbar-brand" href="products.php">
        <img src="../images/logo.svg" alt="Logo" width="50"> <span class="logo">Sanabel Admin</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Menu">
        <span class="navbar-toggler-icon"></span>
      </button>
      <nav class="collapse navbar-collapse" id="menu">
        <div class="navbar-nav">
      <a class="nav-link" href="products.php">Products</a>
      <a class="nav-link" href="orders.php">Orders</a>
      <a class="nav-link" href="messages.php">Messages</a>
      <a class="nav-link" href="../index.php">Store</a>
      <a class="nav-link" href="../logout.php">Logout</a>
    </div>
      </nav>
    </div>
  </header>

  <!-- Page content -->
  <main>
