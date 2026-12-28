<?php
/* partials/delete_dialog.php  -  The "Are you sure?" pop-up (Week 04, Exercise 3).
   openDeleteDialog(id, name, question) in js/common.js fills it in and shows it.
   Deleting is a POST form with a hidden id, never a link (Week 11). */
?>
  <div class="overlay" id="deleteDialog">
    <div class="dialog">
      <button type="button" class="dialog-close" onclick="closeDeleteDialog()" title="Close">&times;</button>
      <h2 id="deleteQuestion">Delete this record?</h2>
      <p id="deleteName"></p>
      <form action="index.php?page=<?= htmlspecialchars(currentPage()) ?>" method="post">
        <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
        <input type="hidden" name="delete_id" id="deleteId" value="">
        <input type="submit" class="btn btn-danger" value="Yes, I am sure">
        <button type="button" class="btn btn-secondary" onclick="closeDeleteDialog()">No, go back</button>
      </form>
    </div>
  </div>
