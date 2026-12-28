<?php
/* student/requests.php  -  My Book Requests. From myRequests(): $editId, $request, $errors
   Left: one form for Create and Update. Right: the table, filled by js/requests.js. */
require __DIR__ . "/../partials/header.php";
?>
  <main class="container">
    <h1 class="page-title">My Book Requests</h1>
    <p class="page-subtitle">Ask the library to buy a new book or to reserve one for you.</p>

    <?php require __DIR__ . "/../partials/message.php"; ?>
    <?php if (isset($errors["limit"])): ?>
      <div class="message error"><?= $errors["limit"] ?></div>
    <?php endif; ?>

    <div class="row">
      <!-- ============ CREATE / UPDATE ============ -->
      <div class="col">
        <div class="card">
          <?php if ($editId > 0): ?>
            <h3>Edit Request R-<?= $editId ?></h3>
          <?php else: ?>
            <h3>New Request</h3>
          <?php endif; ?>

          <form action="index.php?page=requests&amp;edit=<?= $editId ?>" method="post" onsubmit="return validateRequest()" novalidate>
            <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
            <fieldset>
              <legend>Request details</legend>
              <table class="form-table">
                <tr>
                  <td><label for="title">Book title: *</label></td>
                  <td>
                    <input type="text" id="title" name="title" placeholder="Title of the book"
                           value="<?= htmlspecialchars($request["title"]) ?>">
                    <span class="error" id="titleError"><?= $errors["title"] ?? "" ?></span>
                  </td>
                </tr>
                <tr>
                  <td><label for="author">Author: *</label></td>
                  <td>
                    <input type="text" id="author" name="author" placeholder="Author name"
                           value="<?= htmlspecialchars($request["author"]) ?>">
                    <span class="error" id="authorError"><?= $errors["author"] ?? "" ?></span>
                  </td>
                </tr>
                <tr>
                  <td>Request type: *</td>
                  <td>
                    <label class="option-label"><input type="radio" name="request_type" value="Purchase"<?php if ($request["request_type"] === "Purchase") echo " checked"; ?>> Purchase new</label>
                    <label class="option-label"><input type="radio" name="request_type" value="Reserve"<?php if ($request["request_type"] === "Reserve") echo " checked"; ?>> Reserve</label>
                    <span class="error" id="request_typeError"><?= $errors["request_type"] ?? "" ?></span>
                  </td>
                </tr>
                <tr>
                  <td><label for="priority">Priority:</label></td>
                  <td>
                    <select id="priority" name="priority">
                      <?php foreach (PRIORITIES as $priority): ?>
                        <option value="<?= $priority ?>"<?php if ($request["priority"] === $priority) echo " selected"; ?>><?= $priority ?></option>
                      <?php endforeach; ?>
                    </select>
                    <span class="error" id="priorityError"><?= $errors["priority"] ?? "" ?></span>
                  </td>
                </tr>
                <tr>
                  <td><label for="reason">Reason: *</label></td>
                  <td>
                    <textarea id="reason" name="reason" rows="4" placeholder="Why do you need this book?"
                              onkeyup="countReason()" onchange="countReason()"><?= htmlspecialchars($request["reason"]) ?></textarea>
                    <span class="hint" id="reasonCounter">10 to 200 characters</span>
                    <span class="error" id="reasonError"><?= $errors["reason"] ?? "" ?></span>
                  </td>
                </tr>
              </table>
            </fieldset>
            <input type="submit" class="btn" value="<?= $editId > 0 ? "Save Changes" : "Send Request" ?>">
            <a href="index.php?page=requests" class="btn btn-secondary">Cancel</a>
          </form>
        </div>
      </div>

      <!-- ============ READ + SEARCH ============ -->
      <div class="col-wide">
        <div class="card">
          <h3>My requests</h3>
          <div class="search-bar">
            <input type="text" id="search" placeholder="Search by title, author or id..."
                   aria-label="Search my requests" onkeyup="loadRequests()" onchange="loadRequests()">
            <select id="statusFilter" aria-label="Status" onchange="loadRequests()">
              <option value="">Any status</option>
              <?php foreach (REQUEST_STATUSES as $status): ?>
                <option value="<?= $status ?>"><?= $status ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <p class="result-count" id="requestCount">Loading your requests...</p>
          <div class="table-wrapper">
            <table class="data-table">
              <thead>
                <tr><th>ID</th><th>Book</th><th>Type</th><th>Priority</th><th>Date</th><th>Status</th><th>Actions</th></tr>
              </thead>
              <tbody id="requestTableBody"></tbody>
            </table>
          </div>
          <p class="hint table-hint">Only pending requests can be edited or cancelled, and you can have <?= MAX_PENDING_REQUESTS ?> of them at a time.</p>
        </div>
      </div>
    </div>
  </main>

<?php require __DIR__ . "/../partials/delete_dialog.php"; ?>
<?php require __DIR__ . "/../partials/footer.php"; ?>
