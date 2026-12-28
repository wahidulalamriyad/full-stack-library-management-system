<?php
/* =====================================================================
   Statistics.php  -  Model for the admin's Statistics Report
   ---------------------------------------------------------------------
   MySQL does the counting: COUNT, SUM and GROUP BY are much faster than
   reading every row into PHP and counting there.
   ===================================================================== */

// Runs a fixed SELECT that gives one number, called "total" in the SQL.
// No user input ever comes in here, so it needs no placeholder.
function getTotal(string $sql): int
{
    $result = mysqli_query(getConnection(), $sql);
    return (int) mysqli_fetch_assoc($result)["total"];
}

function getStatistics(): array
{
    $copies = getTotal("SELECT COALESCE(SUM(copies), 0) AS total FROM books");
    $onLoan = getTotal("SELECT COUNT(*) AS total FROM loans WHERE return_date IS NULL");

    return [
        "users"        => getTotal("SELECT COUNT(*) AS total FROM users"),
        "active_users" => getTotal("SELECT COUNT(*) AS total FROM users WHERE status = 'Active'"),
        "pending"      => getTotal("SELECT COUNT(*) AS total FROM users WHERE status = 'Pending'"),
        "requests"     => getTotal("SELECT COUNT(*) AS total FROM book_requests WHERE status = 'Pending'"),
        "titles"       => getTotal("SELECT COUNT(*) AS total FROM books"),
        "copies"       => $copies,
        "on_loan"      => $onLoan,
        "overdue"      => getTotal("SELECT COUNT(*) AS total FROM loans
                                    WHERE return_date IS NULL AND due_date < CURDATE()"),
        "fines"        => getTotal("SELECT COALESCE(SUM(fine), 0) AS total FROM loans"),
        "usage"        => $copies > 0 ? (int) round($onLoan / $copies * 100) : 0,
        "by_role"      => countUsersByRole(),
        "by_category"  => countCopiesByCategory(),
        "generated_at" => showDateTime(date("Y-m-d H:i:s")),
    ];
}

// [["name" => "Admin", "total" => 1], ...]
function countUsersByRole(): array
{
    $sql = "SELECT role AS name, COUNT(*) AS total FROM users GROUP BY role ORDER BY role";
    $result = mysqli_query(getConnection(), $sql);

    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = ["name" => $row["name"], "total" => (int) $row["total"]];
    }
    return $rows;
}

// LEFT JOIN keeps a category in the list even when it has no books yet
function countCopiesByCategory(): array
{
    $sql = "SELECT s.section_name AS name, COALESCE(SUM(b.copies), 0) AS total
            FROM sections s
            LEFT JOIN books b ON b.section_id = s.section_id
            WHERE s.holds_books = 1
            GROUP BY s.section_id, s.section_name
            ORDER BY s.section_id";
    $result = mysqli_query(getConnection(), $sql);

    $rows = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = ["name" => $row["name"], "total" => (int) $row["total"]];
    }
    return $rows;
}
