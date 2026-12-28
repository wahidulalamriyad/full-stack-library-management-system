<?php
/* partials/message.php  -  The one-time message that setMessage() stored.
   It is removed from the session here, so a reload does not show it again. */
?>
<?php if (isset($_SESSION["msg"])): ?>
  <div class="message <?= htmlspecialchars($_SESSION["msg_type"]) ?>"><?= htmlspecialchars($_SESSION["msg"]) ?></div>
  <?php unset($_SESSION["msg"], $_SESSION["msg_type"]); ?>
<?php endif; ?>
