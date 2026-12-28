<?php
/* errors/500.php  -  Something failed on the server. From handleError(): $details
   This page uses no partials, because the part that failed may be one of them. */
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Something went wrong | BookNest Library</title>
  <link rel="icon" href="images/favicon.svg" type="image/svg+xml">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <main class="container">
    <div class="auth-box">
      <div class="card error-card">
        <p class="error-code">500</p>
        <h1 class="page-title">Something went wrong</h1>
        <p class="page-subtitle">The library system cannot answer right now. Please try again in a few minutes.</p>
        <p class="hint">Are you setting up the project? Check that MySQL is running in the XAMPP Control Panel and that
          database/booknest.sql was imported. The exact reason is in logs/error.log.</p>
        <?php if ($details !== ""): ?>
          <p class="message error"><?= htmlspecialchars($details) ?></p>
        <?php endif; ?>
        <a href="index.php" class="btn">Try again</a>
      </div>
    </div>
  </main>
</body>
</html>
