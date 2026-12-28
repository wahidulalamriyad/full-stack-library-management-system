<?php
/* student/reminders.php  -  Due-Date Reminders.
   From showReminders(): $loans (with level and text), $history, $overdueCount, $rules */
require __DIR__ . "/../partials/header.php";
?>
  <main class="container">
    <h1 class="page-title">Due-Date Reminders</h1>
    <p class="page-subtitle">
      You have <?= count($loans) ?> of <?= $rules["max_books"] ?> books borrowed.
      <?php if ($overdueCount > 0): ?>
        <strong class="late-text"><?= $overdueCount ?> overdue!</strong>
      <?php else: ?>
        Nothing is overdue.
      <?php endif; ?>
    </p>

    <?php require __DIR__ . "/../partials/message.php"; ?>

    <div class="row">
      <div class="col">
        <div class="card">
          <h3>Books I have now</h3>
          <!-- The level is a CSS class: late = red, soon = orange, fine = green -->
          <?php foreach ($loans as $loan): ?>
            <div class="reminder <?= $loan["level"] ?>">
              <h4><?= htmlspecialchars($loan["title"]) ?></h4>
              <p class="hint">Borrowed <?= showDate($loan["issue_date"]) ?> &middot; Due <?= showDate($loan["due_date"]) ?></p>
              <p><strong><?= $loan["text"] ?></strong></p>
              <?php if ($loan["reminded_at"] !== null): ?>
                <p class="librarian-note">A librarian reminded you on <?= showDateTime($loan["reminded_at"]) ?>.</p>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
          <?php if (count($loans) === 0): ?>
            <p class="empty-row">You have no borrowed books right now.</p>
          <?php else: ?>
            <a href="index.php?page=renew" class="btn">Renew a book</a>
          <?php endif; ?>
        </div>
      </div>

      <div class="col">
        <div class="card">
          <h3>My borrowing history</h3>
          <div class="table-wrapper">
            <table class="data-table">
              <thead>
                <tr><th>Book</th><th>Borrowed</th><th>Returned</th><th>Fine</th></tr>
              </thead>
              <tbody>
                <?php foreach ($history as $loan): ?>
                  <tr>
                    <td><?= htmlspecialchars($loan["title"]) ?></td>
                    <td class="date"><?= showDate($loan["issue_date"]) ?></td>
                    <td class="date"><?= showDate($loan["return_date"]) ?></td>
                    <td><?= $loan["fine"] ?> Tk</td>
                  </tr>
                <?php endforeach; ?>
                <?php if (count($history) === 0): ?>
                  <tr><td colspan="4" class="empty-row">No returned books yet.</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </main>
<?php require __DIR__ . "/../partials/footer.php"; ?>
