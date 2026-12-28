<?php
/* =====================================================================
   ProfileController.php  -  My Profile, for every logged-in user
   ---------------------------------------------------------------------
   The page has two forms. A hidden field "form" says which one was sent.
   ===================================================================== */

// index.php?page=profile
function myProfile(): void
{
    requireLogin();

    $user = currentUser();
    $details = findDetails($user["user_id"], $user["role"]) ?? [];
    $errors = [];

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if (postValue("form") === "password") {
            $errors = changeMyPassword($user);
        } else {
            $user["full_name"] = postValue("full_name");
            $user["email"] = postValue("email");
            $user["phone"] = postValue("phone");
            $errors = validateUser($user, $user["user_id"]);

            if (count($errors) === 0) {
                updateUser($user["user_id"], $user);
                $_SESSION["full_name"] = $user["full_name"];       // the header shows this name
                setMessage("Your profile was updated.");
                redirect("profile");
            }
        }
    }

    $title = "My Profile";
    $scripts = ["profile.js"];
    require __DIR__ . "/../views/auth/profile.php";
}

// Returns the error messages, or redirects when the password was changed
function changeMyPassword(array $user): array
{
    $errors = validatePassword(postPassword("password"), postPassword("confirm"));

    // Ask for the old password again: an open computer is not enough to take over an account
    $account = findUserByLogin($user["username"]);
    if (!password_verify(postPassword("current"), $account["password_hash"])) {
        $errors["current"] = "This is not your current password.";
    }

    if (count($errors) === 0) {
        changePassword($user["user_id"], postPassword("password"));
        addLog("Security", "Changed own password");
        setMessage("Your password was changed.");
        redirect("profile");
    }
    return $errors;
}
