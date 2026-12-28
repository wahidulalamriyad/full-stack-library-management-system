<?php
/* admin/log.php  -  Activity Log. From activityLog(): $type, $username, $entries, $usernames */
require __DIR__ . "/../partials/header.php";
?>
  <main class="container">
    <h1 class="page-title">Activity Log</h1>
    <p class="page-subtitle">Every important action in the system, newest first.</p>

    <?php require __DIR__ . "/../partials/message.php"; ?>

    <div class="card">
      <!-- A filter only reads data, so the form uses GET and the choice is visible in the URL (Week 09) -->
      <form action="index.php" method="get" class="search-bar">
        <input type="hidden" name="page" value="log">
        <select name="type" aria-label="Type of activity" onchange="this.form.submit()">
          <option value="">All activity types</option>
          <?php foreach (LOG_TYPES as $logType): ?>
            <option value="<?= $logType ?>"<?php if ($type === $logType) echo " selected"; ?>><?= $logType ?></option>
          <?php endforeach; ?>
        </select>
        <select name="username" aria-label="Done by" onchange="this.form.submit()">
          <option value="">Done by anyone</option>
          <?php foreach ($usernames as $name): ?>
            <option value="<?= htmlspecialchars($name) ?>"<?php if ($username === $name) echo " selected"; ?>><?= htmlspecialchars($name) ?></option>
          <?php endforeach; ?>
        </select>
        <input type="submit" class="btn" value="Filter">
        <button type="button" class="btn btn-danger"
                onclick="openDeleteDialog('all', 'Every entry of the activity log is deleted.', 'Clear the log?')">Clear Log</button>
      </form>

      <p class="result-count"><?= plural(count($entries), "record") ?> found</p>

      <!-- The notice board of Week 04, Exercise 4: a fixed height with overflow-y: auto -->
      <div class="notice-board">
        <?php foreach ($entries as $entry): ?>
          <div class="log-item <?= strtolower($entry["activity_type"]) ?>">
            <strong><?= $entry["activity_type"] ?></strong>
            <?= htmlspecialchars($entry["message"]) ?>
            <div class="log-time"><?= showDateTime($entry["created_at"]) ?> &middot; <?= htmlspecialchars($entry["username"]) ?></div>
          </div>
        <?php endforeach; ?>

        <?php if (count($entries) === 0): ?>
          <p class="empty-row">No activity found.</p>
        <?php endif; ?>
      </div>
    </div>
  </main>

<?php require __DIR__ . "/../partials/delete_dialog.php"; ?>
<?php require __DIR__ . "/../partials/footer.php"; ?>
