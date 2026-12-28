# BookNest: Library Management System

A library website for a university, made for CSC 3215 Web Technologies with HTML, CSS, JavaScript,
procedural PHP and MySQL. Admins, librarians, students and visitors share one registration page and
one login page. After the login, each of them sees their own pages.

There is no framework and nothing to install besides XAMPP. The code uses what the lecture slides of
Week 01 to Week 13 teach.

![The home page](docs/screenshots/01-home.png)

| Read this | To find |
|---|---|
| This file | Setup, demo accounts, features, structure, CO3 and CO4 map, API, security |
| [docs/code-guide.md](docs/code-guide.md) | Which files make up each page, which slide explains what, viva questions with answers |
| [docs/er-diagram.png](docs/er-diagram.png) | The database: 13 tables and 10 foreign keys |
| [docs/screenshots/](docs/screenshots/) | Pictures of the main pages and forms |

## 1. Run it on your computer

You need XAMPP with PHP 8 (for example XAMPP 8.2). The project was tested on Apache 2.4 with PHP 8.3,
MariaDB 10.11 and MySQL 8.0.

1. Copy the folder `library-management-system` into the `htdocs` folder of XAMPP
   (`C:\xampp\htdocs` on Windows, `/Applications/XAMPP/htdocs` on a Mac).
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`, choose the **Import** tab, choose the file
   `database/booknest.sql` and press **Import**. This creates the database `booknest` with sample data.
4. Open `http://localhost/library-management-system/`.

The settings are in `config/config.php`. They fit a new XAMPP: user `root` with an empty password.

Import `database/booknest.sql` again whenever you want the sample data back. Its dates are counted
from today, so there are always some books that are due soon and some that are late.

## 2. Demo accounts

| Role | Username | Password | What you can see with it |
|---|---|---|---|
| Admin | `admin` | `admin1234` | One librarian is waiting for approval |
| Librarian | `librarian` | `library123` | Overdue loans and unanswered book requests |
| Student | `student` | `student123` | One book is late, others are due later |
| Visitor | `visitor` | `visitor123` | One visit in the past and one coming up |
| Librarian | `jamal` | `jamal1234` | Status *Pending*: the login is refused until an admin approves it |
| Student | `tanvir` | `tanvir123` | Status *Blocked*: the login is refused |

The "Use" buttons on the login page fill in the first five. Set `SHOW_DEMO_ACCOUNTS` to `false` in
`config/config.php` to hide them.

## 3. What each user can do

Every user can create, read, update, delete and search one kind of record, and has three features
that no other user has.

| User | Create, read, update, delete, search | Unique feature 1 | Unique feature 2 | Unique feature 3 |
|---|---|---|---|---|
| **Admin** | User accounts of all roles. New admins are added here, and new librarians are approved here. | **Statistics Report:** ten totals and two bar charts, refreshed without reloading | **Library Rules:** fine per day, loan days, book limit and renewals, used by the whole site at once | **Activity Log:** a notice board of everything that happened, with filters |
| **Librarian** | Books. A book with loan records cannot be deleted. | **Issue Book:** checks the stock and the student's limit, and works out the due date | **Return & Fine:** late days × fine per day, plus a damage charge | **Overdue Report:** late loans with their fines, and a button that reminds the student |
| **Student** | Own book requests, as long as they are *Pending* | **Due-Date Reminders:** green, orange and red cards, and the borrowing history | **Renew Book:** more days, if the rules allow it | **Reading Goal:** a progress bar that counts library books and other books |
| **Visitor** | Own reading-room passes. A time slot holds at most 10 people. | **Membership Fees:** plan × months, with discounts | **Opening Hours:** is the library open at this day and time? | **Section Finder:** subject to floor and shelf, marked on a map of the building |

Everybody can search the catalogue, and every logged-in user can change their own contact details and
password under **My Profile** (click the name at the top right). Librarians also answer the book
requests of the students.

New students and visitors can log in directly after the registration. New librarians wait until an
admin approves them.

## 4. How the code is organised

```
library-management-system/
├── index.php         The only entry point: index.php?page=NAME calls one controller function
├── config/           Settings, the MySQL connection, and what runs first on every request
├── controllers/      Read the request, ask the models, choose the view. No SQL, no HTML
├── models/           All SQL and the validation rules. No HTML
├── views/            The HTML pages. No SQL
├── helpers/          Small functions: validation, session, dates, menus, JSON answers
├── api/              Files that answer with JSON for JavaScript and other programs
├── css/style.css     One style sheet for all pages
├── js/               common.js for all pages, and one script for each page that needs one
├── images/           The icon of the browser tab
├── database/         booknest.sql (tables and sample data), create_user.sql (optional)
├── logs/             error.log is written here when something fails
└── docs/             Code guide, ER diagram, screenshots
```

