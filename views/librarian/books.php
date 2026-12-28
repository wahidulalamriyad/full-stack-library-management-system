<?php
/* librarian/books.php  -  Manage Books. From manageBooks(): $editId, $book, $errors, $sections
   Left: one form for Create and Update. Right: the table, filled by js/books.js. */
require __DIR__ . "/../partials/header.php";
?>
  <main class="container">
    <h1 class="page-title">Manage Books</h1>
    <p class="page-subtitle">Add new books, edit their details, remove them, and search the catalogue.</p>

    <?php require __DIR__ . "/../partials/message.php"; ?>

    <div class="row">
      <!-- ============ CREATE / UPDATE ============ -->
      <div class="col">
        <div class="card">
          <?php if ($editId > 0): ?>
            <h3>Edit Book B-<?= $editId ?></h3>
          <?php else: ?>
            <h3>Add New Book</h3>
          <?php endif; ?>

          <!-- edit=0 adds a new book, edit=101 changes book 101 -->
          <form action="index.php?page=books&amp;edit=<?= $editId ?>" method="post" onsubmit="return validateBook()" novalidate>
            <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
            <fieldset>
              <legend>Book details</legend>
              <table class="form-table">
                <tr>
                  <td><label for="title">Title: *</label></td>
                  <td>
                    <input type="text" id="title" name="title" placeholder="Book title"
                           value="<?= htmlspecialchars($book["title"]) ?>">
                    <span class="error" id="titleError"><?= $errors["title"] ?? "" ?></span>
                  </td>
                </tr>
                <tr>
                  <td><label for="author">Author: *</label></td>
                  <td>
                    <input type="text" id="author" name="author" placeholder="Author name"
                           value="<?= htmlspecialchars($book["author"]) ?>">
                    <span class="error" id="authorError"><?= $errors["author"] ?? "" ?></span>
                  </td>
                </tr>
                <tr>
                  <td><label for="section_id">Category: *</label></td>
                  <td>
                    <select id="section_id" name="section_id">
                      <option value="">-- Select Category --</option>
                      <?php foreach ($sections as $section): ?>
                        <option value="<?= $section["section_id"] ?>"<?php if ($book["section_id"] == $section["section_id"]) echo " selected"; ?>><?= htmlspecialchars($section["section_name"]) ?></option>
                      <?php endforeach; ?>
                    </select>
                    <span class="error" id="section_idError"><?= $errors["section_id"] ?? "" ?></span>
                  </td>
                </tr>
                <tr>
                  <td><label for="isbn">ISBN: *</label></td>
                  <td>
                    <input type="text" id="isbn" name="isbn" placeholder="13 digits"
                           value="<?= htmlspecialchars($book["isbn"]) ?>">
                    <span class="error" id="isbnError"><?= $errors["isbn"] ?? "" ?></span>
                  </td>
                </tr>
                <tr>
                  <td><label for="published_year">Year: *</label></td>
                  <td>
                    <input type="number" id="published_year" name="published_year" placeholder="e.g. 2020"
                           min="1900" max="<?= date("Y") ?>" value="<?= htmlspecialchars($book["published_year"]) ?>">
                    <span class="error" id="published_yearError"><?= $errors["published_year"] ?? "" ?></span>
                  </td>
                </tr>
                <tr>
                  <td><label for="copies">Copies: *</label></td>
                  <td>
                    <input type="number" id="copies" name="copies" min="1" max="50" placeholder="1 - 50"
                           value="<?= htmlspecialchars($book["copies"]) ?>">
                    <span class="error" id="copiesError"><?= $errors["copies"] ?? "" ?></span>
                  </td>
                </tr>
                <tr>
                  <td><label for="shelf">Shelf: *</label></td>
                  <td>
                    <input type="text" id="shelf" name="shelf" placeholder="e.g. A-1"
                           value="<?= htmlspecialchars($book["shelf"]) ?>">
                    <span class="error" id="shelfError"><?= $errors["shelf"] ?? "" ?></span>
                  </td>
                </tr>
              </table>
            </fieldset>
            <input type="submit" class="btn" value="<?= $editId > 0 ? "Save Changes" : "Add Book" ?>">
            <a href="index.php?page=books" class="btn btn-secondary">Cancel</a>
          </form>
        </div>
      </div>

      <!-- ============ READ + SEARCH ============ -->
      <div class="col-wide">
        <div class="card">
          <h3>Book Catalogue</h3>
          <div class="search-bar">
            <input type="text" id="search" placeholder="Search by title, author, ISBN or id..."
                   aria-label="Search books" onkeyup="loadBooks()" onchange="loadBooks()">
            <select id="categoryFilter" aria-label="Category" onchange="loadBooks()">
              <option value="">All categories</option>
              <?php foreach ($sections as $section): ?>
                <option value="<?= htmlspecialchars($section["section_name"]) ?>"><?= htmlspecialchars($section["section_name"]) ?></option>
              <?php endforeach; ?>
            </select>
            <select id="stockFilter" aria-label="Stock" onchange="loadBooks()">
              <option value="">Any stock</option>
              <option value="in">On the shelf</option>
              <option value="out">All copies on loan</option>
            </select>
          </div>
          <p class="result-count" id="bookCount">Loading the books...</p>
          <div class="table-wrapper">
            <table class="data-table">
              <thead>
                <tr><th>ID</th><th>Book</th><th>Category</th><th>ISBN / Year</th><th>Available</th><th>Shelf</th><th>Actions</th></tr>
              </thead>
              <tbody id="bookTableBody"></tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </main>

<?php require __DIR__ . "/../partials/delete_dialog.php"; ?>
<?php require __DIR__ . "/../partials/footer.php"; ?>
