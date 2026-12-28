<?php
/* librarian/issue.php  -  Issue Book.
   From issueBook(): $loan (values in the form), $errors, $rules, $books, $students, $openLoans

   A data-... attribute is one that we invent ourselves. PHP writes a value into it and
   js/issue.js reads it, for example data-holding="2" on a student. */
require __DIR__ . "/../partials/header.php";
?>
  <main class="container">
    <h1 class="page-title">Issue Book</h1>
    <p class="page-subtitle">Lend a book to a student. The due date follows the library rules.</p>

    <?php require __DIR__ . "/../partials/message.php"; ?>

    <div class="row">
      <div class="col">
        <div class="card">
          <h3>New loan</h3>
          <form id="issueForm" action="index.php?page=issue" method="post" onsubmit="return validateIssue()" novalidate
                data-loan-days="<?= $rules["loan_days"] ?>" data-max-books="<?= $rules["max_books"] ?>">
            <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
            <fieldset>
              <legend>Loan details</legend>
              <table class="form-table">
                <tr>
                  <td><label for="book_id">Book: *</label></td>
                  <td>
                    <select id="book_id" name="book_id" onchange="showIssueInfo()">
                      <option value="">-- Select Book --</option>
                      <?php foreach ($books as $book): ?>
                        <option value="<?= $book["book_id"] ?>"
                                data-title="<?= htmlspecialchars($book["title"]) ?>"
                                data-author="<?= htmlspecialchars($book["author"]) ?>"
                                data-shelf="<?= htmlspecialchars($book["shelf"]) ?>"
                                data-available="<?= $book["available"] ?>"
                                data-copies="<?= $book["copies"] ?>"
                                <?php if ($loan["book_id"] == $book["book_id"]) echo "selected"; ?>>
                          <?= htmlspecialchars($book["title"]) ?> (<?= $book["available"] ?> left)
                        </option>
                      <?php endforeach; ?>
                    </select>
                    <span class="error" id="book_idError"><?= $errors["book_id"] ?? "" ?></span>
                  </td>
                </tr>
                <tr>
                  <td><label for="user_id">Student: *</label></td>
                  <td>
                    <select id="user_id" name="user_id" onchange="showIssueInfo()">
                      <option value="">-- Select Student --</option>
                      <?php foreach ($students as $student): ?>
                        <option value="<?= $student["user_id"] ?>"
                                data-name="<?= htmlspecialchars($student["full_name"]) ?>"
                                data-holding="<?= $student["holding"] ?>"
                                <?php if ($loan["user_id"] == $student["user_id"]) echo "selected"; ?>>
                          <?= htmlspecialchars($student["full_name"]) ?> (<?= htmlspecialchars($student["student_id"]) ?>)
                        </option>
                      <?php endforeach; ?>
                    </select>
                    <span class="error" id="user_idError"><?= $errors["user_id"] ?? "" ?></span>
                  </td>
                </tr>
                <tr>
                  <td><label for="issue_date">Issue date: *</label></td>
                  <td>
                    <input type="date" id="issue_date" name="issue_date" max="<?= today() ?>"
                           value="<?= htmlspecialchars($loan["issue_date"]) ?>" onchange="showDueDate()">
                    <span class="error" id="issue_dateError"><?= $errors["issue_date"] ?? "" ?></span>
                  </td>
                </tr>
                <tr>
                  <td>Due date:</td>
                  <td>
                    <!-- Only a preview: it is not an input, so it is never sent. PHP works out the real date. -->
                    <strong id="dueDate">-</strong>
                    <span class="hint">(<?= plural($rules["loan_days"], "day") ?>, from the library rules)</span>
                  </td>
                </tr>
              </table>
            </fieldset>
            <input type="submit" class="btn btn-success" value="Issue Book">
          </form>

          <div class="result-box">
            <p id="bookInfo">Choose a book and a student to see the details.</p>
            <p id="studentInfo"></p>
          </div>
        </div>
      </div>

      <div class="col-wide">
        <div class="card">
          <h3>Books on loan now (<?= count($openLoans) ?>)</h3>
          <div class="table-wrapper">
            <table class="data-table">
              <thead>
                <tr><th>Loan</th><th>Book</th><th>Student</th><th>Issued</th><th>Due</th></tr>
              </thead>
              <tbody>
                <?php foreach ($openLoans as $open): ?>
                  <tr>
                    <td>L-<?= $open["loan_id"] ?></td>
                    <td><?= htmlspecialchars($open["title"]) ?></td>
                    <td><?= htmlspecialchars($open["full_name"]) ?><br><span class="hint"><?= htmlspecialchars($open["student_id"]) ?></span></td>
                    <td class="date"><?= showDate($open["issue_date"]) ?></td>
                    <td>
                      <?= showDate($open["due_date"]) ?>
                      <?php if ($open["due_date"] < today()): ?>
                        <span class="badge red">Overdue</span>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
                <?php if (count($openLoans) === 0): ?>
                  <tr><td colspan="5" class="empty-row">No books are on loan.</td></tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </main>
<?php require __DIR__ . "/../partials/footer.php"; ?>
