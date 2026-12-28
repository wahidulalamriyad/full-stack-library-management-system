/* =====================================================================
   catalogue.js  -  Live search of the catalogue
   ---------------------------------------------------------------------
   Used on the home page and on the catalogue page of students and
   visitors. Every key press sends a request to api/books.php (Week 12).
   ===================================================================== */
function loadCatalogue() {
  // encodeURIComponent() makes characters such as & and # safe inside a URL
  const url = "api/books.php?q=" + encodeURIComponent(fieldValue("catalogueSearch")) +
              "&category=" + encodeURIComponent(fieldValue("catalogueCategory"));
  loadList(url, showCatalogue, "catalogueCount");
}

function showCatalogue(books) {
  const tbody = document.getElementById("catalogueBody");
  tbody.innerHTML = "";                                 // remove the old rows

  for (const book of books) {
    const row = document.createElement("tr");
    addCell(row, book.title);
    addCell(row, book.author);
    addCell(row, book.category);
    addCell(row, book.published_year);
    addCell(row, book.shelf);

    const status = addCell(row, "");
    if (book.available > 0) {
      addBadge(status, book.available + " on the shelf", "green");
    } else {
      addBadge(status, "All on loan", "red");
    }
    tbody.appendChild(row);
  }

  if (books.length === 0) {
    showEmptyRow(tbody, 6, "No books found. Try another word or category.");
  }
  setText("catalogueCount", plural(books.length, "book") + " found");
}

loadCatalogue();          // show every book when the page opens
