<?php
/* student/renew.php  -  Renew Book. From renewBook(): $loans, $rules, $loanId, $error */
require __DIR__ . "/../partials/header.php";
?>
  <main class="container">
    <h1 class="page-title">Renew Book</h1>
    <p class="page-subtitle">Each renewal adds <?= plural($rules["renew_days"], "day") ?>. Renewals allowed for one loan: <?= $rules["max_renewals"] ?>.
      An overdue book has to be returned first.</p>

    <?php require __DIR__ . "/../partials/message.php"; ?>

    <div class="row">
      <div class="col">
        <div class="card">
          <h3>Renew a loan</h3>
          <form id="renewForm" action="index.php?page=renew" method="post" onsubmit="return validateRenewal()" novalidate
                data-renew-days="<?= $rules["renew_days"] ?>">
            <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
            <fieldset>
              <legend>Choose a book</legend>
              <table class="form-table">
                <tr>
                  <td><label for="loan_id">Borrowed book:</label></td>
                  <td>
                    <!-- data-problem is empty when the loan can be renewed -->
                    <select id="loan_id" name="loan_id" onchange="previewRenewal()">
                      <option value="">-- Select Book --</option>
                      <?php foreach ($loans as $loan): ?>
                        <option value="<?= $loan["loan_id"] ?>"
                                data-title="<?= htmlspecialchars($loan["title"]) ?>"
                                data-due="<?= $loan["due_date"] ?>"
                                data-problem="<?= whyNotRenewable($loan, $rules) ?>"
                                <?php if ($loanId === $loan["loan_id"]) echo "selected"; ?>>
                          <?= htmlspecialchars($loan["title"]) ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                    <span class="error" id="loan_idError"><?= $error ?></span>
                  </td>
                </tr>
              </table>
            </fieldset>
            <input type="submit" class="btn btn-success" value="Renew">
          </form>

          <div class="result-box">
            <p id="renewHint">Choose a book to see its new due date.</p>
            <div id="renewPreview" class="hidden">
              <p><strong id="renewTitle"></strong></p>
              <p>Current due date: <span id="oldDueDate"></span></p>
              <p>New due date: <span class="big" id="newDueDate"></span></p>
            </div>
          </div>
        </div>
      </div>

      <div class="col">
        <div class="card">
          <h3>Can I renew?</h3>
          <div class="table-wrapper">
            <table class="data-table">
              <thead>
                <tr><th>Book</th><th>Due</th><th>Renewals</th><th>Renewable?</th></tr>
              </thead>
              <tbody>
                <?php foreach ($loans as $loan): ?>
                  <tr>
                    <td><?= htmlspecialchars($loan["title"]) ?></td>
                    <td class="date"><?= showDate($loan["due_date"]) ?></td>
                    <td><?= $loan["renewals"] ?> / <?= $rules["max_renewals"] ?></td>
                    <td>
                      <?php if (whyNotRenewable($loan, $rules) === ""): ?>
                        <span class="badge green">Yes</span>
                      <?php else: ?>
                        <span class="badge red">No</span><br>
                        <span class="hint"><?= whyNotRenewable($loan, $rules) ?></span>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
                <?php if (count($loans) === 0): ?>
                  <tr><td colspan="4" class="empty-row">You have no borrowed books right now.</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </main>
<?php require __DIR__ . "/../partials/footer.php"; ?>
