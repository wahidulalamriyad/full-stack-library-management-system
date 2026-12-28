<?php
/* =====================================================================
   startup.php  -  Runs first for every page and every API file
   ---------------------------------------------------------------------
   index.php and the files in api/ begin with one line:
       require_once __DIR__ . "/config/startup.php";
   It loads the settings and helpers, decides what happens when
   something fails, and starts the session.
   ===================================================================== */

require_once __DIR__ . "/config.php";
require_once __DIR__ . "/db.php";
require_once __DIR__ . "/../helpers/validation.php";
require_once __DIR__ . "/../helpers/dates.php";
require_once __DIR__ . "/../helpers/session.php";
require_once __DIR__ . "/../helpers/navigation.php";
require_once __DIR__ . "/../models/User.php";
require_once __DIR__ . "/../models/ActivityLog.php";

// XAMPP is set to a European time zone, so choose ours before using date()
date_default_timezone_set("Asia/Dhaka");


// ---------- Errors: details go to a file, visitors see a short message (Week 13) ----------
error_reporting(E_ALL);
ini_set("display_errors", SHOW_ERRORS ? "1" : "0");
ini_set("log_errors", "1");
ini_set("error_log", __DIR__ . "/../logs/error.log");

// PHP calls this function when an exception was not caught anywhere else
function handleError(Throwable $error): void
{
    // Add one line to logs/error.log (Week 11 supplement: FILE_APPEND adds to the end)
    $line = date("Y-m-d H:i:s") . " | " . $error->getMessage() . " | " .
            $error->getFile() . " line " . $error->getLine() . "\n";
    file_put_contents(__DIR__ . "/../logs/error.log", $line, FILE_APPEND);

    http_response_code(500);

    // An API file must answer with JSON, a page with HTML
    if (defined("IS_API")) {
        header("Content-Type: application/json");
        echo json_encode(["error" => "Something went wrong on the server"]);
        exit;
    }

    $details = SHOW_ERRORS ? $error->getMessage() : "";
    require __DIR__ . "/../views/errors/500.php";
    exit;
}
set_exception_handler("handleError");


// ---------- Session (Week 10): must start before any HTML is sent ----------
startSession();
