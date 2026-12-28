<?php
/* visitor/finder.php  -  Section Finder. From showFinder(): $sections, $floors
   js/finder.js asks api/sections.php where the chosen section is. */
require __DIR__ . "/../partials/header.php";
?>
  <main class="container">
    <h1 class="page-title">Section Finder</h1>
    <p class="page-subtitle">Not sure where to go? Pick a subject and we show you the floor and the shelves.</p>

    <div class="row">
      <div class="col">
        <div class="card">
          <h3>What are you looking for?</h3>
          <label for="section">Subject or service:</label>
          <select id="section" onchange="findSection()">
            <option value="">-- Select --</option>
            <?php foreach ($sections as $section): ?>
              <option value="<?= $section["section_id"] ?>"><?= htmlspecialchars($section["section_name"]) ?></option>
            <?php endforeach; ?>
          </select>

          <div class="result-box">
            <p id="finderHint">Choose a subject to see where it is.</p>
            <div id="finderResult" class="hidden">
              <p><span class="big" id="floorName"></span></p>
              <p id="placeText"></p>
              <p class="hint" id="tipText"></p>
              <div id="titlesBox">
                <p><strong>Books on these shelves:</strong></p>
                <ul id="titleList" class="plain-list"></ul>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col">
        <div class="card">
          <h3>Building map</h3>
          <?php foreach ($floors as $number => $names): ?>
            <div class="floor" id="floor<?= $number ?>">
              <strong><?= FLOOR_NAMES[$number] ?></strong> &middot;
              <?php if ($number === 0) echo "Front desk, "; ?><?= htmlspecialchars(implode(", ", $names)) ?>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </main>
<?php require __DIR__ . "/../partials/footer.php"; ?>
