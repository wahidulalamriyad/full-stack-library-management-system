<?php
/* =====================================================================
   LoginAttempt.php  -  Model for the "login_attempts" table (Week 13)
   ---------------------------------------------------------------------
   Without a limit, a program can try thousands of passwords. Here five
   wrong passwords for the same name pause that name for five minutes.
   ===================================================================== */

const MAX_LOGIN_ATTEMPTS = 5;
const LOGIN_PAUSE_MINUTES = 5;

function countFailedLogins(string $login): int
{
    $conn = getConnection();
    $minutes = LOGIN_PAUSE_MINUTES;
    $sql = "SELECT COUNT(*) AS total FROM login_attempts
            WHERE username = ? AND attempted_at > NOW() - INTERVAL ? MINUTE";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "si", $login, $minutes);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))["total"];
}

function addFailedLogin(string $login): void
{
    $conn = getConnection();
    // Old attempts are no longer needed, so the table stays small
    mysqli_query($conn, "DELETE FROM login_attempts WHERE attempted_at < NOW() - INTERVAL 1 DAY");

    $login = mb_substr($login, 0, 100);
    $stmt = mysqli_prepare($conn, "INSERT INTO login_attempts (username) VALUES (?)");
    mysqli_stmt_bind_param($stmt, "s", $login);
    mysqli_stmt_execute($stmt);
}

// A correct password starts the count again from zero
function clearFailedLogins(string $login): void
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "DELETE FROM login_attempts WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $login);
    mysqli_stmt_execute($stmt);
}

function isLoginPaused(string $login): bool
{
    return countFailedLogins($login) >= MAX_LOGIN_ATTEMPTS;
}

// Decides about one login. Returns the message to show, or "" when the login is fine.
// $user is the account that was found, or null when the name does not exist.
function checkLogin(string $login, string $password, ?array $user): string
{
    // The same sentence for a wrong name and a wrong password: a stranger
    // must not find out which usernames exist.
    if ($user === null || !password_verify($password, $user["password_hash"])) {
        addFailedLogin($login);
        addLog("Security", "Failed login", $login);
        return "Wrong username or password. Please try again.";
    }

    // The password is correct, so now we may talk about the account itself
    if ($user["status"] === "Pending") {
        return "Hello " . $user["full_name"] . ", your account is waiting for an admin to approve it.";
    }
    if ($user["status"] === "Blocked") {
        return "This account is blocked. Please contact the library admin.";
    }

    clearFailedLogins($login);
    return "";
}
