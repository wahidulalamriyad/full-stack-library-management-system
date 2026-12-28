<?php
/* =====================================================================
   LoanController.php  -  The three unique features of the librarian
   ---------------------------------------------------------------------
   1. Issue Book   2. Return & Fine   3. Overdue Report
   ===================================================================== */
require_once __DIR__ . "/../models/Book.php";
require_once __DIR__ . "/../models/Loan.php";

// index.php?page=issue
function issueBook(): void
{
    requireRole("Librarian");

    $rules = getRules();
    $loan = ["book_id" => "", "user_id" => "", "issue_date" => today()];
    $errors = [];

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $loan = [
            "book_id"    => postValue("book_id"),
            "user_id"    => postValue("user_id"),
            "issue_date" => postValue("issue_date"),
        ];
        $errors = validateLoan($loan, $rules);
        if (count($errors) === 0) {
            saveLoan($loan, $rules);
        }
    }

    $books = searchBooks("", "", "in");             // only books that are on the shelf
    $students = getActiveStudents();
    $openLoans = getOpenLoans();

    $title = "Issue Book";
    $scripts = ["issue.js"];
    require __DIR__ . "/../views/librarian/issue.php";
}

function saveLoan(array $loan, array $rules): void
{
    // The due date is never read from the form: the server works it out
    $dueDate = addDays($loan["issue_date"], $rules["loan_days"]);
    $loanId = addLoan($loan["book_id"], $loan["user_id"], $loan["issue_date"], $dueDate);

    $saved = findLoan($loanId);
    addLog("Loan", "Issued " . $saved["title"] . " to " . $saved["full_name"]);
    setMessage("“" . $saved["title"] . "” was issued to " . $saved["full_name"] .
               ". Due back on " . showDate($dueDate) . ".");
    redirect("issue");
}


// index.php?page=return
function returnBook(): void
{
    requireRole("Librarian");

    $rules = getRules();
    $loanId = (int) getValue("loan");               // the Overdue Report links here with &loan=102
    $returnDate = today();
    $damaged = false;
    $errors = [];

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $loanId = (int) postValue("loan_id");
        $returnDate = postValue("return_date");
        $damaged = isset($_POST["damaged"]);

        $loan = findLoan($loanId);
        $errors = validateReturn($loan, $returnDate);
        if (count($errors) === 0) {
            saveReturn($loan, $returnDate, $damaged, $rules);
        }
    }

    $openLoans = getOpenLoans();
    $returns = getRecentReturns();

    $title = "Return & Fine";
    $scripts = ["return.js"];
    require __DIR__ . "/../views/librarian/return.php";
}

function saveReturn(array $loan, string $returnDate, bool $damaged, array $rules): void
{
    $fine = calculateFine($loan["due_date"], $returnDate, $damaged, $rules["fine_per_day"]);
    closeLoan($loan["loan_id"], $returnDate, $damaged, $fine["total"]);

    addLog("Loan", $loan["full_name"] . " returned " . $loan["title"] . ", fine " . $fine["total"] . " Tk");
    setMessage("“" . $loan["title"] . "” was returned by " . $loan["full_name"] .
               ". Fine: " . $fine["total"] . " Tk.");
    redirect("return");
}


// index.php?page=overdue
function showOverdue(): void
{
    requireRole("Librarian");

    $rules = getRules();
    $loans = getOverdueLoans();

    // Three totals for the cards above the table
    $pendingFines = 0;
    $mostDaysLate = 0;
    foreach ($loans as $loan) {
        $pendingFines += $loan["days_late"] * $rules["fine_per_day"];
        $mostDaysLate = max($mostDaysLate, $loan["days_late"]);
    }

    $title = "Overdue Report";
    $scripts = ["overdue.js"];
    require __DIR__ . "/../views/librarian/overdue.php";
}