It is the MVC layout of Week 08, written with functions instead of classes. The MySQL code uses the
procedural style of MySQLi everywhere (`mysqli_prepare`, `mysqli_stmt_bind_param`,
`mysqli_stmt_execute`).

**Example: a librarian adds a book**

1. The browser sends the form to `index.php?page=books&edit=0`.
   Before that, `validateBook()` in `js/books.js` has checked the fields.
2. `index.php` compares the CSRF token and calls `manageBooks()` in `controllers/BookController.php`.
3. `manageBooks()` lets only librarians in, reads the form and calls `validateBook()` in
   `models/Book.php`. If something is wrong, the view shows the form again with the messages
   and with everything the user typed.
4. If all is right, `addBook()` in `models/Book.php` runs the `INSERT` with a prepared statement.
5. The controller writes a line in the activity log, keeps the message "… was added" in the session
   and redirects to `index.php?page=books`.
6. `views/librarian/books.php` prints the page. `js/books.js` then asks `api/books.php` for the books
   and builds the table.

**To add a new page:** add a `case` in `index.php`, a function in a controller, the SQL in a model and
the HTML in a view. Then add the page to the menu in `helpers/navigation.php`.

## 5. Where to find each CO3 and CO4 criterion

### CO3: Project Prototype Part 1 (Midterm)

| Component | Where to look |
|---|---|
| Pages & Forms (HTML) | 22 pages in `views/`. The richest form is `views/auth/register.php`: fieldsets, labels, text, email, tel, number, date, password, radio, checkbox, select and textarea. |
| UI Design (CSS) | `css/style.css`: colours, cards, fixed menu, tables, badges, pop-up, notice board, and `@media` rules for phones |
| Code Structure (HTML/CSS/JS separation) | One external style sheet and external scripts. The views contain no `style="…"` and no `<script>` blocks with code. |
| JS Form Validation | Every form has `onsubmit="return validate…()"`. The shared checks are in `js/common.js`, the longest form is in `js/register.js`. Messages appear in red beside the field. |
| DOM Manipulation | Tables built with `createElement` (`js/books.js`), fields that change with the type of user (`js/user_fields.js`), bar charts (`js/statistics.js`), building map (`js/finder.js`), pop-up (`js/common.js`) |
| VIVA (Code Explanation) | [docs/code-guide.md](docs/code-guide.md) |

### CO4: Project Prototype Part 2 (Final Term)

| Component | Where to look |
|---|---|
| PHP Validation & MVC | `helpers/validation.php` and the `validate…()` functions in `models/`. `index.php` → `controllers/` → `models/` → `views/`. |
| MySQL & Auth (Session/Cookie) | `database/booknest.sql`, `config/db.php`, `helpers/session.php`, `controllers/AuthController.php`. The session keeps the login. A cookie remembers only the username for 30 days. |
| Git Contribution & Deadlines | Each group shows this with its own repository. Section 8 suggests a way to work. |
| AJAX/JSON & API | Live search on six pages with `fetch()` (`getJson()` in `js/common.js`), username check with `XMLHttpRequest` (`js/register.js`), JSON files in `api/` |
| Basic Web Security | Section 7 |
| VIVA (Code Explanation) | [docs/code-guide.md](docs/code-guide.md) |

For the project details of the two sheets: the pictures in `docs/screenshots/` show the home page, a
form with JavaScript validation and the pages of each role. `docs/er-diagram.png` is the ER diagram.
In phpMyAdmin, open the database `booknest` and choose **Designer** to see the same tables and
relations live.

## 6. The API

| Address | Method | Who may use it | Answer |
|---|---|---|---|
| `api/books.php?q=code&category=Science&stock=in` | GET | everyone | Books that match |
| `api/books.php?id=101` | GET | everyone | One book, or 404 |
| `api/books.php` | POST | API key | 201 and the new book, 400 with the wrong fields, 401 without a key |
| `api/books.php?id=101` | PUT | API key | 200 and the changed book, 400, 401, 404 |
| `api/books.php?id=101` | DELETE | API key | 204, 401, 404, or 409 when the book has loan records |
| `api/usernames.php?username=rahim` | GET | everyone | `{"username":"rahim","available":true}` |
| `api/users.php?q=&role=&status=` | GET | admin | Accounts, never the password hash |
| `api/statistics.php` | GET | admin | The numbers of the report |
| `api/requests.php` and `?id=103` | GET | student (own), librarian (one by id) | Book requests, 403 for the request of someone else |
| `api/passes.php?q=&date=` | GET | visitor (own) | Visit passes |
| `api/slots.php?date=2027-01-05` | GET | visitor | Places left in each time slot |
| `api/sections.php?id=1` | GET | visitor | Floor, shelves and books of a section |
| `api/reminders.php` | POST | librarian | 201 when the reminder is saved |

