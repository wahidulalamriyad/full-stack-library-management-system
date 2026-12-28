<?php
/* =====================================================================
   User.php  -  Model for the "users" table
   ---------------------------------------------------------------------
   A model holds the SQL and the rules of one kind of data. It never
   prints HTML (Week 08). Student.php, Librarian.php and Visitor.php are
   the models of the three detail tables; the functions at the end of
   this file choose the right one for a role.
   ===================================================================== */
require_once __DIR__ . "/Student.php";
require_once __DIR__ . "/Librarian.php";
require_once __DIR__ . "/Visitor.php";

const ROLES = ["Admin", "Librarian", "Student", "Visitor"];
const STATUSES = ["Active", "Pending", "Blocked"];
const GENDERS = ["Male", "Female", "Other"];

// The youngest age for each type of account
const MINIMUM_AGE = ["Student" => 16, "Librarian" => 18, "Visitor" => 12];


/* ---------------------------------------------------------------------
   READ
   --------------------------------------------------------------------- */

// One user as an array, or null when the id does not exist
function findUser(int $userId): ?array
{
    $conn = getConnection();
    $sql = "SELECT user_id, full_name, username, email, phone, gender, date_of_birth,
                   role, status, created_at
            FROM users WHERE user_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $userId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($result);
}

// Used by the login page only. The user may type a username or an email.
// This is the one query that reads the password hash.
function findUserByLogin(string $login): ?array
{
    $conn = getConnection();
    $sql = "SELECT user_id, full_name, username, password_hash, role, status
            FROM users WHERE username = ? OR email = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $login, $login);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_assoc($result);
}

// SEARCH: a keyword plus two filters. An empty filter ("") means "all",
// because the part  ? = ''  is then true for every row.
function searchUsers(string $keyword, string $role, string $status): array
{
    $conn = getConnection();
    $like = likePattern($keyword);
    $sql = "SELECT user_id, full_name, username, email, role, status
            FROM users
            WHERE (full_name LIKE ? OR username LIKE ? OR email LIKE ? OR CONCAT('U-', user_id) LIKE ?)
              AND (? = '' OR role = ?)
              AND (? = '' OR status = ?)
            ORDER BY user_id";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssssssss", $like, $like, $like, $like, $role, $role, $status, $status);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// Is this value already used by somebody else? $exceptUserId is the user
// who is being edited: keeping your own email is not a conflict.
function isTaken(string $field, string $value, int $exceptUserId = 0): bool
{
    // A table or column name cannot be a ? placeholder. So the names never come
    // from the user: they are picked from this fixed list (allow-list, Week 13).
    $places = [
        "username"    => "users",
        "email"       => "users",
        "student_id"  => "students",
        "employee_id" => "librarians",
        "nid"         => "visitors",
    ];
    $table = $places[$field];

    $conn = getConnection();
    $sql = "SELECT user_id FROM $table WHERE $field = ? AND user_id <> ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "si", $value, $exceptUserId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    return mysqli_num_rows($result) > 0;
}


/* ---------------------------------------------------------------------
   VALIDATE
   Each function returns an array of messages. The key is the name of the
   form field, so the view can print the message beside that field.
   An empty array means that everything is fine.
   --------------------------------------------------------------------- */

// The details that every type of account has
function validateUser(array $user, int $userId = 0): array
{
    $errors = [];

    if (!isLengthBetween($user["full_name"], 3, 60)) {
        $errors["full_name"] = "Full name must be 3 to 60 characters.";
    } elseif (!isValidName($user["full_name"])) {
        $errors["full_name"] = "Use letters, spaces, dots and hyphens only.";
    }

    if ($user["email"] === "") {
        $errors["email"] = "Email is required.";
    } elseif (!isValidEmail($user["email"]) || !isLengthBetween($user["email"], 5, 100)) {
        $errors["email"] = "Please enter a valid email address.";
    } elseif (isTaken("email", $user["email"], $userId)) {
        $errors["email"] = "An account with this email already exists.";
    }

    if (!isValidPhone($user["phone"])) {
        $errors["phone"] = "Phone must be 11 digits and start with 01.";
    }

    if (!preg_match("/^[a-zA-Z0-9._]{4,30}$/", $user["username"])) {
        $errors["username"] = "Use 4 to 30 letters, digits, dots or underscores, without spaces.";
    } elseif (isTaken("username", $user["username"], $userId)) {
        $errors["username"] = "This username is already taken.";
    }

    return $errors;
}

