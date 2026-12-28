<?php
/* =====================================================================
   UserController.php  -  Manage Users (admin): create, read, update,
                          delete and search accounts
   ---------------------------------------------------------------------
   index.php?page=users             the list and an empty "Add" form
   index.php?page=users&edit=105    the same page with user 105 in the form
   The table and its live search are filled by js/users.js + api/users.php.
   ===================================================================== */
require_once __DIR__ . "/../models/Loan.php";
require_once __DIR__ . "/../helpers/user_form.php";

function manageUsers(): void
{
    requireRole("Admin");

    $editId = (int) getValue("edit");           // 0 = the form adds a new user
    $user = emptyUser();
    $details = emptyDetails();
    $errors = [];

    if ($editId > 0) {
        $user = findUser($editId);
        if ($user === null) {
            showErrorPage(404, "User not found", "There is no user with the id U-" . $editId . ".");
        }
        $details = array_merge($details, findDetails($editId, $user["role"]) ?? []);
    }

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        // The Delete and Approve buttons of the table send only an id
        if (isset($_POST["delete_id"])) {
            removeUser((int) postValue("delete_id"));
        }
        if (isset($_POST["approve_id"])) {
            approveUser((int) postValue("approve_id"));
        }

        // Otherwise the Add / Edit form was sent
        $savedRole = $user["role"];
        $user = readUserForm();
        $details = readDetailsForm();
        if ($editId > 0) {
            $user["role"] = $savedRole;         // the role of an account never changes
        }

        $errors = validateUserForm($editId, $user, $details);
        if (count($errors) === 0) {
            saveUser($editId, $user, $details);
        }
    }

    $title = "Manage Users";
    $scripts = ["user_fields.js", "users.js"];
    require __DIR__ . "/../views/admin/users.php";
}

function validateUserForm(int $editId, array $user, array $details): array
{
    $password = postPassword("password");

    $errors = array_merge(
        validateUser($user, $editId),
        validateDetails($user["role"], $details, $editId)
    );

    if (!in_array($user["role"], ROLES, true)) {
        $errors["role"] = "Please choose a role.";
    }

    if (!in_array($user["status"], STATUSES, true)) {
        $errors["status"] = "Please choose a status.";
    } elseif ($editId === currentUserId() && $user["status"] !== "Active") {
        $errors["status"] = "You cannot block your own account.";
    }

    // While editing, an empty password box means "keep the old password"
    if ($editId === 0 || $password !== "") {
        $errors = array_merge($errors, validatePassword($password, $password));
    }

    return $errors;
}

function saveUser(int $editId, array $user, array $details): void
{
    $password = postPassword("password");

    if ($editId === 0) {
        // CREATE. Gender and date of birth are asked only on the registration page.
        $user["gender"] = null;
        $user["date_of_birth"] = null;
        $newId = addUser($user, $password, $details);
        addLog("User", "Created " . strtolower($user["role"]) . " account for " . $user["full_name"]);
        setMessage($user["full_name"] . " was added with the id U-" . $newId . ".");
    } else {
        // UPDATE
        $old = findUser($editId);
        updateUser($editId, $user);
        updateDetails($editId, $user["role"], $details);
        if ($password !== "") {
            changePassword($editId, $password);
            addLog("Security", "Set a new password for " . $user["full_name"]);
        }
        if ($old["status"] !== $user["status"]) {
            addLog("Security", "Changed the status of " . $user["full_name"] . " to " . $user["status"]);
        }
        if ($editId === currentUserId()) {
            $_SESSION["full_name"] = $user["full_name"];
            $_SESSION["username"] = $user["username"];
        }
        addLog("User", "Updated account U-" . $editId . " (" . $user["full_name"] . ")");
        setMessage($user["full_name"] . " was updated.");
    }
    redirect("users");
}

// A new librarian waits as "Pending" until an admin presses Approve
function approveUser(int $userId): void
{
    $user = findUser($userId);
    if ($user !== null && $user["status"] === "Pending") {
        setUserStatus($userId, "Active");
        addLog("Security", "Approved " . strtolower($user["role"]) . " account of " . $user["full_name"]);
        setMessage($user["full_name"] . " was approved and can now log in.");
    }
    redirect("users");
}

function removeUser(int $userId): void
{
    $user = findUser($userId);

    if ($user === null) {
        setMessage("This user does not exist any more.", "error");
    } elseif ($userId === currentUserId()) {
        setMessage("You cannot delete your own admin account.", "error");
    } elseif (userHasLoans($userId)) {
        setMessage($user["full_name"] . " has loan records, so the account cannot be deleted. " .
                   "Block it instead.", "error");
    } else {
        deleteUser($userId);
        addLog("User", "Deleted account U-" . $userId . " (" . $user["full_name"] . ")");
        setMessage($user["full_name"] . " was deleted.", "info");
    }
    redirect("users");
}
