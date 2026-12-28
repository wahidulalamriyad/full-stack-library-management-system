<?php
/* home/catalogue.php  -  Search the catalogue (students and visitors, read only).
   From showCatalogue(): $sections */
require __DIR__ . "/../partials/header.php";
?>
  <main class="container">
    <h1 class="page-title">Search the Catalogue</h1>
    <?php if ($_SESSION["role"] === "Student"): ?>
      <p class="page-subtitle">Find a book and see whether it is on the shelf. A librarian lends it to you at the front desk.</p>
    <?php else: ?>
      <p class="page-subtitle">See what the library has. Become a member to borrow books.</p>
    <?php endif; ?>

    <div class="card">
      <div class="search-bar">
        <input type="text" id="catalogueSearch" placeholder="Search by title, author or ISBN..."
               aria-label="Search the catalogue" onkeyup="loadCatalogue()" onchange="loadCatalogue()">
        <select id="catalogueCategory" aria-label="Category" onchange="loadCatalogue()">
          <option value="">All categories</option>
          <?php foreach ($sections as $section): ?>
            <option value="<?= htmlspecialchars($section["section_name"]) ?>"><?= htmlspecialchars($section["section_name"]) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <?php require __DIR__ . "/../partials/catalogue_table.php"; ?>
    </div>
  </main>
<?php require __DIR__ . "/../partials/footer.php"; ?>
