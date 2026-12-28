<?php
/* =====================================================================
   Visitor.php  -  Model for the "visitors" table
   ===================================================================== */

const OCCUPATIONS = ["Student (other institution)", "Teacher", "Researcher", "Professional", "Other"];
const INTERESTS = ["Reading", "Research", "Events"];

function findVisitor(int $userId): ?array
{
    $conn = getConnection();
    $sql = "SELECT nid, occupation, organization, address, interests
            FROM visitors WHERE user_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $userId);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

function validateVisitor(array $visitor, int $userId = 0): array
{
    $errors = [];

    // A Bangladeshi National ID has 10, 13 or 17 digits
    if (!preg_match("/^(\d{10}|\d{13}|\d{17})$/", $visitor["nid"])) {
        $errors["nid"] = "NID must be 10, 13 or 17 digits.";
    } elseif (isTaken("nid", $visitor["nid"], $userId)) {
        $errors["nid"] = "This NID is already registered.";
    }

    if (!in_array($visitor["occupation"], OCCUPATIONS, true)) {
        $errors["occupation"] = "Please select an occupation.";
    }

    if (!isLengthBetween($visitor["organization"], 0, 100)) {
        $errors["organization"] = "Organization must be 100 characters or less.";
    }

    if (!isLengthBetween($visitor["address"], 10, 200)) {
        $errors["address"] = "Please write the full address (10 to 200 characters).";
    }

    return $errors;
}

function addVisitor(int $userId, array $visitor): void
{
    $conn = getConnection();
    $sql = "INSERT INTO visitors (user_id, nid, occupation, organization, address, interests)
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "isssss", $userId, $visitor["nid"], $visitor["occupation"],
        $visitor["organization"], $visitor["address"], $visitor["interests"]);
    mysqli_stmt_execute($stmt);
}

function updateVisitor(int $userId, array $visitor): void
{
    $conn = getConnection();
    $sql = "UPDATE visitors SET nid = ?, occupation = ?, organization = ?, address = ?, interests = ?
            WHERE user_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssssi", $visitor["nid"], $visitor["occupation"],
        $visitor["organization"], $visitor["address"], $visitor["interests"], $userId);
    mysqli_stmt_execute($stmt);
}
