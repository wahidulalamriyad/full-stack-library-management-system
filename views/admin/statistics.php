<?php
/* admin/statistics.php  -  Statistics Report.
   The numbers are empty here. js/statistics.js reads api/statistics.php and fills them in:
   every id below is the name of one value in the JSON answer. */
require __DIR__ . "/../partials/header.php";
?>
  <main class="container">
    <h1 class="page-title">Library Statistics Report</h1>
    <p class="page-subtitle">A live summary of users, books and loans. <span id="generated_at" class="hint"></span></p>

    <?php require __DIR__ . "/../partials/message.php"; ?>
    <div class="message error hidden" id="reportError"></div>

    <div class="stats-grid">
      <div class="stat-card"><div class="stat-number" id="users">-</div><div class="stat-label">Total users</div></div>
      <div class="stat-card"><div class="stat-number" id="active_users">-</div><div class="stat-label">Active accounts</div></div>
      <div class="stat-card"><div class="stat-number" id="pending">-</div><div class="stat-label">Accounts to approve</div></div>
      <div class="stat-card"><div class="stat-number" id="requests">-</div><div class="stat-label">Book requests to answer</div></div>
      <div class="stat-card"><div class="stat-number" id="titles">-</div><div class="stat-label">Book titles</div></div>
      <div class="stat-card"><div class="stat-number" id="copies">-</div><div class="stat-label">Book copies</div></div>
      <div class="stat-card"><div class="stat-number" id="on_loan">-</div><div class="stat-label">Books on loan now</div></div>
      <div class="stat-card"><div class="stat-number" id="overdue">-</div><div class="stat-label">Overdue loans</div></div>
      <div class="stat-card"><div class="stat-number" id="fines">-</div><div class="stat-label">Fines collected (Tk)</div></div>
      <div class="stat-card"><div class="stat-number" id="usage">-</div><div class="stat-label">Copies in use (%)</div></div>
    </div>

    <div class="row">
      <div class="col">
        <div class="card">
          <h3>Users by role</h3>
          <div id="roleChart"></div>
        </div>
      </div>
      <div class="col">
        <div class="card">
          <h3>Book copies by category</h3>
          <div id="categoryChart"></div>
        </div>
      </div>
    </div>

    <button type="button" class="btn" onclick="loadStatistics()">Refresh report</button>
  </main>
<?php require __DIR__ . "/../partials/footer.php"; ?>
