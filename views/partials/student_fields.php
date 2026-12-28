<?php
/* partials/student_fields.php  -  The extra fields of a student.
   Used on Register and on Manage Users. It needs $details and $errors.
   Register also sets $step, the text "Step 3" in front of the legend. */
?>
<fieldset id="studentFields">
  <legend><?= $step ?? "" ?>Student details</legend>
  <table class="form-table">
    <tr>
      <td><label for="student_id">Student ID: *</label></td>
      <td>
        <input type="text" id="student_id" name="student_id" placeholder="e.g. 23-51234-1"
               value="<?= htmlspecialchars($details["student_id"]) ?>">
        <span class="error" id="student_idError"><?= $errors["student_id"] ?? "" ?></span>
      </td>
    </tr>
    <tr>
      <td><label for="department">Department: *</label></td>
      <td>
        <select id="department" name="department">
          <option value="">-- Select Department --</option>
          <?php foreach (DEPARTMENTS as $department): ?>
            <option value="<?= $department ?>"<?php if ($details["department"] === $department) echo " selected"; ?>><?= $department ?></option>
          <?php endforeach; ?>
        </select>
        <span class="error" id="departmentError"><?= $errors["department"] ?? "" ?></span>
      </td>
    </tr>
    <tr>
      <td><label for="semester">Semester: *</label></td>
      <td>
        <select id="semester" name="semester">
          <option value="">-- Select Semester --</option>
          <?php foreach (SEMESTERS as $semester): ?>
            <option value="<?= $semester ?>"<?php if ($details["semester"] === $semester) echo " selected"; ?>><?= $semester ?></option>
          <?php endforeach; ?>
        </select>
        <span class="error" id="semesterError"><?= $errors["semester"] ?? "" ?></span>
      </td>
    </tr>
    <tr>
      <td>Favourite subjects:</td>
      <td>
        <!-- The [ ] in the name makes PHP collect every ticked box in one array.
             A <label> around the input belongs to it, so it needs no for and id. -->
        <?php foreach (FAVOURITE_SUBJECTS as $subject): ?>
          <label class="option-label">
            <input type="checkbox" name="favourite_subjects[]" value="<?= $subject ?>"
              <?php if (in_array($subject, explode(", ", $details["favourite_subjects"]), true)) echo "checked"; ?>>
            <?= $subject ?>
          </label>
        <?php endforeach; ?>
      </td>
    </tr>
  </table>
</fieldset>
