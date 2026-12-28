<?php
/* visitor/fees.php  -  Membership Fee Calculator.
   The prices come from models/Membership.php. js/fees.js reads them from the data-... attributes. */
require __DIR__ . "/../partials/header.php";
?>
  <main class="container">
    <h1 class="page-title">Membership Fee Calculator</h1>
    <p class="page-subtitle">Pick a plan and see what it costs before you join.</p>

    <div class="row">
      <div class="col">
        <div class="card">
          <h3>Choose your plan</h3>
          <form id="feeForm" onsubmit="return calculateFee()"
                data-concession="<?= CONCESSION_DISCOUNT ?>" data-deposit="<?= CARD_DEPOSIT ?>">
            <fieldset>
              <legend>Plan</legend>
              <?php foreach (PLANS as $name => $plan): ?>
                <label class="option-row">
                  <input type="radio" name="plan" value="<?= $name ?>" data-price="<?= $plan["price"] ?>" data-books="<?= $plan["books"] ?>"
                         onchange="calculateFee()"<?php if ($name === "Basic") echo " checked"; ?>>
                  <strong><?= $name ?></strong>: <?= $plan["price"] ?> Tk / month, <?= $plan["books"] ?> books<?= $plan["extra"] ?>
                </label>
              <?php endforeach; ?>
            </fieldset>
            <fieldset>
              <legend>Options</legend>
              <table class="form-table">
                <tr>
                  <td><label for="months">Length:</label></td>
                  <td>
                    <select id="months" onchange="calculateFee()">
                      <?php foreach (LENGTH_DISCOUNTS as $months => $discount): ?>
                        <option value="<?= $months ?>" data-discount="<?= $discount ?>">
                          <?= plural($months, "month") ?><?= $discount > 0 ? " (" . $discount . "% off)" : "" ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </td>
                </tr>
                <tr>
                  <td>Discount:</td>
                  <td>
                    <label class="option-label">
                      <input type="checkbox" id="concession" onchange="calculateFee()">
                      I am a student or senior citizen (extra <?= CONCESSION_DISCOUNT ?>% off)
                    </label>
                  </td>
                </tr>
              </table>
            </fieldset>
            <input type="submit" class="btn" value="Calculate">
          </form>
        </div>
      </div>

      <div class="col">
        <div class="card">
          <h3>Your estimate</h3>
          <div class="result-box">
            <p><strong><span id="planName"></span> plan</strong> &middot; borrow up to <span id="planBooks"></span> books at a time</p>
            <p id="feeSum"></p>
            <p id="feeDiscount"></p>
            <p>Membership fee: <span class="big"><span id="feeTotal"></span> Tk</span></p>
            <p class="hint" id="feeNote"></p>
          </div>
          <p class="hint table-hint">This is only an estimate. You join and pay at the front desk.</p>
        </div>
      </div>
    </div>
  </main>
<?php require __DIR__ . "/../partials/footer.php"; ?>
