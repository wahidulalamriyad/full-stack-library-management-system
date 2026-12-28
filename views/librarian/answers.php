<?php
/* librarian/answers.php  -  Student Requests. From answerRequests(): $status, $requests */
require __DIR__ . "/../partials/header.php";
?>
  <main class="container">
    <h1 class="page-title">Student Requests</h1>
    <p class="page-subtitle">Books that students want the library to buy or reserve. Approve or reject each request with a short reply.</p>

    <?php require __DIR__ . "/../partials/message.php"; ?>

    <div class="card">
      <form action="index.php" method="get" class="search-bar">
        <input type="hidden" name="page" value="answers">
        <select name="status" aria-label="Status" onchange="this.form.submit()">
          <option value="">Any status</option>
          <?php foreach (REQUEST_STATUSES as $option): ?>
            <option value="<?= $option ?>"<?php if ($status === $option) echo " selected"; ?>><?= $option ?></option>
          <?php endforeach; ?>
        </select>
        <input type="submit" class="btn" value="Filter">
      </form>
      <p class="result-count"><?= plural(count($requests), "request") ?> found</p>

      <div class="table-wrapper">
        <table class="data-table">
          <thead>
            <tr><th>ID</th><th>Book</th><th>Student</th><th>Reason</th><th>Answer</th></tr>
          </thead>
          <tbody>
            <?php foreach ($requests as $request): ?>
              <tr>
                <td>R-<?= $request["request_id"] ?></td>
                <td>
                  <strong><?= htmlspecialchars($request["title"]) ?></strong><br>
                  <?= htmlspecialchars($request["author"]) ?><br>
                  <span class="hint"><?= $request["request_type"] ?> &middot; <?= $request["priority"] ?> priority</span>
                </td>
                <td>
                  <?= htmlspecialchars($request["full_name"]) ?><br>
                  <span class="hint"><?= htmlspecialchars($request["student_id"]) ?><br><?= showDate($request["requested_on"]) ?></span>
                </td>
                <td><?= htmlspecialchars($request["reason"]) ?></td>
                <td class="answer">
                  <?php if ($request["status"] === "Pending"): ?>
                    <!-- Two buttons with the same name: only the value of the pressed one is sent -->
                    <form action="index.php?page=answers" method="post">
                      <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
                      <input type="hidden" name="request_id" value="<?= $request["request_id"] ?>">
                      <input type="text" name="reply" maxlength="200" placeholder="Reply to the student (optional)" aria-label="Reply">
                      <button type="submit" name="answer" value="Approved" class="btn btn-small btn-success">Approve</button>
                      <button type="submit" name="answer" value="Rejected" class="btn btn-small btn-danger">Reject</button>
                    </form>
                  <?php else: ?>
                    <span class="badge <?= $request["status"] === "Approved" ? "green" : "red" ?>"><?= $request["status"] ?></span><br>
                    <span class="hint"><?= htmlspecialchars($request["reply"]) ?></span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
            <?php if (count($requests) === 0): ?>
              <tr><td colspan="5" class="empty-row">No requests found.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>
<?php require __DIR__ . "/../partials/footer.php"; ?>