Try it with curl (on Windows in Git Bash) or with Postman. `YOUR_API_KEY` is the value of `API_KEY` in
`config/config.php`.

```bash
# Read: no key needed
curl "http://localhost/library-management-system/api/books.php?q=code"

# Add a book
curl -i -X POST "http://localhost/library-management-system/api/books.php" \
  -H "Authorization: Bearer YOUR_API_KEY" \
  -H "Content-Type: application/json" \
  -d '{"title":"Learning PHP","author":"Robin Nixon","section_id":1,"isbn":"9781492093824","published_year":2021,"copies":2,"shelf":"A-6"}'

# Delete a book that has loan records: the answer is 409 Conflict
curl -i -X DELETE "http://localhost/library-management-system/api/books.php?id=101" \
  -H "Authorization: Bearer YOUR_API_KEY"
```

## 7. Security

| Attack or mistake | Defence in this project | File |
|---|---|---|
| SQL injection | Prepared statements for every value that comes from outside | `models/` |
| XSS | `htmlspecialchars()` in PHP, `textContent` in JavaScript | `views/`, `js/common.js` |
| CSRF | A secret token in every POST form, compared in one place, and a `SameSite` cookie | `index.php`, `helpers/session.php` |
| Stolen passwords | `password_hash()` and `password_verify()` | `models/User.php`, `models/LoginAttempt.php` |
| Guessing passwords | 5 wrong tries pause the login for 5 minutes | `models/LoginAttempt.php` |
| Session fixation | `session_regenerate_id(true)` after the login | `helpers/session.php` |
| Stealing the session cookie | `HttpOnly`, and `Secure` as soon as the site uses HTTPS | `helpers/session.php` |
| Opening a page of another role | `requireRole()` or `requireLogin()` is the first line of every protected page. The API answers 401 or 403. | `controllers/`, `helpers/api.php` |
| Changing the id in the address | The owner is always the user id in the session, never an id from the form | `controllers/RequestController.php`, `controllers/PassController.php` |
| Switching off JavaScript | PHP checks every rule again | `models/` |
| Error messages with details | Visitors see a short message. The details go to `logs/error.log`. | `config/startup.php` |
| Opening code or database files | Apache answers 404 for these folders | `.htaccess` |

Before the site goes on a real server: use HTTPS, write a new API key, set `SHOW_DEMO_ACCOUNTS` to
`false`, delete the sample users, and use a MySQL account with fewer rights
(`database/create_user.sql`).

## 8. Working as a group with GitHub

1. The leader creates the repository, adds the members and pushes the first version.
2. `config/config.php` holds the password and the API key, so `.gitignore` keeps it out of the
   repository. Every member copies `config/config.example.php`, names the copy `config.php` and
   writes their own values into it.
3. Split the work by type of user or by feature, so that every member writes HTML, CSS, JavaScript,
   PHP and SQL and can explain all of it in the viva.
4. Every member works on their own branch, commits small finished steps with clear messages, and opens
   a pull request. Another member reads it before it is merged.
5. For the CO4 sheet, take the screenshots from the repository page: **Commits** or
   **Insights > Contributors**, and one pull request or issue of your own.

## 9. When something does not work

| You see | Do this |
|---|---|
| "Something went wrong" on every page | Is MySQL running in XAMPP? Was `database/booknest.sql` imported? Do the four values in `config/config.php` fit? |
| You want to see the exact error | Read the last line of `logs/error.log`, or set `SHOW_ERRORS` to `true` while you develop |
| `Failed opening required …/config.php` | The project came from GitHub: copy `config/config.example.php` to `config/config.php` |
| The browser shows PHP code or offers a download | Open the site through `http://localhost/…` and not by double-clicking the file |
| `logs/error.log` stays empty on a Mac or on Linux | Apache may not write there: `chmod 777 logs` on your own computer |
| "Too many wrong passwords" | Wait 5 minutes, or import `database/booknest.sql` again |
| Changes in CSS or JavaScript do not appear | Reload with Ctrl + F5 (Cmd + Shift + R on a Mac) |

## 10. What changed from the frontend version

| Frontend version | This version |
|---|---|
| Seven `.html` files, one dashboard per role with hidden sections | One `index.php` and a separate page for each feature |
| Arrays in `js/data.js`, lost on every reload | 13 MySQL tables |
| Login checked in JavaScript | Login checked in PHP, with a session |
| Search in an array | Live search: JavaScript asks PHP, PHP asks MySQL |
| The reminder was an `alert()` | The reminder is saved, and the student sees it |
| No page for the librarian to answer book requests | **Student Requests** |
| No way to change your own details | **My Profile** |
