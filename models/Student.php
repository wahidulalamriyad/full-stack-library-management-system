<?php
/* =====================================================================
   Student.php  -  Model for the "students" table
   ---------------------------------------------------------------------
   One row per student account, linked to users by user_id.
   ===================================================================== */

// The choices on the form. The view prints them and validateStudent() checks
// them, so a new department has to be added in one place only.
const DEPARTMENTS = ["CSE", "EEE", "BBA", "English", "Architecture"];
const SEMESTERS = ["1st", "2nd", "3rd", "4th", "5th", "6th", "7th", "8th"];
const FAVOURITE_SUBJECTS = ["Computer Science", "Mathematics", "Literature", "History"];

function findStudent(int $userId): ?array
{
    $conn = getConnection();
    $sql = "SELECT student_id, department, semester, favourite_subjects, goal_target, goal_period
            FROM students WHERE user_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $userId);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

// Active students for the "Issue Book" list, with the number of books each one has now
function getActiveStudents(): array
{
    $conn = getConnection();
    $sql = "SELECT u.user_id, u.full_name, s.student_id,
                   (SELECT COUNT(*) FROM loans l
                    WHERE l.user_id = u.user_id AND l.return_date IS NULL) AS holding
            FROM users u
            JOIN students s ON s.user_id = u.user_id
            WHERE u.status = 'Active'
            ORDER BY u.full_name";
    $result = mysqli_query($conn, $sql);           // fixed SQL without input: no placeholder needed
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function validateStudent(array $student, int $userId = 0): array
{
    $errors = [];

    // The AIUB pattern: 2 digits, 5 digits, 1 digit
    if (!preg_match("/^\d{2}-\d{5}-\d$/", $student["student_id"])) {
        $errors["student_id"] = "Use the format 23-51234-1.";
    } elseif (isTaken("student_id", $student["student_id"], $userId)) {
        $errors["student_id"] = "This student ID is already registered.";
    }

    if (!in_array($student["department"], DEPARTMENTS, true)) {
        $errors["department"] = "Please select a department.";
    }

    if (!in_array($student["semester"], SEMESTERS, true)) {
        $errors["semester"] = "Please select a semester.";
    }

    return $errors;
}

function addStudent(int $userId, array $student): void
{
    $conn = getConnection();
    $sql = "INSERT INTO students (user_id, student_id, department, semester, favourite_subjects)
            VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "issss", $userId, $student["student_id"], $student["department"],
        $student["semester"], $student["favourite_subjects"]);
    mysqli_stmt_execute($stmt);
}

function updateStudent(int $userId, array $student): void
{
    $conn = getConnection();
    $sql = "UPDATE students SET student_id = ?, department = ?, semester = ?, favourite_subjects = ?
            WHERE user_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssssi", $student["student_id"], $student["department"],
        $student["semester"], $student["favourite_subjects"], $userId);
    mysqli_stmt_execute($stmt);
}
