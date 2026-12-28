<?php
/* partials/footer.php  -  The end of every page: footer and scripts.
   $scripts comes from the controller, e.g. ["books.js"]. The scripts stand at the
   end of <body>, so every element already exists when they run (Week 06). */
?>

  <footer class="footer">
    &copy; 2026 BookNest Library &middot; CSC 3215 Web Technologies
  </footer>

  <script src="js/common.js"></script>
  <?php foreach ($scripts ?? [] as $script): ?>
    <script src="js/<?= $script ?>"></script>
  <?php endforeach; ?>
</body>
</html>
