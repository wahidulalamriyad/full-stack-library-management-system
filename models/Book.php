<?php
/* =====================================================================
   Book.php  -  Model for the "books" table
   ---------------------------------------------------------------------
   Used by the librarian's pages (BookController) and by the JSON API
   (api/books.php). One model, two users: that is why it prints nothing.
   ===================================================================== */
require_once __DIR__ . "/Section.php";

// SEARCH the catalogue. An empty $category or $stock means "all".
//   $stock:  "in" = on the shelf,  "out" = all copies on loan
// "available" is worked out for every book: copies minus the open loans.
function searchBooks(string $keyword, string $category, string $stock): array
{
    $conn = getConnection();
    $like = likePattern($keyword);
    $sql = "SELECT b.book_id, b.title, b.author, b.section_id, s.section_name AS category,
                   b.isbn, b.published_year, b.copies, b.shelf,
                   b.copies - (SELECT COUNT(*) FROM loans l
                               WHERE l.book_id = b.book_id AND l.return_date IS NULL) AS available
            FROM books b
            JOIN sections s ON s.section_id = b.section_id
            WHERE (b.title LIKE ? OR b.author LIKE ? OR b.isbn LIKE ? OR CONCAT('B-', b.book_id) LIKE ?)
              AND (? = '' OR s.section_name = ?)
            HAVING (? = '' OR (? = 'in' AND available > 0) OR (? = 'out' AND available = 0))
            ORDER BY b.title";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssssssss",
        $like, $like, $like, $like, $category, $category, $stock, $stock, $stock);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
}

// One book, or null when the id does not exist
function findBook(int $bookId): ?array
{
    $conn = getConnection();
    $sql = "SELECT b.book_id, b.title, b.author, b.section_id, s.section_name AS category,
                   b.isbn, b.published_year, b.copies, b.shelf,
                   b.copies - (SELECT COUNT(*) FROM loans l
                               WHERE l.book_id = b.book_id AND l.return_date IS NULL) AS available
            FROM books b
            JOIN sections s ON s.section_id = b.section_id
            WHERE b.book_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $bookId);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

function countBooks(): int
{
    $result = mysqli_query(getConnection(), "SELECT COUNT(*) AS total FROM books");
    return mysqli_fetch_assoc($result)["total"];
}

function isIsbnTaken(string $isbn, int $exceptBookId): bool
{
    $conn = getConnection();
    $sql = "SELECT book_id FROM books WHERE isbn = ? AND book_id <> ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "si", $isbn, $exceptBookId);
    mysqli_stmt_execute($stmt);
    return mysqli_num_rows(mysqli_stmt_get_result($stmt)) > 0;
}

// $bookId is 0 for a new book
function validateBook(array $book, int $bookId = 0): array
{
    $errors = [];

    if (!isLengthBetween($book["title"], 2, 150)) {
        $errors["title"] = "Title must be 2 to 150 characters.";
    }

    if (!isLengthBetween($book["author"], 3, 100)) {
        $errors["author"] = "Author must be 3 to 100 characters.";
    }

    // The category must be a section that exists and holds books
    $section = findSection((int) $book["section_id"]);
    if ($section === null || $section["holds_books"] == 0) {
        $errors["section_id"] = "Please choose a category.";
    }

    if (!preg_match("/^\d{13}$/", $book["isbn"])) {
        $errors["isbn"] = "ISBN must be exactly 13 digits.";
    } elseif (isIsbnTaken($book["isbn"], $bookId)) {
        $errors["isbn"] = "Another book already has this ISBN.";
    }

    $thisYear = (int) date("Y");
    if (!isWholeNumber($book["published_year"], 1900, $thisYear)) {
        $errors["published_year"] = "Year must be between 1900 and " . $thisYear . ".";
    }

    if (!isWholeNumber($book["copies"], 1, 50)) {
        $errors["copies"] = "Copies must be between 1 and 50.";
    } elseif ($bookId > 0 && (int) $book["copies"] < countCopiesOnLoan($bookId)) {
        $errors["copies"] = "Cannot be less than the copies on loan (" . countCopiesOnLoan($bookId) . ").";
    }

    if (!preg_match("/^[A-Z]-\d{1,3}$/", $book["shelf"])) {
        $errors["shelf"] = "Use a capital letter, a dash and a number, e.g. A-1.";
    }

    return $errors;
}

function countCopiesOnLoan(int $bookId): int
{
    $conn = getConnection();
    $sql = "SELECT COUNT(*) AS total FROM loans WHERE book_id = ? AND return_date IS NULL";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $bookId);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))["total"];
}

// CREATE: returns the id that MySQL gave to the new book
function addBook(array $book): int
{
    $conn = getConnection();
    $sql = "INSERT INTO books (title, author, section_id, isbn, published_year, copies, shelf)
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssisiis", $book["title"], $book["author"], $book["section_id"],
        $book["isbn"], $book["published_year"], $book["copies"], $book["shelf"]);
    mysqli_stmt_execute($stmt);
    return mysqli_insert_id($conn);
}

// UPDATE
function updateBook(int $bookId, array $book): void
{
    $conn = getConnection();
    $sql = "UPDATE books
            SET title = ?, author = ?, section_id = ?, isbn = ?, published_year = ?, copies = ?, shelf = ?
            WHERE book_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssisiisi", $book["title"], $book["author"], $book["section_id"],
        $book["isbn"], $book["published_year"], $book["copies"], $book["shelf"], $bookId);
    mysqli_stmt_execute($stmt);
}

// Was this book ever borrowed? Then it must stay: the loan history and the
// fines point to it (foreign key loans.book_id).
function bookHasLoans(int $bookId): bool
{
    $conn = getConnection();
    $sql = "SELECT loan_id FROM loans WHERE book_id = ? LIMIT 1";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $bookId);
    mysqli_stmt_execute($stmt);
    return mysqli_num_rows(mysqli_stmt_get_result($stmt)) > 0;
}

// DELETE
function deleteBook(int $bookId): void
{
    $conn = getConnection();
    $sql = "DELETE FROM books WHERE book_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $bookId);
    mysqli_stmt_execute($stmt);
}
