<?php
/* librarian/return.php  -  Return & Fine.
   From returnBook(): $loanId, $returnDate, $damaged (values in the form), $errors, $rules, $openLoans, $returns */
require __DIR__ . "/../partials/header.php";
?>
  <main class="container">
    <h1 class="page-title">Return Book &amp; Fine</h1>
    <p class="page-subtitle">Take a book back and work out the late fine.</p>

    <?php require __DIR__ . "/../partials/message.php"; ?>

    <div class="row">
      <div class="col">
        <div class="card">
          <h3>Return a book</h3>
          <form id="returnForm" action="index.php?page=return" method="post" onsubmit="return validateReturn()" novalidate
                data-fine-per-day="<?= $rules["fine_per_day"] ?>" data-damage-charge="<?= DAMAGE_CHARGE ?>">
            <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
            <fieldset>
              <legend>Return details</legend>
              <table class="form-table">
                <tr>
                  <td><label for="loan_id">Loan: *</label></td>
                  <td>
                    <select id="loan_id" name="loan_id" onchange="previewFine()">
                      <option value="">-- Select Loan --</option>
                      <?php foreach ($openLoans as $open): ?>
                        <option value="<?= $open["loan_id"] ?>"
                                data-title="<?= htmlspecialchars($open["title"]) ?>"
                                data-name="<?= htmlspecialchars($open["full_name"]) ?>"
                                data-issued="<?= $open["issue_date"] ?>"
                                data-due="<?= $open["due_date"] ?>"
                                <?php if ($loanId == $open["loan_id"]) echo "selected"; ?>>
                          L-<?= $open["loan_id"] ?>: <?= htmlspecialchars($open["title"]) ?> (<?= htmlspecialchars($open["full_name"]) ?>)
                        </option>
                      <?php endforeach; ?>
                    </select>
                    <span class="error" id="loan_idError"><?= $errors["loan_id"] ?? "" ?></span>
                  </td>
                </tr>
                <tr>
                  <td><label for="return_date">Return date: *</label></td>
                  <td>
                    <input type="date" id="return_date" name="return_date" max="<?= today() ?>"
                           value="<?= htmlspecialchars($returnDate) ?>" onchange="previewFine()">
                    <span class="error" id="return_dateError"><?= $errors["return_date"] ?? "" ?></span>
                  </td>
                </tr>
                <tr>
                  <td>Condition:</td>
                  <td>
                    <label class="option-label">
                      <input type="checkbox" id="damaged" name="damaged" value="yes" onchange="previewFine()"<?php if ($damaged) echo " checked"; ?>>
                      Book is damaged (+<?= DAMAGE_CHARGE ?> Tk)
                    </label>
                  </td>
                </tr>
              </table>
            </fieldset>
            <input type="submit" class="btn btn-success" value="Confirm Return">
          </form>
        </div>
      </div>

      <div class="col">
        <div class="card">
          <h3>Fine calculation</h3>
          <!-- js/return.js shows the sum while you choose. PHP does the same sum again before it saves. -->
          <p id="fineHint" class="hint">Choose a loan and a return date to calculate the fine.</p>
          <div class="result-box hidden" id="fineBox">
            <p><strong id="fineTitle"></strong> &middot; <span id="fineName"></span></p>
            <p>Due <span id="fineDue"></span>, returned <span id="fineReturned"></span>
              <span id="fineBadge" class="badge"></span></p>
            <p>Late fine: <span id="fineLate"></span></p>
            <p>Damage charge: <span id="fineDamage"></span> Tk</p>
            <p>Total fine: <span class="big"><span id="fineTotal"></span> Tk</span></p>
          </div>
        </div>
      </div>
    </div>

    <div class="card">
      <h3>Recently returned</h3>
      <div class="table-wrapper">
        <table class="data-table">
          <thead>
            <tr><th>Loan</th><th>Book</th><th>Student</th><th>Due</th><th>Returned</th><th>Fine</th></tr>
          </thead>
          <tbody>
            <?php foreach ($returns as $row): ?>
              <tr>
                <td>L-<?= $row["loan_id"] ?></td>
                <td>
                  <?= htmlspecialchars($row["title"]) ?>
                  <?php if ($row["damaged"]): ?><span class="badge grey">Damaged</span><?php endif; ?>
                </td>
                <td><?= htmlspecialchars($row["full_name"]) ?></td>
                <td class="date"><?= showDate($row["due_date"]) ?></td>
                <td class="date"><?= showDate($row["return_date"]) ?></td>
                <td><?= $row["fine"] ?> Tk</td>
              </tr>
            <?php endforeach; ?>
            <?php if (count($returns) === 0): ?>
              <tr><td colspan="6" class="empty-row">No returned books yet.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>
<?php require __DIR__ . "/../partials/footer.php"; ?>
