<?php
/* =====================================================================
   ReadingGoal.php  -  Model for a student's reading goal
   ---------------------------------------------------------------------
   The goal itself is in the students table (goal_target, goal_period).
   Books returned to the library count by themselves. Books that were
   read somewhere else are in the extra_books table.
   ===================================================================== */

const GOAL_PERIODS = ["This semester", "This year"];

// The first day of the period. Books finished before it do not count.
function periodStart(string $period): string
{
    if ($period === "This year") {
        return date("Y-01-01");
    }

    // Three semesters: Spring from January, Summer from May, Fall from September
    $month = (int) date("n");
    if ($month >= 9) {
        return date("Y-09-01");
    } elseif ($month >= 5) {
        return date("Y-05-01");
    }
    return date("Y-01-01");
}

function saveGoal(int $userId, int $target, string $period): void
{
    $conn = getConnection();
    $sql = "UPDATE students SET goal_target = ?, goal_period = ? WHERE user_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "isi", $target, $period, $userId);
    mysqli_stmt_execute($stmt);
}

// Library books that were returned on or after the start day
function getLibraryBooksRead(int $userId, string $startDate): array
{
    $conn = getConnection();
    $sql = "SELECT b.title, l.return_date
            FROM loans l
            JOIN books b ON b.book_id = l.book_id
            WHERE l.user_id = ? AND l.return_date >= ?
            ORDER BY l.return_date";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "is", $userId, $startDate);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
}

function getExtraBooks(int $userId, string $startDate): array
{
    $conn = getConnection();
    $sql = "SELECT extra_id, title, added_on
            FROM extra_books
            WHERE user_id = ? AND added_on >= ?
            ORDER BY extra_id";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "is", $userId, $startDate);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
}

function addExtraBook(int $userId, string $title): void
{
    $conn = getConnection();
    $sql = "INSERT INTO extra_books (user_id, title, added_on) VALUES (?, ?, CURDATE())";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "is", $userId, $title);
    mysqli_stmt_execute($stmt);
}

// "AND user_id = ?" means a student can remove only their own entry,
// even if somebody changes the hidden id in the form.
function deleteExtraBook(int $userId, int $extraId): void
{
    $conn = getConnection();
    $sql = "DELETE FROM extra_books WHERE extra_id = ? AND user_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $extraId, $userId);
    mysqli_stmt_execute($stmt);
}
