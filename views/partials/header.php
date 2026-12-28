<?php
/* partials/header.php  -  The top of every page: <head>, header bar and menu.
   It needs $title from the controller. */
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="BookNest Library: search books, borrow, renew and visit the reading room">
  <title><?= htmlspecialchars($title) ?> | BookNest Library</title>
  <link rel="icon" href="images/favicon.svg" type="image/svg+xml">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <header class="header">
    <a href="index.php" class="logo">Book<span>Nest</span></a>

    <div class="user-info">
      <?php if (isLoggedIn()): ?>
        <span class="badge <?= strtolower($_SESSION["role"]) ?>"><?= $_SESSION["role"] ?></span>
        <a href="index.php?page=profile" class="profile-link"><?= htmlspecialchars($_SESSION["full_name"]) ?></a>
        <!-- Logging out changes the session, so it is a POST form and not a link -->
        <form action="index.php?page=logout" method="post">
          <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
          <input type="submit" class="btn btn-small btn-light" value="Logout">
        </form>
      <?php else: ?>
        <a href="index.php?page=login" class="btn btn-small btn-light">Login</a>
        <a href="index.php?page=register" class="btn btn-small">Register</a>
      <?php endif; ?>
    </div>
  </header>

  <?php if (isLoggedIn() && currentPage() !== "home"): ?>
    <!-- The menu of the role that is logged in -->
    <nav class="topnav">
      <?php foreach (getMenu($_SESSION["role"]) as $name => $text): ?>
        <a href="index.php?page=<?= $name ?>"<?php if ($name === currentPage()) echo ' class="active"'; ?>><?= htmlspecialchars($text) ?></a>
      <?php endforeach; ?>
    </nav>
  <?php else: ?>
    <!-- The menu of the public pages -->
    <nav class="topnav">
      <?php if (isLoggedIn()): ?>
        <a href="index.php?page=<?= dashboardPage($_SESSION["role"]) ?>">My Dashboard</a>
      <?php endif; ?>
      <a href="index.php"<?php if (currentPage() === "home") echo ' class="active"'; ?>>Home</a>
      <a href="index.php#search">Search Books</a>
      <a href="index.php#who">Who It's For</a>
      <a href="index.php#how">How It Works</a>
      <a href="index.php#hours">Opening Hours</a>
      <a href="index.php#contact">Contact Us</a>
    </nav>
  <?php endif; ?>

