<?php
/* visitor/hours.php  -  Opening Hours Checker. From showHours(): $todayNumber, $openNow
   js/hours.js reads the timetable from the data-... attributes of the day list. */
require __DIR__ . "/../partials/header.php";
?>
  <main class="container">
    <h1 class="page-title">Opening Hours</h1>
    <p class="page-subtitle">Check whether the library is open at the time you plan to come.
      <?php if ($openNow): ?>
        <span class="badge green">Open now</span>
      <?php else: ?>
        <span class="badge red">Closed now</span>
      <?php endif; ?>
    </p>

    <div class="row">
      <div class="col">
        <div class="card">
          <h3>Is it open?</h3>
          <form onsubmit="return checkOpen()">
            <table class="form-table">
              <tr>
                <td><label for="day">Day:</label></td>
                <td>
                  <select id="day">
                    <?php foreach (OPENING_HOURS as $number => $hours): ?>
                      <option value="<?= $number ?>" data-open="<?= $hours["open"] ?>" data-close="<?= $hours["close"] ?>"
                        <?php if ($number === $todayNumber) echo "selected"; ?>><?= $hours["day"] ?></option>
                    <?php endforeach; ?>
                  </select>
                </td>
              </tr>
              <tr>
                <td><label for="time">Time:</label></td>
                <td>
                  <input type="time" id="time">
                  <span class="error" id="timeError"></span>
                </td>
              </tr>
            </table>
            <input type="submit" class="btn" value="Check">
            <button type="button" class="btn btn-secondary" onclick="checkRightNow()">Right now</button>
          </form>
          <div class="result-box">
            <p><span id="openBadge"></span></p>
            <p id="openText">Pick a day and a time, then press Check.</p>
          </div>
        </div>
      </div>

      <div class="col">
        <div class="card">
          <h3>Weekly timetable</h3>
          <table class="data-table">
            <thead>
              <tr><th>Day</th><th>Opens</th><th>Closes</th></tr>
            </thead>
            <tbody>
              <?php foreach (OPENING_HOURS as $number => $hours): ?>
                <tr<?php if ($number === $todayNumber) echo ' class="today"'; ?>>
                  <td><?= $hours["day"] ?></td>
                  <td><?= showTime($hours["open"]) ?></td>
                  <td><?= showTime($hours["close"]) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
          <p class="hint table-hint">Today's row is highlighted.</p>
        </div>
      </div>
    </div>
  </main>
<?php require __DIR__ . "/../partials/footer.php"; ?>
