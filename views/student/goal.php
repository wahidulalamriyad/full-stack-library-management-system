<?php
/* student/goal.php  -  Reading Goal. From readingGoal(): $target, $period (values in the form), $errors,
   $student, $goal, $start, $libraryBooks, $extraBooks, $booksRead, $percent, $advice */
require __DIR__ . "/../partials/header.php";
?>
  <main class="container">
    <h1 class="page-title">Reading Goal</h1>
    <p class="page-subtitle">Set a target and watch your progress bar grow.</p>

    <?php require __DIR__ . "/../partials/message.php"; ?>

    <div class="row">
      <div class="col">
        <div class="card">
          <h3>Progress</h3>
          <p>You have read <strong><?= $booksRead ?></strong> of <strong><?= $goal ?></strong> books
            <?= strtolower($student["goal_period"]) ?>.</p>
          <!-- js/goal.js reads data-percent and sets the width and the colour of the bar -->
          <div class="progress-track">
            <div class="progress-fill" id="goalBar" data-percent="<?= $percent ?>"><?= $percent ?>%</div>
          </div>
          <p class="hint"><?= $advice ?></p>
        </div>

        <div class="card">
          <h3>My goal</h3>
          <form action="index.php?page=goal" method="post" onsubmit="return validateGoal()" novalidate>
            <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
            <input type="hidden" name="form" value="goal">
            <table class="form-table">
              <tr>
                <td><label for="goal_target">Books to read:</label></td>
                <td>
                  <input type="number" id="goal_target" name="goal_target" min="1" max="100"
                         value="<?= htmlspecialchars($target) ?>">
                  <span class="error" id="goal_targetError"><?= $errors["goal_target"] ?? "" ?></span>
                </td>
              </tr>
              <tr>
                <td><label for="goal_period">Time period:</label></td>
                <td>
                  <select id="goal_period" name="goal_period">
                    <?php foreach (GOAL_PERIODS as $option): ?>
                      <option value="<?= $option ?>"<?php if ($period === $option) echo " selected"; ?>><?= $option ?></option>
                    <?php endforeach; ?>
                  </select>
                  <span class="error" id="goal_periodError"><?= $errors["goal_period"] ?? "" ?></span>
                </td>
              </tr>
            </table>
            <input type="submit" class="btn" value="Set Goal">
          </form>
        </div>
      </div>

      <div class="col">
        <div class="card">
          <h3>Books I have read</h3>
          <p class="hint">Counted since <?= showDate($start) ?>. Books you returned to the library count automatically.
            Add books you read elsewhere below.</p>

          <ul class="read-list">
            <?php foreach ($libraryBooks as $book): ?>
              <li><span><?= htmlspecialchars($book["title"]) ?></span> <span class="badge blue">Library</span></li>
            <?php endforeach; ?>

            <?php foreach ($extraBooks as $book): ?>
              <li>
                <span><?= htmlspecialchars($book["title"]) ?></span> <span class="badge grey">Other</span>
                <form action="index.php?page=goal" method="post">
                  <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
                  <input type="hidden" name="form" value="remove">
                  <input type="hidden" name="extra_id" value="<?= $book["extra_id"] ?>">
                  <input type="submit" class="btn btn-small btn-secondary" value="Remove">
                </form>
              </li>
            <?php endforeach; ?>

            <?php if ($booksRead === 0): ?>
              <li class="empty-row">No books yet. Return one to the library or add one below.</li>
            <?php endif; ?>
          </ul>

          <form action="index.php?page=goal" method="post" onsubmit="return validateExtraBook()" novalidate>
            <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
            <input type="hidden" name="form" value="add">
            <label for="extra_title">A book I read elsewhere:</label>
            <div class="search-bar">
              <input type="text" id="extra_title" name="extra_title" placeholder="e.g. The Alchemist">
              <input type="submit" class="btn" value="Add">
            </div>
            <span class="error" id="extra_titleError"><?= $errors["extra_title"] ?? "" ?></span>
          </form>
        </div>
      </div>
    </div>
  </main>
<?php require __DIR__ . "/../partials/footer.php"; ?>
