<?php
/* home/home.php  -  The home page. From showHome(): $sections, $rules, $openNow */
require __DIR__ . "/../partials/header.php";
?>
  <!-- ============ Search the catalogue ============ -->
  <div class="hero">
    <h1>Find your next book</h1>
    <p>Search the whole catalogue in seconds, borrow with one account, and never miss a due date.</p>

    <!-- onkeyup: every key press asks the server for the matching books (AJAX, Week 12).
         onchange: also when a text was pasted with the mouse. -->
    <div class="hero-search">
      <input type="text" id="catalogueSearch" placeholder="Search by title, author or ISBN..."
             aria-label="Search the catalogue" onkeyup="loadCatalogue()" onchange="loadCatalogue()">
      <select id="catalogueCategory" aria-label="Category" onchange="loadCatalogue()">
        <option value="">All categories</option>
        <?php foreach ($sections as $section): ?>
          <option value="<?= htmlspecialchars($section["section_name"]) ?>"><?= htmlspecialchars($section["section_name"]) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <p class="hero-note">No account needed to search. <a href="#search">See the results &darr;</a></p>
  </div>

  <main class="container">
    <?php require __DIR__ . "/../partials/message.php"; ?>

    <!-- ============ Search results ============ -->
    <section id="search" class="home-section">
      <div class="section-heading">
        <h2>Our catalogue</h2>
        <p>Type in the search box above, or pick a category.</p>
      </div>
      <div class="card">
        <?php require __DIR__ . "/../partials/catalogue_table.php"; ?>
        <?php if (!isLoggedIn()): ?>
          <p class="hint table-hint">Want to borrow one?
            <a href="index.php?page=register&amp;type=Student">Create a free student account</a> or
            <a href="index.php?page=login">log in</a>.</p>
        <?php endif; ?>
      </div>
    </section>

    <!-- ============ Why BookNest ============ -->
    <div class="feature-strip">
      <div class="feature">
        <span class="feature-icon">1</span>
        <h3>One account</h3>
        <p>Register once and log in from a single page, whoever you are.</p>
      </div>
      <div class="feature">
        <span class="feature-icon"><?= $rules["loan_days"] ?></span>
        <h3><?= $rules["loan_days"] ?>-day loans</h3>
        <p>Borrow up to <?= $rules["max_books"] ?> books and renew online before the due date.</p>
      </div>
      <div class="feature">
        <span class="feature-icon">&#10003;</span>
        <h3>Reminders</h3>
        <p>See at a glance which books are due soon, colour-coded.</p>
      </div>
      <div class="feature">
        <span class="feature-icon">7</span>
        <h3>Open every day</h3>
        <p>Saturday to Thursday all day, Friday afternoon too.</p>
      </div>
    </div>

    <!-- ============ Who it's for ============ -->
    <section id="who" class="home-section">
      <div class="section-heading">
        <h2>Who is BookNest for?</h2>
        <p>Choose your type when you register. Everyone logs in from the same page.</p>
      </div>

      <div class="role-grid">
        <div class="role-card student">
          <span class="badge student">Student</span>
          <h3>Students</h3>
          <ul>
            <li>See due dates with reminders</li>
            <li>Renew a book online</li>
            <li>Request books the library should buy</li>
            <li>Track a reading goal</li>
          </ul>
          <a href="index.php?page=register&amp;type=Student" class="btn btn-success">Register as Student</a>
        </div>

        <div class="role-card visitor">
          <span class="badge visitor">Visitor</span>
          <h3>Visitors</h3>
          <ul>
            <li>Book a free reading-room pass</li>
            <li>Check if the library is open</li>
            <li>Find the right floor and shelf</li>
            <li>Work out a membership fee</li>
          </ul>
          <a href="index.php?page=register&amp;type=Visitor" class="btn btn-success">Register as Visitor</a>
        </div>

        <div class="role-card librarian">
          <span class="badge librarian">Librarian</span>
          <h3>Librarians</h3>
          <ul>
            <li>Manage the book catalogue</li>
            <li>Issue and take back books</li>
            <li>Calculate late fines</li>
            <li>See every overdue loan</li>
          </ul>
          <a href="index.php?page=register&amp;type=Librarian" class="btn btn-success">Apply as Librarian</a>
        </div>

        <div class="role-card admin">
          <span class="badge admin">Admin</span>
          <h3>Administrators</h3>
          <ul>
            <li>Approve new librarians</li>
            <li>Manage every account</li>
            <li>Set the library rules</li>
            <li>Watch reports and activity</li>
          </ul>
          <a href="index.php?page=login" class="btn">Admin Login</a>
        </div>
      </div>
    </section>

    <!-- ============ How it works ============ -->
    <section id="how" class="home-section">
      <div class="section-heading">
        <h2>How it works</h2>
        <p>Three simple steps.</p>
      </div>
      <div class="steps">
        <div class="step">
          <span class="step-number">1</span>
          <h3>Register</h3>
          <p>Open <a href="index.php?page=register">Register</a>, choose Student, Librarian or Visitor,
            and fill in the details that type needs.</p>
        </div>
        <div class="step">
          <span class="step-number">2</span>
          <h3>Log in</h3>
          <p>Use the <a href="index.php?page=login">single login page</a>. BookNest opens your own dashboard
            automatically. Librarians log in after an admin approves them.</p>
        </div>
        <div class="step">
          <span class="step-number">3</span>
          <h3>Use the library</h3>
          <p>Borrow and renew books, book a reading-room pass, or manage the collection,
            depending on your account.</p>
        </div>
      </div>
    </section>

    <!-- ============ Opening hours and Contact Us ============ -->
    <div class="row">
      <section id="hours" class="col home-section">
        <div class="card">
          <h3>Opening hours
            <?php if ($openNow): ?>
              <span class="badge green">Open now</span>
            <?php else: ?>
              <span class="badge red">Closed now</span>
            <?php endif; ?>
          </h3>
          <table class="data-table">
            <thead>
              <tr><th>Day</th><th>Hours</th></tr>
            </thead>
            <tbody>
              <?php foreach (OPENING_HOURS as $hours): ?>
                <tr>
                  <td><?= $hours["day"] ?></td>
                  <td><?= showTime($hours["open"]) ?> - <?= showTime($hours["close"]) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
          <p class="hint table-hint">The library may close early on public holidays and during university exams.</p>
        </div>
      </section>

      <section id="contact" class="col home-section">
        <div class="card">
          <h3>Contact Us</h3>
          <p><strong>AIUB Central Library</strong><br>
            American International University-Bangladesh (AIUB)</p>
          <table class="contact-table">
            <tr>
              <td>Address:</td>
              <td>408/1 (Old KA 66/1), Kuratoli, Khilkhet, Dhaka 1229, Bangladesh</td>
            </tr>
            <tr>
              <td>Phone:</td>
              <td>+88 02 841 4046-9</td>
            </tr>
            <tr>
              <td>Email:</td>
              <td><a href="mailto:info@aiub.edu">info@aiub.edu</a></td>
            </tr>
            <tr>
              <td>Website:</td>
              <td><a href="https://www.aiub.edu" target="_blank" rel="noopener">www.aiub.edu</a></td>
            </tr>
          </table>
          <p class="hint">Need help with a book or your account? Visit the library front desk on campus.</p>
        </div>
      </section>
    </div>

    <?php if (!isLoggedIn()): ?>
      <section class="home-section">
        <div class="cta-band">
          <h2>Ready to start reading?</h2>
          <p>It takes less than two minutes to create an account.</p>
          <a href="index.php?page=register" class="btn btn-light">Create an account</a>
          <a href="index.php?page=login" class="btn btn-secondary">I already have one</a>
        </div>
      </section>
    <?php endif; ?>
  </main>
<?php require __DIR__ . "/../partials/footer.php"; ?>
