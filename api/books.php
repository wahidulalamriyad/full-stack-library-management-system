<?php
/* =====================================================================
   api/books.php  -  REST API for the resource "books" (Week 13)
   ---------------------------------------------------------------------
   GET     api/books.php?q=code&category=Science&stock=in   search   200
   GET     api/books.php?id=101        one book                      200, 404
   POST    api/books.php               add a book                    201, 400, 401
   PUT     api/books.php?id=101        change a book                 200, 400, 401, 404
   DELETE  api/books.php?id=101        delete a book                 204, 401, 404, 409

   Reading is public: the home page searches the catalogue without a login.
   Changing needs the API key in the header  Authorization: Bearer <key>.
   The SQL and the validation are the same functions the librarian's page
   uses, so both doors to the data follow the same rules.
   ===================================================================== */
const IS_API = true;                    // tells handleError() to answer with JSON
require_once __DIR__ . "/../config/startup.php";
require_once __DIR__ . "/../helpers/api.php";
require_once __DIR__ . "/../models/Book.php";

$bookId = (int) getValue("id");

// sendJson() and sendError() stop the script, so the cases need no "break"
switch ($_SERVER["REQUEST_METHOD"]) {
    case "GET":
        if (isset($_GET["id"])) {
            sendJson(findBookOr404($bookId));
        }
        sendJson(searchBooks(getValue("q"), getValue("category"), getValue("stock")));

    case "POST":
        requireToken();
        $book = readBookFromBody();
        $newId = addBook($book);
        addLog("Book", "Added book: " . $book["title"] . " (B-" . $newId . ")", "api");
        sendJson(findBook($newId), 201);                    // 201 Created

    case "PUT":
        requireToken();
        findBookOr404($bookId);
        $book = readBookFromBody($bookId);
        updateBook($bookId, $book);
        addLog("Book", "Updated book: " . $book["title"] . " (B-" . $bookId . ")", "api");
        sendJson(findBook($bookId));

    case "DELETE":
        requireToken();
        $book = findBookOr404($bookId);
        if (bookHasLoans($bookId)) {
            sendError("This book has loan records and cannot be deleted", 409);    // 409 Conflict
        }
        deleteBook($bookId);
        addLog("Book", "Deleted book: " . $book["title"] . " (B-" . $bookId . ")", "api");
        http_response_code(204);                            // 204 No Content: success, nothing to send
        exit;

    default:
        header("Allow: GET, POST, PUT, DELETE");
        sendError("Method not allowed", 405);
}


function findBookOr404(int $bookId): array
{
    $book = findBook($bookId);
    if ($book === null) {
        sendError("Book not found", 404);
    }
    return $book;
}

// Reads the JSON body and checks it. Wrong data is answered with 400
// before the database is touched.
function readBookFromBody(int $bookId = 0): array
{
    $data = readJsonBody();
    $book = [
        "title"          => jsonValue($data, "title"),
        "author"         => jsonValue($data, "author"),
        "section_id"     => jsonValue($data, "section_id"),
        "isbn"           => jsonValue($data, "isbn"),
        "published_year" => jsonValue($data, "published_year"),
        "copies"         => jsonValue($data, "copies"),
        "shelf"          => strtoupper(jsonValue($data, "shelf")),
    ];

    $errors = validateBook($book, $bookId);
    if (count($errors) > 0) {
        sendJson(["error" => "Some fields are not valid", "fields" => $errors], 400);
    }
    return $book;
}
