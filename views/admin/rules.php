<?php
/* admin/rules.php  -  Library Rules.
   From libraryRules(): $current (rules in use), $rules (values in the form), $errors */

// One row of the form for each rule: field name => text
$labels = [
    "fine_per_day" => "Fine per late day (Tk):",
    "loan_days"    => "Loan period (days):",
    "max_books"    => "Max books per student:",
    "renew_days"   => "Days added on renewal:",
    "max_renewals" => "Renewals allowed per loan:",
];
require __DIR__ . "/../partials/header.php";
?>
  <main class="container">
    <h1 class="page-title">Library Rules</h1>
    <p class="page-subtitle">Set the fine, loan period and borrowing limits for the whole library.</p>

    <?php require __DIR__ . "/../partials/message.php"; ?>

    <div class="row">
      <div class="col">
        <div class="card">
          <h3>Change rules</h3>
          <form id="rulesForm" action="index.php?page=rules" method="post" data-today="<?= today() ?>"
                onsubmit="return validateRules()" novalidate>
            <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
            <fieldset>
              <legend>Borrowing rules</legend>
              <table class="form-table">
                <?php foreach ($labels as $name => $label): ?>
                  <tr>
                    <td><label for="<?= $name ?>"><?= $label ?></label></td>
                    <td>
                      <!-- min and max come from the model; js/rules.js reads them from here -->
                      <input type="number" id="<?= $name ?>" name="<?= $name ?>"
                             min="<?= RULE_LIMITS[$name][0] ?>" max="<?= RULE_LIMITS[$name][1] ?>"
                             value="<?= htmlspecialchars($rules[$name]) ?>"
                             onkeyup="previewRules()" onchange="previewRules()">
                      <span class="error" id="<?= $name ?>Error"><?= $errors[$name] ?? "" ?></span>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </table>
            </fieldset>
            <input type="submit" class="btn" value="Save Rules">
          </form>

          <div class="result-box">
            <p><strong>Preview:</strong> with the values in the form,</p>
            <p id="rulesPreview">choose the values to see an example.</p>
          </div>
        </div>
      </div>

      <div class="col">
        <div class="card">
          <h3>Rules in use now</h3>
          <table class="data-table">
            <tbody>
              <tr><td>Fine per late day</td><td><?= $current["fine_per_day"] ?> Tk</td></tr>
              <tr><td>Loan period</td><td><?= plural($current["loan_days"], "day") ?></td></tr>
              <tr><td>Books per student</td><td>up to <?= $current["max_books"] ?></td></tr>
              <tr><td>Renewal adds</td><td><?= plural($current["renew_days"], "day") ?></td></tr>
              <tr><td>Renewals per loan</td><td><?= $current["max_renewals"] ?></td></tr>
            </tbody>
          </table>
          <p class="hint table-hint">New rules apply to new loans, renewals and returns. Due dates that were already given stay the same.</p>

          <form action="index.php?page=rules" method="post">
            <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
            <input type="submit" name="restore" class="btn btn-secondary" value="Restore Defaults">
          </form>
        </div>
      </div>
    </div>
  </main>
<?php require __DIR__ . "/../partials/footer.php"; ?>
