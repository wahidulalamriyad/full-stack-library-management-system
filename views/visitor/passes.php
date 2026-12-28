<?php
/* visitor/passes.php  -  Visit Passes. From myPasses(): $editId, $pass, $errors
   Left: one form for Create and Update. Right: the table, filled by js/passes.js. */
require __DIR__ . "/../partials/header.php";
?>
  <main class="container">
    <h1 class="page-title">Reading-Room Visit Passes</h1>
    <p class="page-subtitle">Book a free day pass to visit the reading room. Your name, email and phone are filled in from your account.</p>

    <?php require __DIR__ . "/../partials/message.php"; ?>

    <div class="row">
      <!-- ============ CREATE / UPDATE ============ -->
      <div class="col">
        <div class="card">
          <?php if ($editId > 0): ?>
            <h3>Edit Pass P-<?= $editId ?></h3>
          <?php else: ?>
            <h3>Book a Visit Pass</h3>
          <?php endif; ?>

          <form id="passForm" action="index.php?page=passes&amp;edit=<?= $editId ?>" method="post"
                data-edit-id="<?= $editId ?>" onsubmit="return validatePass()" novalidate>
            <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
            <fieldset>
              <legend>Visitor details</legend>
              <table class="form-table">
                <tr>
                  <td><label for="full_name">Full Name: *</label></td>
                  <td>
                    <input type="text" id="full_name" name="full_name" placeholder="Your full name"
                           value="<?= htmlspecialchars($pass["full_name"]) ?>">
                    <span class="error" id="full_nameError"><?= $errors["full_name"] ?? "" ?></span>
                  </td>
                </tr>
                <tr>
                  <td><label for="email">Email: *</label></td>
                  <td>
                    <input type="email" id="email" name="email" placeholder="you@example.com"
                           value="<?= htmlspecialchars($pass["email"]) ?>">
                    <span class="error" id="emailError"><?= $errors["email"] ?? "" ?></span>
                  </td>
                </tr>
                <tr>
                  <td><label for="phone">Phone: *</label></td>
                  <td>
                    <input type="tel" id="phone" name="phone" placeholder="11 digits, e.g. 01712345678"
                           value="<?= htmlspecialchars($pass["phone"]) ?>">
                    <span class="error" id="phoneError"><?= $errors["phone"] ?? "" ?></span>
                  </td>
                </tr>
              </table>
            </fieldset>

            <fieldset>
              <legend>Visit details</legend>
              <table class="form-table">
                <tr>
                  <td><label for="visit_date">Visit date: *</label></td>
                  <td>
                    <input type="date" id="visit_date" name="visit_date"
                           min="<?= today() ?>" max="<?= addDays(today(), BOOKING_DAYS) ?>"
                           value="<?= htmlspecialchars($pass["visit_date"]) ?>" onchange="loadPlaces()">
                    <span class="error" id="visit_dateError"><?= $errors["visit_date"] ?? "" ?></span>
                  </td>
                </tr>
                <tr>
                  <td><label for="slot">Time slot: *</label></td>
                  <td>
                    <select id="slot" name="slot">
                      <option value="">-- Select Slot --</option>
                      <?php foreach (SLOTS as $slot => $info): ?>
                        <option value="<?= $slot ?>"<?php if ($pass["slot"] === $slot) echo " selected"; ?>><?= $info["label"] ?></option>
                      <?php endforeach; ?>
                    </select>
                    <span class="hint" id="placesHint">Choose a date to see the free places.</span>
                    <span class="error" id="slotError"><?= $errors["slot"] ?? "" ?></span>
                  </td>
                </tr>
                <tr>
                  <td>Purpose: *</td>
                  <td>
                    <?php foreach (PURPOSES as $purpose): ?>
                      <label class="option-label">
                        <input type="radio" name="purpose" value="<?= $purpose ?>"<?php if ($pass["purpose"] === $purpose) echo " checked"; ?>>
                        <?= $purpose ?>
                      </label>
                    <?php endforeach; ?>
                    <span class="error" id="purposeError"><?= $errors["purpose"] ?? "" ?></span>
                  </td>
                </tr>
                <tr>
                  <td><label for="guests">Extra guests:</label></td>
                  <td>
                    <input type="number" id="guests" name="guests" min="0" max="<?= MAX_GUESTS ?>"
                           value="<?= htmlspecialchars($pass["guests"]) ?>">
                    <span class="error" id="guestsError"><?= $errors["guests"] ?? "" ?></span>
                  </td>
                </tr>
              </table>
            </fieldset>
            <input type="submit" class="btn" value="<?= $editId > 0 ? "Save Changes" : "Book Pass" ?>">
            <a href="index.php?page=passes" class="btn btn-secondary">Cancel</a>
          </form>
        </div>
      </div>

      <!-- ============ READ + SEARCH ============ -->
      <div class="col-wide">
        <div class="card">
          <h3>My passes</h3>
          <div class="search-bar">
            <input type="text" id="search" placeholder="Search by name, email, phone or pass id..."
                   aria-label="Search my passes" onkeyup="loadPasses()" onchange="loadPasses()">
            <input type="date" id="dateFilter" aria-label="Visit date" onchange="loadPasses()">
            <button type="button" class="btn btn-secondary" onclick="clearPassFilters()">Show all</button>
          </div>
          <p class="result-count" id="passCount">Loading your passes...</p>
          <div class="table-wrapper">
            <table class="data-table">
              <thead>
                <tr><th>Pass</th><th>Name</th><th>Phone</th><th>Visit</th><th>Purpose</th><th>People</th><th>Actions</th></tr>
              </thead>
              <tbody id="passTableBody"></tbody>
            </table>
          </div>
          <p class="hint table-hint">Each time slot holds at most <?= SLOT_CAPACITY ?> people. Passes are for Saturday to Thursday,
            up to <?= BOOKING_DAYS ?> days ahead. On Friday the library is closed until 3 PM.</p>
        </div>
      </div>
    </div>
  </main>

<?php require __DIR__ . "/../partials/delete_dialog.php"; ?>
<?php require __DIR__ . "/../partials/footer.php"; ?>
