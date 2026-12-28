<?php
/* =====================================================================
   Loan.php  -  Model for the "loans" table
   ---------------------------------------------------------------------
   A loan is open while return_date is NULL. Librarians issue and take
   back books; students see their own loans and renew them.
   ===================================================================== */
require_once __DIR__ . "/Rule.php";

const DAMAGE_CHARGE = 100;       // Taka added when a book comes back damaged


/* ---------------------------------------------------------------------
   READ: for the librarian
   --------------------------------------------------------------------- */

// Every book that is out right now, with the student who has it
function getOpenLoans(): array
{
    $conn = getConnection();
    $sql = "SELECT l.loan_id, l.issue_date, l.due_date, b.title, u.full_name, s.student_id
            FROM loans l
            JOIN books b    ON b.book_id = l.book_id
            JOIN students s ON s.user_id = l.user_id
            JOIN users u    ON u.user_id = l.user_id
            WHERE l.return_date IS NULL
            ORDER BY l.due_date";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// Open loans after their due date. DATEDIFF counts the days between two dates.
function getOverdueLoans(): array
{
    $conn = getConnection();
    $sql = "SELECT l.loan_id, l.due_date, l.reminded_at, b.title, u.full_name, u.email, s.student_id,
                   DATEDIFF(CURDATE(), l.due_date) AS days_late
            FROM loans l
            JOIN books b    ON b.book_id = l.book_id
            JOIN students s ON s.user_id = l.user_id
            JOIN users u    ON u.user_id = l.user_id
            WHERE l.return_date IS NULL AND l.due_date < CURDATE()
            ORDER BY l.due_date";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// The last books that came back, newest first
function getRecentReturns(): array
{
    $conn = getConnection();
    $sql = "SELECT l.loan_id, l.due_date, l.return_date, l.damaged, l.fine, b.title, u.full_name
            FROM loans l
            JOIN books b ON b.book_id = l.book_id
            JOIN users u ON u.user_id = l.user_id
            WHERE l.return_date IS NOT NULL
            ORDER BY l.return_date DESC, l.loan_id DESC
            LIMIT 10";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}


/* ---------------------------------------------------------------------
   READ: one loan, or the loans of one student
   --------------------------------------------------------------------- */

function findLoan(int $loanId): ?array
{
    $conn = getConnection();
    $sql = "SELECT l.loan_id, l.book_id, l.user_id, l.issue_date, l.due_date, l.return_date,
                   l.renewals, l.reminded_at, b.title, u.full_name
            FROM loans l
            JOIN books b ON b.book_id = l.book_id
            JOIN users u ON u.user_id = l.user_id
            WHERE l.loan_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $loanId);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

function getOpenLoansOf(int $userId): array
{
    $conn = getConnection();
    $sql = "SELECT l.loan_id, l.book_id, l.issue_date, l.due_date, l.renewals, l.reminded_at, b.title, b.author
            FROM loans l
            JOIN books b ON b.book_id = l.book_id
            WHERE l.user_id = ? AND l.return_date IS NULL
            ORDER BY l.due_date";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $userId);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
}

function getReturnedLoansOf(int $userId): array
{
    $conn = getConnection();
    $sql = "SELECT l.issue_date, l.due_date, l.return_date, l.damaged, l.fine, b.title
            FROM loans l
            JOIN books b ON b.book_id = l.book_id
            WHERE l.user_id = ? AND l.return_date IS NOT NULL
            ORDER BY l.return_date DESC";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $userId);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
}

// Does this student have any loan record, open or returned?
function userHasLoans(int $userId): bool
{
    $conn = getConnection();
    $sql = "SELECT loan_id FROM loans WHERE user_id = ? LIMIT 1";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $userId);
    mysqli_stmt_execute($stmt);
    return mysqli_num_rows(mysqli_stmt_get_result($stmt)) > 0;
}


/* ---------------------------------------------------------------------
   ISSUE A BOOK
   --------------------------------------------------------------------- */

// $loan has book_id, user_id and issue_date from the form
function validateLoan(array $loan, array $rules): array
{
    $errors = [];
    $book = findBook((int) $loan["book_id"]);
    $student = findUser((int) $loan["user_id"]);
    $openLoans = getOpenLoansOf((int) $loan["user_id"]);

    if ($book === null) {
        $errors["book_id"] = "Please choose a book.";
    } elseif ($book["available"] < 1) {
        $errors["book_id"] = "All copies of this book are on loan.";
    } else {
        foreach ($openLoans as $open) {
            if ($open["book_id"] == $book["book_id"]) {
                $errors["book_id"] = "This student already has a copy of this book.";
            }
        }
    }

    if ($student === null || $student["role"] !== "Student" || $student["status"] !== "Active") {
        $errors["user_id"] = "Please choose an active student.";
    } elseif (count($openLoans) >= $rules["max_books"]) {
        $errors["user_id"] = "This student already holds the maximum of " . $rules["max_books"] . " books.";
    }

    if (!isValidDate($loan["issue_date"])) {
        $errors["issue_date"] = "Please choose the issue date.";
    } elseif ($loan["issue_date"] > today()) {
        $errors["issue_date"] = "The issue date cannot be in the future.";
    } elseif (daysBetween($loan["issue_date"], today()) > $rules["loan_days"]) {
        $errors["issue_date"] = "The issue date is too old: the loan would already be overdue.";
    }

    return $errors;
}

function addLoan(int $bookId, int $userId, string $issueDate, string $dueDate): int
{
    $conn = getConnection();
    $sql = "INSERT INTO loans (book_id, user_id, issue_date, due_date) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "iiss", $bookId, $userId, $issueDate, $dueDate);
    mysqli_stmt_execute($stmt);
    return mysqli_insert_id($conn);
}


/* ---------------------------------------------------------------------
   RETURN A BOOK AND CALCULATE THE FINE
   --------------------------------------------------------------------- */

// Works out every part of the fine. js/return.js shows the same sum as a
// preview, but the number that is saved always comes from this function.
function calculateFine(string $dueDate, string $returnDate, bool $damaged, int $finePerDay): array
{
    $daysLate = max(0, daysBetween($dueDate, $returnDate));       // returned early: 0, not negative
    $lateFine = $daysLate * $finePerDay;
    $damageCharge = $damaged ? DAMAGE_CHARGE : 0;

    return [
        "days_late"     => $daysLate,
        "late_fine"     => $lateFine,
        "damage_charge" => $damageCharge,
        "total"         => $lateFine + $damageCharge,
    ];
}

function validateReturn(?array $loan, string $returnDate): array
{
    $errors = [];

    if ($loan === null || $loan["return_date"] !== null) {
        $errors["loan_id"] = "Please choose a loan that is still open.";
    }

    if (!isValidDate($returnDate)) {
        $errors["return_date"] = "Please choose the return date.";
    } elseif ($returnDate > today()) {
        $errors["return_date"] = "The return date cannot be in the future.";
    } elseif ($loan !== null && $returnDate < $loan["issue_date"]) {
        $errors["return_date"] = "The return date cannot be before the issue date (" .
                                 showDate($loan["issue_date"]) . ").";
    }

    return $errors;
}

// Closes the loan. "return_date IS NULL" makes sure it is closed only once.
function closeLoan(int $loanId, string $returnDate, bool $damaged, int $fine): void
{
    $conn = getConnection();
    $damagedNumber = $damaged ? 1 : 0;                            // MySQL stores true/false as 1/0
    $sql = "UPDATE loans SET return_date = ?, damaged = ?, fine = ?
            WHERE loan_id = ? AND return_date IS NULL";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "siii", $returnDate, $damagedNumber, $fine, $loanId);
    mysqli_stmt_execute($stmt);
}


/* ---------------------------------------------------------------------
   RENEW A LOAN, REMIND A STUDENT
   --------------------------------------------------------------------- */

// Returns "" when the loan can be renewed, otherwise the reason why not
function whyNotRenewable(array $loan, array $rules): string
{
    if ($loan["due_date"] < today()) {
        return "Overdue: return it first";
    }
    if ($loan["renewals"] >= $rules["max_renewals"]) {
        return "No renewals left";
    }
    return "";
}

function renewLoan(int $loanId, string $newDueDate): void
{
    $conn = getConnection();
    $sql = "UPDATE loans SET due_date = ?, renewals = renewals + 1
            WHERE loan_id = ? AND return_date IS NULL";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "si", $newDueDate, $loanId);
    mysqli_stmt_execute($stmt);
}

function markReminded(int $loanId): void
{
    $conn = getConnection();
    $sql = "UPDATE loans SET reminded_at = NOW() WHERE loan_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $loanId);
    mysqli_stmt_execute($stmt);
}
