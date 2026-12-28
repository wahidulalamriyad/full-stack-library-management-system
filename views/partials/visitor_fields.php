<?php
/* partials/visitor_fields.php  -  The extra fields of a visitor.
   Used on Register and on Manage Users. It needs $details and $errors.
   Register also sets $step, the text "Step 3" in front of the legend. */
?>
<fieldset id="visitorFields">
  <legend><?= $step ?? "" ?>Visitor details</legend>
  <table class="form-table">
    <tr>
      <td><label for="nid">National ID (NID): *</label></td>
      <td>
        <input type="text" id="nid" name="nid" placeholder="10, 13 or 17 digits"
               value="<?= htmlspecialchars($details["nid"]) ?>">
        <span class="error" id="nidError"><?= $errors["nid"] ?? "" ?></span>
      </td>
    </tr>
    <tr>
      <td><label for="occupation">Occupation: *</label></td>
      <td>
        <select id="occupation" name="occupation">
          <option value="">-- Select Occupation --</option>
          <?php foreach (OCCUPATIONS as $occupation): ?>
            <option value="<?= $occupation ?>"<?php if ($details["occupation"] === $occupation) echo " selected"; ?>><?= $occupation ?></option>
          <?php endforeach; ?>
        </select>
        <span class="error" id="occupationError"><?= $errors["occupation"] ?? "" ?></span>
      </td>
    </tr>
    <tr>
      <td><label for="organization">Organization:</label></td>
      <td>
        <input type="text" id="organization" name="organization" placeholder="School, company or institute (optional)"
               value="<?= htmlspecialchars($details["organization"]) ?>">
        <span class="error" id="organizationError"><?= $errors["organization"] ?? "" ?></span>
      </td>
    </tr>
    <tr>
      <td><label for="address">Address: *</label></td>
      <td>
        <textarea id="address" name="address" rows="3" placeholder="House, road, area, city"><?= htmlspecialchars($details["address"]) ?></textarea>
        <span class="error" id="addressError"><?= $errors["address"] ?? "" ?></span>
      </td>
    </tr>
    <tr>
      <td>Interested in:</td>
      <td>
        <?php foreach (INTERESTS as $interest): ?>
          <label class="option-label">
            <input type="checkbox" name="interests[]" value="<?= $interest ?>"
              <?php if (in_array($interest, explode(", ", $details["interests"]), true)) echo "checked"; ?>>
            <?= $interest ?>
          </label>
        <?php endforeach; ?>
      </td>
    </tr>
  </table>
</fieldset>
