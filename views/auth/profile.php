<?php
/* auth/profile.php  -  My Profile. From myProfile(): $user, $details, $errors
   Two forms on one page: the hidden field "form" tells the controller which one was sent. */
require __DIR__ . "/../partials/header.php";
?>
  <main class="container">
    <h1 class="page-title">My Profile</h1>
    <p class="page-subtitle">Keep your contact details up to date and choose a new password when you need one.</p>

    <?php require __DIR__ . "/../partials/message.php"; ?>

    <div class="row">
      <div class="col">
        <div class="card">
          <h3>My details</h3>
          <form action="index.php?page=profile" method="post" onsubmit="return validateProfile()" novalidate>
            <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
            <input type="hidden" name="form" value="details">
            <table class="form-table">
              <tr>
                <td><label for="full_name">Full Name:</label></td>
                <td>
                  <input type="text" id="full_name" name="full_name" value="<?= htmlspecialchars($user["full_name"]) ?>">
                  <span class="error" id="full_nameError"><?= $errors["full_name"] ?? "" ?></span>
                </td>
              </tr>
              <tr>
                <td><label for="email">Email:</label></td>
                <td>
                  <input type="email" id="email" name="email" value="<?= htmlspecialchars($user["email"]) ?>">
                  <span class="error" id="emailError"><?= $errors["email"] ?? "" ?></span>
                </td>
              </tr>
              <tr>
                <td><label for="phone">Phone:</label></td>
                <td>
                  <input type="tel" id="phone" name="phone" value="<?= htmlspecialchars($user["phone"]) ?>">
                  <span class="error" id="phoneError"><?= $errors["phone"] ?? "" ?></span>
                </td>
              </tr>
            </table>
            <input type="submit" class="btn" value="Save Changes">
          </form>
        </div>

        <div class="card">
          <h3>Change password</h3>
          <form action="index.php?page=profile" method="post" onsubmit="return validateNewPassword()" novalidate>
            <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
            <input type="hidden" name="form" value="password">
            <table class="form-table">
              <tr>
                <td><label for="current">Current password:</label></td>
                <td>
                  <input type="password" id="current" name="current" autocomplete="current-password">
                  <span class="error" id="currentError"><?= $errors["current"] ?? "" ?></span>
                </td>
              </tr>
              <tr>
                <td><label for="password">New password:</label></td>
                <td>
                  <input type="password" id="password" name="password" placeholder="At least 8 characters with a digit"
                         autocomplete="new-password">
                  <span class="error" id="passwordError"><?= $errors["password"] ?? "" ?></span>
                </td>
              </tr>
              <tr>
                <td><label for="confirm">Confirm password:</label></td>
                <td>
                  <input type="password" id="confirm" name="confirm" autocomplete="new-password">
                  <span class="error" id="confirmError"><?= $errors["confirm"] ?? "" ?></span>
                </td>
              </tr>
            </table>
            <input type="submit" class="btn" value="Change Password">
          </form>
        </div>
      </div>

      <div class="col">
        <div class="card">
          <h3>My account</h3>
          <table class="data-table">
            <tbody>
              <tr><td>Library ID</td><td>U-<?= $user["user_id"] ?></td></tr>
              <tr><td>Username</td><td><?= htmlspecialchars($user["username"]) ?></td></tr>
              <tr><td>Account type</td><td><span class="badge <?= strtolower($user["role"]) ?>"><?= $user["role"] ?></span></td></tr>
              <tr><td>Member since</td><td><?= showDate($user["created_at"]) ?></td></tr>
              <?php if ($user["role"] === "Student"): ?>
                <tr><td>Student ID</td><td><?= htmlspecialchars($details["student_id"]) ?></td></tr>
                <tr><td>Department</td><td><?= htmlspecialchars($details["department"]) ?>, <?= htmlspecialchars($details["semester"]) ?> semester</td></tr>
              <?php elseif ($user["role"] === "Librarian"): ?>
                <tr><td>Employee ID</td><td><?= htmlspecialchars($details["employee_id"]) ?></td></tr>
                <tr><td>Shift</td><td><?= SHIFTS[$details["shift"]] ?></td></tr>
              <?php elseif ($user["role"] === "Visitor"): ?>
                <tr><td>Occupation</td><td><?= htmlspecialchars($details["occupation"]) ?></td></tr>
                <tr><td>Address</td><td><?= htmlspecialchars($details["address"]) ?></td></tr>
              <?php endif; ?>
            </tbody>
          </table>
          <p class="hint table-hint">Is something here wrong? Please ask an admin at the front desk to change it.</p>
        </div>
      </div>
    </div>
  </main>
<?php require __DIR__ . "/../partials/footer.php"; ?>
