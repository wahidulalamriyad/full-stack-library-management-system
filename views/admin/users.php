<?php
/* admin/users.php  -  Manage Users. From manageUsers(): $editId, $user, $details, $errors
   Left: one form for Create and Update. Right: the table, filled by js/users.js. */
require __DIR__ . "/../partials/header.php";
?>
  <main class="container">
    <h1 class="page-title">Manage Users</h1>
    <p class="page-subtitle">Create, view, edit, delete and search user accounts. New admins can only be added here.
      New librarians wait as <em>Pending</em> until you approve them.</p>

    <?php require __DIR__ . "/../partials/message.php"; ?>

    <div class="row">
      <!-- ============ CREATE / UPDATE ============ -->
      <div class="col">
        <div class="card">
          <?php if ($editId > 0): ?>
            <h3>Edit User U-<?= $editId ?></h3>
          <?php else: ?>
            <h3>Add New User</h3>
          <?php endif; ?>

          <!-- edit=0 adds a new user, edit=105 changes user 105 -->
          <form id="userForm" action="index.php?page=users&amp;edit=<?= $editId ?>" method="post"
                data-edit-id="<?= $editId ?>" onsubmit="return validateUserForm()" novalidate>
            <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
            <fieldset>
              <legend>User details</legend>
              <table class="form-table">
                <tr>
                  <td><label for="full_name">Full Name: *</label></td>
                  <td>
                    <input type="text" id="full_name" name="full_name" placeholder="e.g. Nadia Islam"
                           value="<?= htmlspecialchars($user["full_name"]) ?>">
                    <span class="error" id="full_nameError"><?= $errors["full_name"] ?? "" ?></span>
                  </td>
                </tr>
                <tr>
                  <td><label for="username">Username: *</label></td>
                  <td>
                    <input type="text" id="username" name="username" placeholder="At least 4 characters"
                           value="<?= htmlspecialchars($user["username"]) ?>" autocomplete="off">
                    <span class="error" id="usernameError"><?= $errors["username"] ?? "" ?></span>
                  </td>
                </tr>
                <tr>
                  <td><label for="email">Email: *</label></td>
                  <td>
                    <input type="email" id="email" name="email" placeholder="name@booknest.edu"
                           value="<?= htmlspecialchars($user["email"]) ?>">
                    <span class="error" id="emailError"><?= $errors["email"] ?? "" ?></span>
                  </td>
                </tr>
                <tr>
                  <td><label for="phone">Phone: *</label></td>
                  <td>
                    <input type="tel" id="phone" name="phone" placeholder="11 digits, e.g. 01712345678"
                           value="<?= htmlspecialchars($user["phone"]) ?>">
                    <span class="error" id="phoneError"><?= $errors["phone"] ?? "" ?></span>
                  </td>
                </tr>
                <tr>
                  <td><label for="password">Password:<?php if ($editId === 0) echo " *"; ?></label></td>
                  <td>
                    <input type="password" id="password" name="password" autocomplete="new-password"
                           placeholder="<?= $editId > 0 ? "Leave empty to keep the old one" : "At least 8 characters with a digit" ?>">
                    <span class="error" id="passwordError"><?= $errors["password"] ?? "" ?></span>
                  </td>
                </tr>
                <tr>
                  <td><label for="role">Role: *</label></td>
                  <td>
                    <!-- The role decides which details table is used, so it is fixed after the account exists -->
                    <select id="role" name="role" onchange="showTypeFields(this.value)"<?php if ($editId > 0) echo " disabled"; ?>>
                      <option value="">-- Select Role --</option>
                      <?php foreach (ROLES as $role): ?>
                        <option value="<?= $role ?>"<?php if ($user["role"] === $role) echo " selected"; ?>><?= $role ?></option>
                      <?php endforeach; ?>
                    </select>
                    <span class="error" id="roleError"><?= $errors["role"] ?? "" ?></span>
                  </td>
                </tr>
                <tr>
                  <td>Status: *</td>
                  <td>
                    <?php foreach (STATUSES as $status): ?>
                      <label class="option-label">
                        <input type="radio" name="status" value="<?= $status ?>"<?php if ($user["status"] === $status) echo " checked"; ?>>
                        <?= $status ?>
                      </label>
                    <?php endforeach; ?>
                    <span class="error" id="statusError"><?= $errors["status"] ?? "" ?></span>
                  </td>
                </tr>
              </table>
            </fieldset>

            <!-- The same extra fields as on the registration page -->
            <?php require __DIR__ . "/../partials/student_fields.php"; ?>
            <?php require __DIR__ . "/../partials/librarian_fields.php"; ?>
            <?php require __DIR__ . "/../partials/visitor_fields.php"; ?>

            <input type="submit" class="btn" value="<?= $editId > 0 ? "Save Changes" : "Add User" ?>">
            <a href="index.php?page=users" class="btn btn-secondary">Cancel</a>
          </form>
        </div>
      </div>

      <!-- ============ READ + SEARCH ============ -->
      <div class="col-wide">
        <div class="card">
          <h3>All Users</h3>
          <div class="search-bar">
            <input type="text" id="search" placeholder="Search by name, username, email or id..."
                   aria-label="Search users" onkeyup="loadUsers()" onchange="loadUsers()">
            <select id="roleFilter" aria-label="Role" onchange="loadUsers()">
              <option value="">All roles</option>
              <?php foreach (ROLES as $role): ?>
                <option value="<?= $role ?>"><?= $role ?></option>
              <?php endforeach; ?>
            </select>
            <select id="statusFilter" aria-label="Status" onchange="loadUsers()">
              <option value="">Any status</option>
              <?php foreach (STATUSES as $status): ?>
                <option value="<?= $status ?>"><?= $status ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <p class="result-count" id="userCount">Loading the users...</p>
          <div class="table-wrapper">
            <table class="data-table">
              <thead>
                <tr><th>ID</th><th>Name</th><th>Username</th><th>Role</th><th>Status</th><th>Actions</th></tr>
              </thead>
              <tbody id="userTableBody"></tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- js/users.js puts an id in here and submits it when Approve is pressed -->
    <form id="approveForm" action="index.php?page=users" method="post">
      <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
      <input type="hidden" name="approve_id" id="approveId" value="">
    </form>
  </main>

<?php require __DIR__ . "/../partials/delete_dialog.php"; ?>
<?php require __DIR__ . "/../partials/footer.php"; ?>
