<?php
/* =====================================================================
   Rule.php  -  Model for the "library_rules" table (always one row)
   ===================================================================== */

const DEFAULT_RULES = [
    "fine_per_day" => 5,       // Taka for each late day
    "loan_days"    => 14,      // a book is lent for 14 days
    "max_books"    => 3,       // books a student can hold at once
    "renew_days"   => 7,       // days added by one renewal
    "max_renewals" => 1,       // renewals of one loan
];

// The smallest and largest value of each rule
const RULE_LIMITS = [
    "fine_per_day" => [0, 100],
    "loan_days"    => [1, 60],
    "max_books"    => [1, 10],
    "renew_days"   => [1, 30],
    "max_renewals" => [0, 5],
];

function getRules(): array
{
    $conn = getConnection();
    $sql = "SELECT fine_per_day, loan_days, max_books, renew_days, max_renewals
            FROM library_rules WHERE rule_id = 1";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_assoc($result) ?? DEFAULT_RULES;
}

function validateRules(array $rules): array
{
    $errors = [];
    foreach (RULE_LIMITS as $name => $limits) {
        $min = $limits[0];
        $max = $limits[1];
        if (!isWholeNumber($rules[$name], $min, $max)) {
            $errors[$name] = "Enter a whole number from " . $min . " to " . $max . ".";
        }
    }
    return $errors;
}

function saveRules(array $rules): void
{
    $conn = getConnection();
    $sql = "UPDATE library_rules
            SET fine_per_day = ?, loan_days = ?, max_books = ?, renew_days = ?, max_renewals = ?
            WHERE rule_id = 1";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "iiiii", $rules["fine_per_day"], $rules["loan_days"],
        $rules["max_books"], $rules["renew_days"], $rules["max_renewals"]);
    mysqli_stmt_execute($stmt);
}
