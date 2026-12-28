<?php
/* =====================================================================
   AuthController.php  -  Login, registration and logout (Week 10)
   ===================================================================== */
require_once __DIR__ . "/../models/LoginAttempt.php";
require_once __DIR__ . "/../helpers/user_form.php";

// index.php?page=login: one login page for all four roles
function login(): void
{
    if (isLoggedIn()) {
        redirect(dashboardPage($_SESSION["role"]));
    }

    $login = rememberedUsername();              // from the cookie, or ""
    $remember = $login !== "";
    $errors = [];                               // messages beside the fields
    $loginError = "";                           // one message above the form

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $login = postValue("login");
        $password = postPassword("password");
        $remember = isset($_POST["remember"]);

        if ($login === "") {
            $errors["login"] = "Please enter your username or email.";
        }
        if ($password === "") {
            $errors["password"] = "Please enter your password.";
        }

        if (count($errors) === 0) {
            $loginError = tryLogin($login, $password, $remember);
        }
    }

    $title = "Login";
    $scripts = ["login.js"];
    require __DIR__ . "/../views/auth/login.php";
}

// Opens the dashboard when the login is correct, otherwise returns the message to show
function tryLogin(string $login, string $password, bool $remember): string
{
    if (isLoginPaused($login)) {
        http_response_code(429);                // Too Many Requests
        return "Too many wrong passwords. Please wait " . LOGIN_PAUSE_MINUTES . " minutes and try again.";
    }

    $user = findUserByLogin($login);
    $message = checkLogin($login, $password, $user);
    if ($message !== "") {
        return $message;
    }

    loginUser($user);
    if ($remember) {
        rememberUsername($user["username"]);
    } else {
        forgetUsername();
    }
    redirect(dashboardPage($user["role"]));
}

// index.php?page=register: one form for students, librarians and visitors
function register(): void
{
    if (isLoggedIn()) {
        redirect(dashboardPage($_SESSION["role"]));
    }

    $user = emptyUser();
    $user["role"] = getValue("type");           // the home page links to &type=Student
    $details = emptyDetails();
    $errors = [];

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $user = readUserForm();
        $details = readDetailsForm();
        $errors = validateRegistration($user, $details);

        if (count($errors) === 0) {
            saveRegistration($user, $details);
        }
    }

    $title = "Register";
    $scripts = ["user_fields.js", "register.js"];
    require __DIR__ . "/../views/auth/register.php";
}

function validateRegistration(array $user, array $details): array
{
    // "Admin" is not in this list. Somebody who changes the form in the
    // browser and sends role=Admin is stopped here.
    if (!in_array($user["role"], ["Student", "Librarian", "Visitor"], true)) {
        return ["role" => "Please choose the type of account."];
    }

    $errors = array_merge(
        validateUser($user),
        validatePersonalDetails($user, $user["role"]),
        validateDetails($user["role"], $details),
        validatePassword(postPassword("password"), postPassword("confirm"))
    );
    if (!isset($_POST["terms"])) {
        $errors["terms"] = "Please accept the library rules.";
    }
    return $errors;
}

function saveRegistration(array $user, array $details): void
{
    // Librarians can log in only after an admin has approved them
    $isLibrarian = $user["role"] === "Librarian";
    $user["status"] = $isLibrarian ? "Pending" : "Active";

    addUser($user, postPassword("password"), $details);

    if ($isLibrarian) {
        addLog("User", "New librarian registration waiting for approval: " . $user["full_name"], $user["username"]);
        setMessage("Thank you, " . $user["full_name"] . ". Your librarian account was created. " .
                   "You can log in after an admin has approved it.", "info");
    } else {
        addLog("User", "New " . strtolower($user["role"]) . " registered: " . $user["full_name"], $user["username"]);
        setMessage("Welcome, " . $user["full_name"] . "! Your account was created. You can log in now.");
    }

    // Post / Redirect / Get: pressing Reload cannot create the account twice
    redirect("login");
}

// index.php?page=logout: the Logout button is a small POST form in the header
function logout(): void
{
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        logoutUser();
        setMessage("You have logged out.", "info");
    }
    redirect("login");
}
