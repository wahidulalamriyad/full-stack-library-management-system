/* =====================================================================
   books.js  -  Manage Books (librarian)
   ===================================================================== */

/* ---------- READ + SEARCH ---------- */
function loadBooks() {
  const url = "api/books.php?q=" + encodeURIComponent(fieldValue("search")) +
              "&category=" + encodeURIComponent(fieldValue("categoryFilter")) +
              "&stock=" + fieldValue("stockFilter");
  loadList(url, showBooks, "bookCount");
}

function showBooks(books) {
  const tbody = document.getElementById("bookTableBody");
  tbody.innerHTML = "";

  for (const book of books) {
    const row = document.createElement("tr");
    addCell(row, "B-" + book.book_id);

    const title = addCell(row, book.title);
    addHint(title, book.author);

    addCell(row, book.category);

    const isbn = addCell(row, book.isbn);
    addHint(isbn, book.published_year);

    const stock = addCell(row, "");
    addBadge(stock, book.available + " / " + book.copies, book.available > 0 ? "green" : "red");

    addCell(row, book.shelf);

    const actions = addCell(row, "");
    addEditLink(actions, "index.php?page=books&edit=" + book.book_id);
    addButton(actions, "Delete", "btn-danger", function () {
      openDeleteDialog(book.book_id, book.title + " (B-" + book.book_id + ")", "Delete this book?");
    });
    tbody.appendChild(row);
  }

  if (books.length === 0) {
    showEmptyRow(tbody, 7, "No books found.");
  }
  setText("bookCount", plural(books.length, "book") + " found");
}


/* ---------- CREATE + UPDATE: check the form ---------- */
function validateBook() {
  clearErrors(["title", "author", "section_id", "isbn", "published_year", "copies", "shelf"]);
  let isValid = true;

  if (!isLengthBetween(fieldValue("title"), 2, 150)) {
    showError("title", "Title must be 2 to 150 characters.");
    isValid = false;
  }

  if (!isLengthBetween(fieldValue("author"), 3, 100)) {
    showError("author", "Author must be 3 to 100 characters.");
    isValid = false;
  }

  if (fieldValue("section_id") === "") {
    showError("section_id", "Please choose a category.");
    isValid = false;
  }

  if (!/^\d{13}$/.test(fieldValue("isbn"))) {
    showError("isbn", "ISBN must be exactly 13 digits.");
    isValid = false;
  }

  const thisYear = new Date().getFullYear();
  if (!isWholeNumber(fieldValue("published_year"), 1900, thisYear)) {
    showError("published_year", "Year must be between 1900 and " + thisYear + ".");
    isValid = false;
  }

  if (!isWholeNumber(fieldValue("copies"), 1, 50)) {
    showError("copies", "Copies must be between 1 and 50.");
    isValid = false;
  }

  if (!/^[A-Z]-\d{1,3}$/.test(fieldValue("shelf").toUpperCase())) {
    showError("shelf", "Use a letter, a dash and a number, e.g. A-1.");
    isValid = false;
  }

  return isValid;
}

loadBooks();
