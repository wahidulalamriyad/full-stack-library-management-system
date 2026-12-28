<?php
/* =====================================================================
   db.php  -  One connection to MySQL, used by every model
   ---------------------------------------------------------------------
   Style: MySQLi PROCEDURAL everywhere in this project (Week 11).
   Every function name starts with mysqli_ and the connection or the
   statement is always the first argument.
   ===================================================================== */

// Returns the connection. "static" keeps $conn between calls, so the
// site connects to MySQL once per page and not once per query.
function getConnection(): mysqli
{
    static $conn = null;

    if ($conn === null) {
        // Every database error becomes an exception (the default since PHP 8.1).
        // handleError() in startup.php catches it and shows a short message.
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        mysqli_set_charset($conn, "utf8mb4");                 // Bangla titles work too
        mysqli_query($conn, "SET time_zone = '+06:00'");      // NOW() gives Dhaka time
    }

    return $conn;
}
