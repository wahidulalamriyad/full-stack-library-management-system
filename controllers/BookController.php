<?php
/* =====================================================================
   BookController.php  -  Manage Books (librarian): create, read, update,
                          delete and search the catalogue
   ---------------------------------------------------------------------
   index.php?page=books             the list and an empty "Add" form
   index.php?page=books&edit=101    the same page with book 101 in the form
   The table and its live search are filled by js/books.js + api/books.php.
   ===================================================================== */
require_once __DIR__ . "/../models/Book.php";

function manageBooks(): void
{
    requireRole("Librarian");

    $editId = (int) getValue("edit");           // 0 = the form adds a new book
    $book = emptyBook();
    $errors = [];

    if ($editId > 0) {
        $book = findBook($editId);
        if ($book === null) {
            showErrorPage(404, "Book not found", "There is no book with the id B-" . $editId . ".");
        }
    }

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        // The Delete button of the table sends only an id
        if (isset($_POST["delete_id"])) {
            removeBook((int) postValue("delete_id"));
        }

        // Otherwise the Add / Edit form was sent
        $book = readBookForm();
        $errors = validateBook($book, $editId);
        if (count($errors) === 0) {
            saveBook($editId, $book);
        }
    }

    $sections = getBookSections();

    $title = "Manage Books";
    $scripts = ["books.js"];
    require __DIR__ . "/../views/librarian/books.php";
}

function emptyBook(): array
{
    return [
        "title" => "", "author" => "", "section_id" => "", "isbn" => "",
        "published_year" => "", "copies" => "", "shelf" => "",
    ];
}

function readBookForm(): array
{
    return [
        "title"          => postValue("title"),
        "author"         => postValue("author"),
        "section_id"     => postValue("section_id"),
        "isbn"           => postValue("isbn"),
        "published_year" => postValue("published_year"),
        "copies"         => postValue("copies"),
        "shelf"          => strtoupper(postValue("shelf")),
    ];
}

function saveBook(int $editId, array $book): void
{
    if ($editId === 0) {
        $newId = addBook($book);
        addLog("Book", "Added book: " . $book["title"] . " (B-" . $newId . ")");
        setMessage("“" . $book["title"] . "” was added with the id B-" . $newId . ".");
    } else {
        updateBook($editId, $book);
        addLog("Book", "Updated book: " . $book["title"] . " (B-" . $editId . ")");
        setMessage("“" . $book["title"] . "” was updated.");
    }
    redirect("books");
}

function removeBook(int $bookId): void
{
    $book = findBook($bookId);

    if ($book === null) {
        setMessage("This book does not exist any more.", "error");
    } elseif (countCopiesOnLoan($bookId) > 0) {
        setMessage("“" . $book["title"] . "” cannot be deleted: some copies are still on loan.", "error");
    } elseif (bookHasLoans($bookId)) {
        setMessage("“" . $book["title"] . "” cannot be deleted: it is part of the loan history.", "error");
    } else {
        deleteBook($bookId);
        addLog("Book", "Deleted book: " . $book["title"] . " (B-" . $bookId . ")");
        setMessage("“" . $book["title"] . "” was deleted.", "info");
    }
    redirect("books");
}
