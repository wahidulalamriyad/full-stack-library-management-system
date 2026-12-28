<?php
/* auth/register.php  -  One registration page for students, librarians and visitors.
   From register(): $user, $details, $errors.
   Without JavaScript every part of the form is visible and still works, because
   AuthController.php checks only the fields of the chosen type. */
require __DIR__ . "/../partials/header.php";
?>
  <main class="container">
    <div class="auth-box wide">
      <div class="card">
        <h1 class="page-title">Create your account</h1>
        <p class="page-subtitle">Choose who you are first. The form then asks only for what that type of account needs.
          Fields with * are required.</p>

        <?php if (count($errors) > 0): ?>
          <div class="message error">Please correct the marked fields and type the password again.</div>
        <?php endif; ?>

        <form action="index.php?page=register" method="post" onsubmit="return validateRegister()" novalidate>
          <input type="hidden" name="csrf" value="<?= csrfToken() ?>">

          <!-- ============ Step 1: the type of account ============ -->
          <fieldset>
            <legend>Step 1 &middot; I want to register as *</legend>
            <div class="type-grid">
              <label class="type-option" id="cardStudent">
                <input type="radio" name="role" value="Student" onchange="chooseType()"<?php if ($user["role"] === "Student") echo " checked"; ?>>
                <strong>Student</strong>
                <span class="hint">Borrow books, renew them and request new titles.</span>
              </label>
              <label class="type-option" id="cardLibrarian">
                <input type="radio" name="role" value="Librarian" onchange="chooseType()"<?php if ($user["role"] === "Librarian") echo " checked"; ?>>
                <strong>Librarian</strong>
                <span class="hint">Manage books and loans. Needs admin approval.</span>
              </label>
              <label class="type-option" id="cardVisitor">
                <input type="radio" name="role" value="Visitor" onchange="chooseType()"<?php if ($user["role"] === "Visitor") echo " checked"; ?>>
                <strong>Visitor</strong>
                <span class="hint">Book reading-room passes and explore the library.</span>
              </label>
            </div>
            <span class="error" id="roleError"><?= $errors["role"] ?? "" ?></span>
            <p class="hint">Library admins are added by another admin inside Manage Users.</p>
          </fieldset>

          <!-- js/register.js hides this part until a type is chosen -->
          <div id="formBody">

            <!-- ============ Step 2: details that everybody has ============ -->
            <fieldset>
              <legend>Step 2 &middot; Personal information</legend>
              <table class="form-table">
                <tr>
                  <td><label for="full_name">Full Name: *</label></td>
                  <td>
                    <input type="text" id="full_name" name="full_name" placeholder="Your full name"
                           value="<?= htmlspecialchars($user["full_name"]) ?>" autocomplete="name">
                    <span class="error" id="full_nameError"><?= $errors["full_name"] ?? "" ?></span>
                  </td>
                </tr>
                <tr>
                  <td><label for="email">Email: *</label></td>
                  <td>
                    <input type="email" id="email" name="email" placeholder="you@example.com"
                           value="<?= htmlspecialchars($user["email"]) ?>" autocomplete="email">
                    <span class="error" id="emailError"><?= $errors["email"] ?? "" ?></span>
                  </td>
                </tr>
                <tr>
                  <td><label for="phone">Phone: *</label></td>
                  <td>
                    <input type="tel" id="phone" name="phone" placeholder="11 digits, e.g. 01712345678"
                           value="<?= htmlspecialchars($user["phone"]) ?>" autocomplete="tel">
                    <span class="error" id="phoneError"><?= $errors["phone"] ?? "" ?></span>
                  </td>
                </tr>
                <tr>
                  <td>Gender: *</td>
                  <td>
                    <label class="option-label"><input type="radio" name="gender" value="Male"<?php if ($user["gender"] === "Male") echo " checked"; ?>> Male</label>
                    <label class="option-label"><input type="radio" name="gender" value="Female"<?php if ($user["gender"] === "Female") echo " checked"; ?>> Female</label>
                    <label class="option-label"><input type="radio" name="gender" value="Other"<?php if ($user["gender"] === "Other") echo " checked"; ?>> Prefer not to say</label>
                    <span class="error" id="genderError"><?= $errors["gender"] ?? "" ?></span>
                  </td>
                </tr>
                <tr>
                  <td><label for="date_of_birth">Date of Birth: *</label></td>
                  <td>
                    <input type="date" id="date_of_birth" name="date_of_birth" max="<?= today() ?>"
                           value="<?= htmlspecialchars($user["date_of_birth"]) ?>">
                    <span class="error" id="date_of_birthError"><?= $errors["date_of_birth"] ?? "" ?></span>
                  </td>
                </tr>
              </table>
            </fieldset>

            <!-- ============ Step 3: the details of the chosen type ============ -->
            <?php $step = "Step 3 &middot; "; ?>
            <?php require __DIR__ . "/../partials/student_fields.php"; ?>
            <?php require __DIR__ . "/../partials/librarian_fields.php"; ?>
            <?php require __DIR__ . "/../partials/visitor_fields.php"; ?>

            <!-- ============ Step 4: the login ============ -->
            <fieldset>
              <legend>Step 4 &middot; Login details</legend>
              <table class="form-table">
                <tr>
                  <td><label for="username">Username: *</label></td>
                  <td>
                    <input type="text" id="username" name="username" placeholder="At least 4 characters, no spaces"
                           value="<?= htmlspecialchars($user["username"]) ?>" autocomplete="username"
                           onkeyup="checkUsername()" onchange="checkUsername()">
                    <span class="hint" id="usernameHint"></span>
                    <span class="error" id="usernameError"><?= $errors["username"] ?? "" ?></span>
                  </td>
                </tr>
                <tr>
                  <td><label for="password">Password: *</label></td>
                  <td>
                    <input type="password" id="password" name="password" placeholder="At least 8 characters with a digit"
                           autocomplete="new-password" onkeyup="showPasswordStrength()">
                    <span class="hint" id="passwordHint"></span>
                    <span class="error" id="passwordError"><?= $errors["password"] ?? "" ?></span>
                  </td>
                </tr>
                <tr>
                  <td><label for="confirm">Confirm Password: *</label></td>
                  <td>
                    <input type="password" id="confirm" name="confirm" placeholder="Type the password again"
                           autocomplete="new-password">
                    <span class="error" id="confirmError"><?= $errors["confirm"] ?? "" ?></span>
                  </td>
                </tr>
              </table>
            </fieldset>

            <!-- DHTML (Week 02): js/register.js keeps the button disabled until this box is ticked -->
            <p>
              <label class="option-label">
                <input type="checkbox" id="terms" name="terms" value="yes" onchange="toggleRegisterButton()"<?php if (isset($_POST["terms"])) echo " checked"; ?>>
                I agree to the library rules and terms *
              </label>
              <span class="error" id="termsError"><?= $errors["terms"] ?? "" ?></span>
            </p>

            <input type="submit" id="registerButton" class="btn" value="Create Account">
            <a href="index.php?page=register" class="btn btn-secondary">Start Again</a>
          </div>
        </form>

        <p class="auth-switch">Already have an account? <a href="index.php?page=login">Login here</a></p>
      </div>
    </div>
  </main>
<?php require __DIR__ . "/../partials/footer.php"; ?>
