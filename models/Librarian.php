<?php
/* =====================================================================
   Librarian.php  -  Model for the "librarians" table
   ===================================================================== */

// Stored value => text on the form
const QUALIFICATIONS = [
    "Diploma" => "Diploma in Library Science",
    "BLIS"    => "Bachelor of Library & Information Science (BLIS)",
    "MLIS"    => "Master of Library & Information Science (MLIS)",
    "Other"   => "Other",
];
const SHIFTS = [
    "Morning" => "Morning (8 AM - 2 PM)",
    "Evening" => "Evening (2 PM - 8 PM)",
];

function findLibrarian(int $userId): ?array
{
    $conn = getConnection();
    $sql = "SELECT employee_id, qualification, experience_years, shift
            FROM librarians WHERE user_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $userId);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

function validateLibrarian(array $librarian, int $userId = 0): array
{
    $errors = [];

    if (!preg_match("/^EMP-\d{4}$/", $librarian["employee_id"])) {
        $errors["employee_id"] = "Use the format EMP-1234.";
    } elseif (isTaken("employee_id", $librarian["employee_id"], $userId)) {
        $errors["employee_id"] = "This employee ID is already registered.";
    }

    if (!array_key_exists($librarian["qualification"], QUALIFICATIONS)) {
        $errors["qualification"] = "Please select a qualification.";
    }

    if (!isWholeNumber($librarian["experience_years"], 0, 40)) {
        $errors["experience_years"] = "Enter a whole number from 0 to 40.";
    }

    if (!array_key_exists($librarian["shift"], SHIFTS)) {
        $errors["shift"] = "Please choose a shift.";
    }

    return $errors;
}

function addLibrarian(int $userId, array $librarian): void
{
    $conn = getConnection();
    $sql = "INSERT INTO librarians (user_id, employee_id, qualification, experience_years, shift)
            VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "issis", $userId, $librarian["employee_id"], $librarian["qualification"],
        $librarian["experience_years"], $librarian["shift"]);
    mysqli_stmt_execute($stmt);
}

function updateLibrarian(int $userId, array $librarian): void
{
    $conn = getConnection();
    $sql = "UPDATE librarians SET employee_id = ?, qualification = ?, experience_years = ?, shift = ?
            WHERE user_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssisi", $librarian["employee_id"], $librarian["qualification"],
        $librarian["experience_years"], $librarian["shift"], $userId);
    mysqli_stmt_execute($stmt);
}
