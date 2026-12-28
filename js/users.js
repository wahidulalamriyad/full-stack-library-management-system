/* =====================================================================
   users.js  -  Manage Users (admin)
   ===================================================================== */

/* ---------- READ + SEARCH ---------- */
function loadUsers() {
  const url = "api/users.php?q=" + encodeURIComponent(fieldValue("search")) +
              "&role=" + fieldValue("roleFilter") +
              "&status=" + fieldValue("statusFilter");
  loadList(url, showUsers, "userCount");
}

function showUsers(users) {
  const statusColors = { Active: "green", Pending: "orange", Blocked: "red" };
  const tbody = document.getElementById("userTableBody");
  tbody.innerHTML = "";

  for (const user of users) {
    const row = document.createElement("tr");
    addCell(row, "U-" + user.user_id);

    const name = addCell(row, user.full_name);
    addHint(name, user.email);

    addCell(row, user.username);
    addBadge(addCell(row, ""), user.role, user.role.toLowerCase());
    addBadge(addCell(row, ""), user.status, statusColors[user.status]);

    const actions = addCell(row, "");
    if (user.status === "Pending") {
      addButton(actions, "Approve", "btn-success", function () {
        approveUser(user.user_id);
      });
    }
    addEditLink(actions, "index.php?page=users&edit=" + user.user_id);
    addButton(actions, "Delete", "btn-danger", function () {
      openDeleteDialog(user.user_id, user.full_name + " (U-" + user.user_id + ")", "Delete this user?");
    });
    tbody.appendChild(row);
  }

  if (users.length === 0) {
    showEmptyRow(tbody, 6, "No users found.");
  }
  setText("userCount", plural(users.length, "user") + " found");
}

// Puts the id into the small hidden form of the page and sends it
function approveUser(userId) {
  document.getElementById("approveId").value = userId;
  document.getElementById("approveForm").submit();
}


/* ---------- CREATE + UPDATE: check the form ---------- */
function validateUserForm() {
  const isNewUser = document.getElementById("userForm").getAttribute("data-edit-id") === "0";
  const role = fieldValue("role");
  let isValid = validateContact();

  clearErrors(["username", "password", "role"]);

  if (!/^[a-zA-Z0-9._]{4,30}$/.test(fieldValue("username"))) {
    showError("username", "Use 4 to 30 letters, digits, dots or underscores, without spaces.");
    isValid = false;
  }

  // While editing, an empty password box means "keep the old password"
  const passwordIsEmpty = document.getElementById("password").value === "";
  if ((isNewUser || !passwordIsEmpty) && !validatePassword()) {
    isValid = false;
  }

  if (role === "") {
    showError("role", "Please choose a role.");
    isValid = false;
  }

  if (!validateDetails(role)) {          // from user_fields.js
    isValid = false;
  }

  return isValid;
}

showTypeFields(fieldValue("role"));
loadUsers();
