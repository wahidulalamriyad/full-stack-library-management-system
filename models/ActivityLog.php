<?php
/* =====================================================================
   ActivityLog.php  -  Model for the "activity_log" table
   ---------------------------------------------------------------------
   Controllers call addLog() after every important action. The admin
   reads the entries on the Activity Log page.
   ===================================================================== */

const LOG_TYPES = ["User", "Book", "Loan", "Request", "Pass", "Security", "Settings"];

// Normally the name comes from the session. Pass $username only when nobody
// is logged in yet, for example after a failed login.
function addLog(string $type, string $message, string $username = ""): void
{
    $conn = getConnection();
    $userId = $_SESSION["user_id"] ?? null;
    if ($username === "") {
        $username = $_SESSION["username"] ?? "guest";
    }
    $username = mb_substr($username, 0, 100);        // the column holds 100 characters
    $message = mb_substr($message, 0, 255);

    $sql = "INSERT INTO activity_log (user_id, username, activity_type, message) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "isss", $userId, $username, $type, $message);
    mysqli_stmt_execute($stmt);
}

// Newest first. An empty filter means "all".
function getLog(string $type, string $username): array
{
    $conn = getConnection();
    $sql = "SELECT username, activity_type, message, created_at
            FROM activity_log
            WHERE (? = '' OR activity_type = ?)
              AND (? = '' OR username = ?)
            ORDER BY created_at DESC, log_id DESC
            LIMIT 200";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssss", $type, $type, $username, $username);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
}

// Every username that appears in the log, for the filter list
function getLogUsernames(): array
{
    $result = mysqli_query(getConnection(), "SELECT DISTINCT username FROM activity_log ORDER BY username");
    $names = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $names[] = $row["username"];
    }
    return $names;
}

function clearLog(): void
{
    mysqli_query(getConnection(), "DELETE FROM activity_log");
}
