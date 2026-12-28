<?php
/* =====================================================================
   AdminController.php  -  The three unique features of the admin
   ---------------------------------------------------------------------
   1. Statistics Report   2. Library Rules   3. Activity Log
   (Manage Users is in UserController.php)
   ===================================================================== */
require_once __DIR__ . "/../models/Rule.php";

// index.php?page=statistics
// The view is an empty report. js/statistics.js asks api/statistics.php for
// the numbers, so "Refresh report" works without loading the page again.
function showStatistics(): void
{
    requireRole("Admin");

    $title = "Statistics Report";
    $scripts = ["statistics.js"];
    require __DIR__ . "/../views/admin/statistics.php";
}


// index.php?page=rules
function libraryRules(): void
{
    requireRole("Admin");

    $current = getRules();          // the rules in use now
    $rules = $current;              // the values in the form
    $errors = [];

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if (isset($_POST["restore"])) {
            $rules = DEFAULT_RULES;
        } else {
            foreach ($rules as $name => $value) {
                $rules[$name] = postValue($name);
            }
        }

        $errors = validateRules($rules);
        if (count($errors) === 0) {
            saveRules($rules);
            addLog("Settings", describeRules($rules));
            setMessage("Library rules saved.");
            redirect("rules");
        }
    }

    $title = "Library Rules";
    $scripts = ["rules.js"];
    require __DIR__ . "/../views/admin/rules.php";
}

// One line for the activity log
function describeRules(array $rules): string
{
    return "Set library rules: fine " . $rules["fine_per_day"] . " Tk/day, loan " . $rules["loan_days"] .
           " days, max " . $rules["max_books"] . " books, renewal +" . $rules["renew_days"] .
           " days, renewals allowed " . $rules["max_renewals"];
}


// index.php?page=log&type=Loan&username=librarian
// The filters travel in the URL (GET), because reading the log changes nothing.
function activityLog(): void
{
    requireRole("Admin");

    // "Clear Log" uses the same pop-up as the Delete buttons, with the id "all"
    if (postValue("delete_id") === "all") {
        clearLog();
        addLog("Security", "Activity log was cleared");       // the first entry of the new log
        setMessage("The activity log was cleared.", "info");
        redirect("log");
    }

    $type = getValue("type");
    $username = getValue("username");
    $entries = getLog($type, $username);
    $usernames = getLogUsernames();

    $title = "Activity Log";
    $scripts = [];
    require __DIR__ . "/../views/admin/log.php";
}
