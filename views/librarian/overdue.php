<?php
/* librarian/overdue.php  -  Overdue Report.
   From showOverdue(): $loans, $rules, $pendingFines, $mostDaysLate */
require __DIR__ . "/../partials/header.php";
?>
  <main class="container">
    <h1 class="page-title">Overdue Report</h1>
    <p class="page-subtitle">Loans that have passed their due date, with the fine so far.</p>

    <?php require __DIR__ . "/../partials/message.php"; ?>
    <div class="message hidden" id="reminderMessage"></div>

    <div class="stats-grid">
      <div class="stat-card"><div class="stat-number"><?= count($loans) ?></div><div class="stat-label">Overdue loans</div></div>
      <div class="stat-card"><div class="stat-number"><?= $pendingFines ?></div><div class="stat-label">Fines pending (Tk)</div></div>
      <div class="stat-card"><div class="stat-number"><?= $mostDaysLate ?></div><div class="stat-label">Most days late</div></div>
    </div>

    <div class="card">
      <!-- js/overdue.js sends this token together with each reminder -->
      <input type="hidden" id="csrf" value="<?= csrfToken() ?>">
      <div class="table-wrapper">
        <table class="data-table">
          <thead>
            <tr><th>Loan</th><th>Book</th><th>Student</th><th>Due date</th><th>Days late</th><th>Fine so far</th><th>Level</th><th>Actions</th></tr>
          </thead>
          <tbody>
            <?php foreach ($loans as $loan): ?>
              <tr>
                <td>L-<?= $loan["loan_id"] ?></td>
                <td><?= htmlspecialchars($loan["title"]) ?></td>
                <td><?= htmlspecialchars($loan["full_name"]) ?><br><span class="hint"><?= htmlspecialchars($loan["email"]) ?></span></td>
                <td class="date"><?= showDate($loan["due_date"]) ?></td>
                <td><?= $loan["days_late"] ?></td>
                <td><?= $loan["days_late"] * $rules["fine_per_day"] ?> Tk</td>
                <td>
                  <?php if ($loan["days_late"] > 7): ?>
                    <span class="badge red">Serious</span>
                  <?php else: ?>
                    <span class="badge orange">Late</span>
                  <?php endif; ?>
                </td>
                <td>
                  <button type="button" class="btn btn-small" onclick="sendReminder(<?= $loan["loan_id"] ?>, this)">Send reminder</button>
                  <a href="index.php?page=return&amp;loan=<?= $loan["loan_id"] ?>" class="btn btn-small btn-success">Take back</a>
                  <?php if ($loan["reminded_at"] !== null): ?>
                    <br><span class="hint">Last reminder: <?= showDateTime($loan["reminded_at"]) ?></span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
            <?php if (count($loans) === 0): ?>
              <tr><td colspan="8" class="empty-row">Great: no overdue books.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
      <p class="hint table-hint">The student sees the reminder on the Due-Date Reminders page.</p>
    </div>
  </main>
<?php require __DIR__ . "/../partials/footer.php"; ?>