// Gender and date of birth are asked on the registration page only
function validatePersonalDetails(array $user, string $role): array
{
    $errors = [];

    if (!in_array($user["gender"], GENDERS, true)) {
        $errors["gender"] = "Please select an option.";
    }

    // A person is old enough when the date of birth is not after this day
    $minimumAge = MINIMUM_AGE[$role];
    $latestBirthday = date("Y-m-d", strtotime("-" . $minimumAge . " years"));

    if (!isValidDate($user["date_of_birth"]) || $user["date_of_birth"] < "1900-01-01") {
        $errors["date_of_birth"] = "Please enter a valid date of birth.";
    } elseif ($user["date_of_birth"] > $latestBirthday) {
        $errors["date_of_birth"] = "A " . strtolower($role) . " must be at least " . $minimumAge . " years old.";
    }

    return $errors;
}

function validatePassword(string $password, string $confirm): array
{
    $errors = [];

    if (strlen($password) < 8 || strlen($password) > 72) {      // password_hash() uses 72 bytes at most
        $errors["password"] = "Password must be at least 8 characters (72 at most).";
    } elseif (!preg_match("/\d/", $password)) {
        $errors["password"] = "Password must contain at least one digit.";
    }

    if ($confirm !== $password) {
        $errors["confirm"] = "Password and Confirm Password must match.";
    }

    return $errors;
}


/* ---------------------------------------------------------------------
   CREATE, UPDATE, DELETE
   --------------------------------------------------------------------- */

// Saves the account and its details, and returns the new user id
function addUser(array $user, string $password, array $details): int
{
    $conn = getConnection();
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    // Two tables change together, so both INSERTs belong to one transaction.
    // If the second one fails, the script stops before the commit and MySQL
    // also undoes the first one: there is never half an account.
    mysqli_begin_transaction($conn);

    $sql = "INSERT INTO users (full_name, username, email, phone, gender, date_of_birth,
                               password_hash, role, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssssssss",
        $user["full_name"], $user["username"], $user["email"], $user["phone"], $user["gender"],
        $user["date_of_birth"], $passwordHash, $user["role"], $user["status"]);
    mysqli_stmt_execute($stmt);
    $userId = mysqli_insert_id($conn);

    addDetails($userId, $user["role"], $details);

    mysqli_commit($conn);
    return $userId;
}

function updateUser(int $userId, array $user): void
{
    $conn = getConnection();
    $sql = "UPDATE users SET full_name = ?, username = ?, email = ?, phone = ?, status = ?
            WHERE user_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssssi",
        $user["full_name"], $user["username"], $user["email"], $user["phone"], $user["status"], $userId);
    mysqli_stmt_execute($stmt);
}

function setUserStatus(int $userId, string $status): void
{
    $conn = getConnection();
    $sql = "UPDATE users SET status = ? WHERE user_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "si", $status, $userId);
    mysqli_stmt_execute($stmt);
}

function changePassword(int $userId, string $password): void
{
    $conn = getConnection();
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $sql = "UPDATE users SET password_hash = ? WHERE user_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "si", $passwordHash, $userId);
    mysqli_stmt_execute($stmt);
}

// Requests, passes and details go too (ON DELETE CASCADE). A student with
// loan records cannot be deleted; UserController checks that first.
function deleteUser(int $userId): void
{
    $conn = getConnection();
    $sql = "DELETE FROM users WHERE user_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $userId);
    mysqli_stmt_execute($stmt);
}


/* ---------------------------------------------------------------------
   THE DETAILS OF ONE TYPE OF USER
   An admin has no extra details, so "Admin" needs no case below.
   --------------------------------------------------------------------- */

function findDetails(int $userId, string $role): ?array
{
    switch ($role) {
        case "Student":
            return findStudent($userId);
        case "Librarian":
            return findLibrarian($userId);
        case "Visitor":
            return findVisitor($userId);
    }
    return null;
}

function validateDetails(string $role, array $details, int $userId = 0): array
{
    switch ($role) {
        case "Student":
            return validateStudent($details, $userId);
        case "Librarian":
            return validateLibrarian($details, $userId);
        case "Visitor":
            return validateVisitor($details, $userId);
    }
    return [];
}

function addDetails(int $userId, string $role, array $details): void
{
    switch ($role) {
        case "Student":
            addStudent($userId, $details);
            break;
        case "Librarian":
            addLibrarian($userId, $details);
            break;
        case "Visitor":
            addVisitor($userId, $details);
            break;
    }
}

function updateDetails(int $userId, string $role, array $details): void
{
    switch ($role) {
        case "Student":
            updateStudent($userId, $details);
            break;
        case "Librarian":
            updateLibrarian($userId, $details);
            break;
        case "Visitor":
            updateVisitor($userId, $details);
            break;
    }
}
