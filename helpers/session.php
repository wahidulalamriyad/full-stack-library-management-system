<?php
/* =====================================================================
   session.php  -  Login state, page guards, CSRF token, messages (Week 10 + 13)
   ---------------------------------------------------------------------
   What this project keeps in $_SESSION:
     user_id, username, full_name, role   who is logged in
     csrf                                 the secret token of every form
     msg, msg_type                        one message for the next page
   ===================================================================== */

function startSession(): void
{
    // Our own cookie name: other projects on the same localhost use PHPSESSID,
    // and a login there must never count as a login here.
    session_name("BOOKNEST");

    session_set_cookie_params([
        "lifetime" => 0,                                          // until the browser closes
        "path"     => "/",
        "secure"   => ($_SERVER["HTTPS"] ?? "off") !== "off",     // true as soon as the site has HTTPS
        "httponly" => true,                                       // JavaScript cannot read it (XSS)
        "samesite" => "Lax",                                      // not sent with forged POSTs (CSRF)
    ]);
    session_start();
}


/* ---------- Who is logged in? ---------- */

function isLoggedIn(): bool
{
    return isset($_SESSION["user_id"]);
}

function currentUserId(): int
{
    return $_SESSION["user_id"] ?? 0;
}

// Called once, after the password was checked
function loginUser(array $user): void
{
    session_regenerate_id(true);                  // a fresh ID makes an older, known ID useless
    $_SESSION["user_id"]   = $user["user_id"];
    $_SESSION["username"]  = $user["username"];
    $_SESSION["full_name"] = $user["full_name"];
    $_SESSION["role"]      = $user["role"];
    $_SESSION["csrf"]      = bin2hex(random_bytes(32));
}

function logoutUser(): void
{
    session_unset();          // remove every session variable
    session_destroy();        // delete the session on the server

    startSession();           // an empty session, so the next page can show a message
    session_regenerate_id(true);
}

// The logged-in user, read again from the database, or null.
// Reading it every time stops a blocked or deleted user at once,
// and not only at the next login.
function currentUser(): ?array
{
    if (!isLoggedIn()) {
        return null;
    }

    $user = findUser(currentUserId());
    if ($user === null || $user["status"] !== "Active") {
        logoutUser();
        return null;
    }
    return $user;
}


/* ---------- Guards: the first line of every protected controller function ---------- */

function requireLogin(): void
{
    if (currentUser() === null) {
        setMessage("Please log in first.", "info");
        redirect("login");
    }
}

// Logged in is not enough: the role must fit too (401 and 403 in Week 13)
function requireRole(string $role): void
{
    requireLogin();

    if ($_SESSION["role"] !== $role) {
        showErrorPage(403, "This page is not for your account",
            "You are logged in as " . $_SESSION["role"] . ". This page is for the role " . $role . ".");
    }
}


/* ---------- CSRF token (Week 13): proves that a form came from our own page ---------- */

// Every form prints this in <input type="hidden" name="csrf" value="...">
function csrfToken(): string
{
    if (!isset($_SESSION["csrf"])) {
        $_SESSION["csrf"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf"];
}

function isValidCsrf($token): bool
{
    return is_string($token) && hash_equals(csrfToken(), $token);
}


/* ---------- One-time messages: set before a redirect, shown on the next page ---------- */

// $type is a CSS class: "success", "error" or "info"
function setMessage(string $text, string $type = "success"): void
{
    $_SESSION["msg"] = $text;
    $_SESSION["msg_type"] = $type;
}


/* ---------- Cookie: remember the username (Week 10) ---------- */

// A cookie is fine for this: it is only a convenience and not a secret.
// The password and the role are never stored in a cookie.
function rememberUsername(string $username): void
{
    setcookie("remember_username", $username, [
        "expires"  => time() + 86400 * 30,        // 30 days
        "path"     => "/",
        "httponly" => true,
        "samesite" => "Lax",
    ]);
}

function forgetUsername(): void
{
    // There is no "delete cookie" function: give it an expiry time in the past
    setcookie("remember_username", "", ["expires" => time() - 3600, "path" => "/"]);
}

function rememberedUsername(): string
{
    $username = $_COOKIE["remember_username"] ?? "";
    return is_string($username) ? $username : "";
}
