<?php
/* partials/catalogue_table.php  -  The result table of the catalogue search.
   The <tbody> is empty: js/catalogue.js fills it with the answer of api/books.php (Week 12).
   scroll-table: a long list scrolls inside the box, so the page itself stays short. */
?>
  <p class="result-count" id="catalogueCount">Loading the catalogue...</p>
  <div class="table-wrapper scroll-table">
    <table class="data-table">
      <thead>
        <tr><th>Title</th><th>Author</th><th>Category</th><th>Year</th><th>Shelf</th><th>Status</th></tr>
      </thead>
      <tbody id="catalogueBody"></tbody>
    </table>
  </div>
