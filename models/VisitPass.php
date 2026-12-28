<?php
/* =====================================================================
   VisitPass.php  -  Model for the "visit_passes" table
   ---------------------------------------------------------------------
   A visitor books the reading room for one day and one time slot.
   ===================================================================== */
require_once __DIR__ . "/OpeningHours.php";

// The slot that is stored => its text and its times
const SLOTS = [
    "Morning"   => ["label" => "Morning (9 AM - 12 PM)",   "start" => "09:00", "end" => "12:00"],
    "Afternoon" => ["label" => "Afternoon (12 PM - 4 PM)", "start" => "12:00", "end" => "16:00"],
    "Evening"   => ["label" => "Evening (4 PM - 8 PM)",    "start" => "16:00", "end" => "20:00"],
];
const PURPOSES = ["Reading", "Research", "Tour"];
const SLOT_CAPACITY = 10;            // people in one slot, guests included
const MAX_GUESTS = 4;
const BOOKING_DAYS = 30;             // how far ahead a pass can be booked

// SEARCH the passes of one visitor. An empty $date means "any date".
function searchPasses(int $userId, string $keyword, string $date): array
{
    $conn = getConnection();
    $like = likePattern($keyword);
    $sql = "SELECT pass_id, full_name, email, phone, visit_date, slot, purpose, guests,
                   visit_date >= CURDATE() AS upcoming
            FROM visit_passes
            WHERE user_id = ?
              AND (full_name LIKE ? OR email LIKE ? OR phone LIKE ? OR CONCAT('P-', pass_id) LIKE ?)
              AND (? = '' OR visit_date = ?)
            ORDER BY visit_date DESC, pass_id DESC";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "issssss", $userId, $like, $like, $like, $like, $date, $date);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
}

function findPass(int $passId): ?array
{
    $conn = getConnection();
    $sql = "SELECT pass_id, user_id, full_name, email, phone, visit_date, slot, purpose, guests
            FROM visit_passes WHERE pass_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $passId);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

function countPasses(int $userId): int
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "SELECT COUNT(*) AS total FROM visit_passes WHERE user_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $userId);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))["total"];
}

// Free places in a slot. The pass that is being edited does not count against itself.
function placesLeft(string $date, string $slot, int $exceptPassId = 0): int
{
    $conn = getConnection();
    $sql = "SELECT COALESCE(SUM(1 + guests), 0) AS people
            FROM visit_passes
            WHERE visit_date = ? AND slot = ? AND pass_id <> ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssi", $date, $slot, $exceptPassId);
    mysqli_stmt_execute($stmt);
    $people = (int) mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))["people"];
    return SLOT_CAPACITY - $people;
}

// Returns "" when passes can be booked for this day, otherwise the reason why not
function whyNotThisDate(string $date): string
{
    if (!isValidDate($date)) {
        return "Please choose a date.";
    }
    if ($date < today()) {
        return "The date cannot be in the past.";
    }
    if ($date > addDays(today(), BOOKING_DAYS)) {
        return "You can book at most " . BOOKING_DAYS . " days ahead.";
    }
    if (hoursOn($date)["day"] === "Friday") {
        return "Visit passes are not available on Fridays.";
    }
    return "";
}

// Returns "" when the slot can be booked on this (valid) day, otherwise the reason why not
function whyNotThisSlot(string $date, string $slot): string
{
    $hours = hoursOn($date);
    if (SLOTS[$slot]["end"] > $hours["close"]) {
        return "On " . $hours["day"] . " the library closes at " . showTime($hours["close"]) . ".";
    }
    if ($date === today() && SLOTS[$slot]["end"] <= date("H:i")) {
        return "This time slot is already over today.";
    }
    return "";
}

// $passId is 0 for a new pass
function validatePass(array $pass, int $passId = 0): array
{
    $errors = [];

    if (!isLengthBetween($pass["full_name"], 3, 60) || !isValidName($pass["full_name"])) {
        $errors["full_name"] = "Name must be 3 to 60 letters.";
    }

    if (!isValidEmail($pass["email"]) || !isLengthBetween($pass["email"], 5, 100)) {
        $errors["email"] = "Please enter a valid email address.";
    }

    if (!isValidPhone($pass["phone"])) {
        $errors["phone"] = "Phone must be 11 digits and start with 01.";
    }

    $dateProblem = whyNotThisDate($pass["visit_date"]);
    if ($dateProblem !== "") {
        $errors["visit_date"] = $dateProblem;
    }

    if (!in_array($pass["purpose"], PURPOSES, true)) {
        $errors["purpose"] = "Please choose the purpose of your visit.";
    }

    if (!isWholeNumber($pass["guests"], 0, MAX_GUESTS)) {
        $errors["guests"] = "Extra guests must be from 0 to " . MAX_GUESTS . ".";
    }

    if (!array_key_exists($pass["slot"], SLOTS)) {
        $errors["slot"] = "Please choose a time slot.";
    } elseif ($dateProblem === "") {
        // The slot can be checked only when the date is fine
        $slotProblem = whyNotThisSlot($pass["visit_date"], $pass["slot"]);
        $free = placesLeft($pass["visit_date"], $pass["slot"], $passId);
        if ($slotProblem !== "") {
            $errors["slot"] = $slotProblem;
        } elseif ($free === 0) {
            $errors["slot"] = "This time slot is full.";
        } elseif (!isset($errors["guests"]) && 1 + $pass["guests"] > $free) {
            $errors["slot"] = "Only " . plural($free, "place") . " left in this slot.";
        }
    }

    return $errors;
}

function addPass(int $userId, array $pass): int
{
    $conn = getConnection();
    $sql = "INSERT INTO visit_passes (user_id, full_name, email, phone, visit_date, slot, purpose, guests)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "issssssi", $userId, $pass["full_name"], $pass["email"], $pass["phone"],
        $pass["visit_date"], $pass["slot"], $pass["purpose"], $pass["guests"]);
    mysqli_stmt_execute($stmt);
    return mysqli_insert_id($conn);
}

function updatePass(int $passId, array $pass): void
{
    $conn = getConnection();
    $sql = "UPDATE visit_passes
            SET full_name = ?, email = ?, phone = ?, visit_date = ?, slot = ?, purpose = ?, guests = ?
            WHERE pass_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssssssii", $pass["full_name"], $pass["email"], $pass["phone"],
        $pass["visit_date"], $pass["slot"], $pass["purpose"], $pass["guests"], $passId);
    mysqli_stmt_execute($stmt);
}

function deletePass(int $passId): void
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "DELETE FROM visit_passes WHERE pass_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $passId);
    mysqli_stmt_execute($stmt);
}
