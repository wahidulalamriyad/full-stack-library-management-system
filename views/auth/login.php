<?php
/* auth/login.php  -  The single login page.
   From login(): $login, $remember, $errors (beside a field), $loginError (above the form) */
require __DIR__ . "/../partials/header.php";
?>
  <main class="container">
    <div class="auth-box">

      <div class="card">
        <h1 class="page-title">Welcome back</h1>
        <p class="page-subtitle">One login for everyone: admins, librarians, students and visitors.
          BookNest opens the right dashboard for your account.</p>

        <?php require __DIR__ . "/../partials/message.php"; ?>
        <?php if ($loginError !== ""): ?>
          <div class="message error"><?= htmlspecialchars($loginError) ?></div>
        <?php endif; ?>

        <!--
          onsubmit="return validateLogin()" (Week 06)
            false: the form is not sent and the messages stay on the page
            true:  the browser sends the form to AuthController.php, which checks everything again
          novalidate turns off the browser's own pop-ups, so our messages are the ones you see.
        -->
        <form action="index.php?page=login" method="post" onsubmit="return validateLogin()" novalidate>
          <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
          <fieldset>
            <legend>Your account</legend>
            <table class="form-table">
              <tr>
                <td><label for="login">Username or Email:</label></td>
                <td>
                  <input type="text" id="login" name="login" value="<?= htmlspecialchars($login) ?>"
                         placeholder="e.g. student or rahim@student.edu" autocomplete="username">
                  <span class="error" id="loginError"><?= $errors["login"] ?? "" ?></span>
                </td>
              </tr>
              <tr>
                <td><label for="password">Password:</label></td>
                <td>
                  <input type="password" id="password" name="password" placeholder="Your password"
                         autocomplete="current-password">
                  <span class="error" id="passwordError"><?= $errors["password"] ?? "" ?></span>
                  <input type="checkbox" id="showPassword" onchange="togglePassword()">
                  <label for="showPassword" class="option-label">Show password</label>
                </td>
              </tr>
              <tr>
                <td></td>
                <td>
                  <input type="checkbox" id="remember" name="remember" value="yes"<?php if ($remember) echo " checked"; ?>>
                  <label for="remember" class="option-label">Remember my username</label>
                </td>
              </tr>
            </table>
          </fieldset>

          <input type="submit" class="btn btn-block" value="Login">
        </form>

        <p class="auth-switch">Don't have an account? <a href="index.php?page=register">Register here</a></p>
      </div>

      <?php if (SHOW_DEMO_ACCOUNTS): ?>
        <div class="card">
          <h3>Demo accounts</h3>
          <p class="hint">Click "Use" to fill the form, then press Login.</p>
          <table class="demo-accounts">
            <tr>
              <td><span class="badge admin">Admin</span></td>
              <td>admin / admin1234</td>
              <td><button type="button" class="btn btn-small" onclick="fillDemo('admin', 'admin1234')">Use</button></td>
            </tr>
            <tr>
              <td><span class="badge librarian">Librarian</span></td>
              <td>librarian / library123</td>
              <td><button type="button" class="btn btn-small" onclick="fillDemo('librarian', 'library123')">Use</button></td>
            </tr>
            <tr>
              <td><span class="badge student">Student</span></td>
              <td>student / student123</td>
              <td><button type="button" class="btn btn-small" onclick="fillDemo('student', 'student123')">Use</button></td>
            </tr>
            <tr>
              <td><span class="badge visitor">Visitor</span></td>
              <td>visitor / visitor123</td>
              <td><button type="button" class="btn btn-small" onclick="fillDemo('visitor', 'visitor123')">Use</button></td>
            </tr>
            <tr>
              <td><span class="badge orange">Pending</span></td>
              <td>jamal / jamal1234</td>
              <td><button type="button" class="btn btn-small btn-secondary" onclick="fillDemo('jamal', 'jamal1234')">Use</button></td>
            </tr>
          </table>
          <p class="hint">The last one is a librarian who is not approved yet, so the login is refused.</p>
        </div>
      <?php endif; ?>

    </div>
  </main>
<?php require __DIR__ . "/../partials/footer.php"; ?>
