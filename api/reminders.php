<?php
/* =====================================================================
   api/reminders.php  -  Send a reminder for an overdue loan
   ---------------------------------------------------------------------
   POST  api/reminders.php   body: {"loan_id": 102, "csrf": "..."}
         201 {"loan_id": 102, "student": "Rahim Uddin"}
         400, 401, 403, 404
   The student sees the reminder on the Due-Date Reminders page.
   ===================================================================== */
const IS_API = true;
require_once __DIR__ . "/../config/startup.php";
require_once __DIR__ . "/../helpers/api.php";
require_once __DIR__ . "/../models/Loan.php";

allowOnly("POST");
requireApiRole(["Librarian"]);

// $_POST is empty for a JSON body, so the data is read from php://input (Week 12)
$data = readJsonBody();

if (!isValidCsrf($data["csrf"] ?? "")) {
    sendError("The page has expired. Please reload it", 403);
}

$loan = findLoan((int) jsonValue($data, "loan_id"));
if ($loan === null) {
    sendError("Loan not found", 404);
}
if ($loan["return_date"] !== null || $loan["due_date"] >= today()) {
    sendError("This loan is not overdue", 400);
}

markReminded($loan["loan_id"]);
addLog("Loan", "Reminded " . $loan["full_name"] . " about " . $loan["title"]);

sendJson(["loan_id" => $loan["loan_id"], "student" => $loan["full_name"]], 201);
