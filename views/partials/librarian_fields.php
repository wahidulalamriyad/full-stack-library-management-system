<?php
/* partials/librarian_fields.php  -  The extra fields of a librarian.
   Used on Register and on Manage Users. It needs $details and $errors.
   Register also sets $step, the text "Step 3" in front of the legend. */
?>
<fieldset id="librarianFields">
  <legend><?= $step ?? "" ?>Librarian details</legend>
  <table class="form-table">
    <tr>
      <td><label for="employee_id">Employee ID: *</label></td>
      <td>
        <input type="text" id="employee_id" name="employee_id" placeholder="e.g. EMP-1234"
               value="<?= htmlspecialchars($details["employee_id"]) ?>">
        <span class="error" id="employee_idError"><?= $errors["employee_id"] ?? "" ?></span>
      </td>
    </tr>
    <tr>
      <td><label for="qualification">Qualification: *</label></td>
      <td>
        <select id="qualification" name="qualification">
          <option value="">-- Select Qualification --</option>
          <?php foreach (QUALIFICATIONS as $value => $text): ?>
            <option value="<?= $value ?>"<?php if ($details["qualification"] === $value) echo " selected"; ?>><?= htmlspecialchars($text) ?></option>
          <?php endforeach; ?>
        </select>
        <span class="error" id="qualificationError"><?= $errors["qualification"] ?? "" ?></span>
      </td>
    </tr>
    <tr>
      <td><label for="experience_years">Experience (years): *</label></td>
      <td>
        <input type="number" id="experience_years" name="experience_years" min="0" max="40" placeholder="0 - 40"
               value="<?= htmlspecialchars($details["experience_years"]) ?>">
        <span class="error" id="experience_yearsError"><?= $errors["experience_years"] ?? "" ?></span>
      </td>
    </tr>
    <tr>
      <td>Preferred shift: *</td>
      <td>
        <?php foreach (SHIFTS as $value => $text): ?>
          <label class="option-label">
            <input type="radio" name="shift" value="<?= $value ?>"<?php if ($details["shift"] === $value) echo " checked"; ?>>
            <?= $text ?>
          </label>
        <?php endforeach; ?>
        <span class="error" id="shiftError"><?= $errors["shift"] ?? "" ?></span>
      </td>
    </tr>
  </table>
</fieldset>
