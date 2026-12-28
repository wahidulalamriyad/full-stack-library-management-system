<?php
/* =====================================================================
   Section.php  -  Model for the "sections" table
   ---------------------------------------------------------------------
   A section is a part of the building: its floor, its shelves and a tip.
   The sections that hold books are also the categories of the books.
   ===================================================================== */

const FLOOR_NAMES = ["Ground floor", "1st floor", "2nd floor", "3rd floor"];

// Every section, for the Section Finder and its map
function getSections(): array
{
    $conn = getConnection();
    $sql = "SELECT section_id, section_name, floor_no, place, tip, holds_books
            FROM sections ORDER BY section_id";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

// Only the sections with books: the "Category" lists on the pages
function getBookSections(): array
{
    $conn = getConnection();
    $sql = "SELECT section_id, section_name FROM sections WHERE holds_books = 1 ORDER BY section_id";
    $result = mysqli_query($conn, $sql);
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function findSection(int $sectionId): ?array
{
    $conn = getConnection();
    $sql = "SELECT section_id, section_name, floor_no, place, tip, holds_books
            FROM sections WHERE section_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $sectionId);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

// The titles that stand in one section
function getTitlesInSection(int $sectionId): array
{
    $conn = getConnection();
    $sql = "SELECT title FROM books WHERE section_id = ? ORDER BY title";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $sectionId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $titles = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $titles[] = $row["title"];
    }
    return $titles;
}
