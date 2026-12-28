# BookNest code guide

For reading the code and preparing for the viva. Setup, features and the CO3 and CO4 map are in the
[README](../README.md).

1. [Which files make up each page](#1-which-files-make-up-each-page)
2. [Which slide explains what](#2-which-slide-explains-what)
3. [What goes further than the slides](#3-what-goes-further-than-the-slides)
4. [Viva questions with short answers](#4-viva-questions-with-short-answers)

## 1. Which files make up each page

The address is always `index.php?page=NAME`. "API" means that JavaScript gets the data from that file.

### Everyone

| Page | Controller function | Model functions | View | JavaScript and API |
|---|---|---|---|---|
| `home` | `showHome()` in HomeController | `getBookSections()`, `getRules()`, `isOpenNow()` | home/home.php | catalogue.js, api/books.php |
| `login` | `login()`, `tryLogin()` in AuthController | `findUserByLogin()`, `checkLogin()` | auth/login.php | login.js |
| `register` | `register()` in AuthController | `validateUser()`, `validateDetails()`, `addUser()` | auth/register.php and three files in partials/ | user_fields.js, register.js, api/usernames.php |
| `logout` | `logout()` in AuthController | none | none, it redirects | none |
| `profile` | `myProfile()` in ProfileController | `updateUser()`, `changePassword()` | auth/profile.php | profile.js |

### Admin

| Page | Controller function | Model functions | View | JavaScript and API |
|---|---|---|---|---|
| `statistics` | `showStatistics()` in AdminController | `getStatistics()` | admin/statistics.php | statistics.js, api/statistics.php |
| `users` | `manageUsers()` in UserController | `searchUsers()`, `addUser()`, `updateUser()`, `setUserStatus()`, `deleteUser()` | admin/users.php | user_fields.js, users.js, api/users.php |
| `rules` | `libraryRules()` in AdminController | `getRules()`, `validateRules()`, `saveRules()` | admin/rules.php | rules.js |
| `log` | `activityLog()` in AdminController | `getLog()`, `clearLog()` | admin/log.php | none |

### Librarian

| Page | Controller function | Model functions | View | JavaScript and API |
|---|---|---|---|---|
| `books` | `manageBooks()` in BookController | `searchBooks()`, `validateBook()`, `addBook()`, `updateBook()`, `deleteBook()` | librarian/books.php | books.js, api/books.php |
| `issue` | `issueBook()` in LoanController | `getActiveStudents()`, `validateLoan()`, `addLoan()` | librarian/issue.php | issue.js |
| `return` | `returnBook()` in LoanController | `validateReturn()`, `calculateFine()`, `closeLoan()` | librarian/return.php | return.js |
| `overdue` | `showOverdue()` in LoanController | `getOverdueLoans()`, `markReminded()` | librarian/overdue.php | overdue.js, api/reminders.php |
| `answers` | `answerRequests()` in RequestController | `getAllRequests()`, `answerRequest()` | librarian/answers.php | none |

### Student

| Page | Controller function | Model functions | View | JavaScript and API |
|---|---|---|---|---|
| `reminders` | `showReminders()` in StudentController | `getOpenLoansOf()`, `getReturnedLoansOf()` | student/reminders.php | none |
| `requests` | `myRequests()` in RequestController | `searchRequests()`, `validateRequest()`, `addRequest()`, `updateRequest()`, `deleteRequest()` | student/requests.php | requests.js, api/requests.php |
| `renew` | `renewBook()` in StudentController | `whyNotRenewable()`, `renewLoan()` | student/renew.php | renew.js |
| `goal` | `readingGoal()` in StudentController | `saveGoal()`, `getLibraryBooksRead()`, `addExtraBook()`, `deleteExtraBook()` | student/goal.php | goal.js |

### Visitor

| Page | Controller function | Model functions | View | JavaScript and API |
|---|---|---|---|---|
| `passes` | `myPasses()` in PassController | `searchPasses()`, `validatePass()`, `addPass()`, `updatePass()`, `deletePass()` | visitor/passes.php | passes.js, api/passes.php, api/slots.php |
| `fees` | `showFees()` in VisitorController | the prices in Membership.php | visitor/fees.php | fees.js |
| `hours` | `showHours()` in VisitorController | `isOpenNow()` and the timetable in OpeningHours.php | visitor/hours.php | hours.js |
| `finder` | `showFinder()` in VisitorController | `getSections()`, `findSection()`, `getTitlesInSection()` | visitor/finder.php | finder.js, api/sections.php |

Students and visitors also have `catalogue`: `showCatalogue()` in HomeController, view home/catalogue.php,
catalogue.js and api/books.php.

## 2. Which slide explains what

The slides are named by their title, because the number printed on a slide is not always its position
in the file.

| Topic | Where in the code | Slides |
|---|---|---|
| Form with fieldset, legend, label, radio, checkbox, select, textarea | `views/auth/register.php` | Week 02-03, the worked example "The patient registration form" |
| Button that works only when the box is ticked | `toggleRegisterButton()` in `js/register.js` | Week 02-03, "DHTML in our form" |
| One external style sheet | `css/style.css` | Week 04, "External CSS" |
| Element, class, id and grouping selectors | `css/style.css` | Week 04, "Five categories of selectors" and the slides after it |
| Menu that stays at the top | `.topnav` in `css/style.css` | Week 04, "position: sticky;" and Exercise 2 "Navigation bar" |
| Pop-up before deleting | `views/partials/delete_dialog.php`, `openDeleteDialog()` in `js/common.js` | Week 04, Exercise 3 "Modal pop-up" |
| Notice board of the activity log | `views/admin/log.php` | Week 04, Exercise 4 "Notice board and photo gallery" |
| Functions and events | every file in `js/` | Week 05, "Functions" and "Events: reacting to the user" |
| Changing the style of an element | `showElement()` and `showError()` in `js/common.js` | Week 06, "Changing CSS with the DOM" |
| Checking a form before it is sent | `validateBook()` in `js/books.js` | Week 06, "How JavaScript validation works" and "A validation example" |
| Entry point, controller, model, view | `index.php`, `controllers/`, `models/`, `views/` | Week 08 MVC, "The project layout" and the slides after it |
| Cleaning, validating and escaping | `helpers/validation.php` | Week 09, "Three different jobs" |
| Showing errors and keeping the values | `manageBooks()` and `views/librarian/books.php` | Week 09, Steps 1 to 4 |
| Redirect after saving | `redirect()` in `helpers/navigation.php` | Week 09, "After success: redirect" |
| Cookie that remembers the username | `rememberUsername()` in `helpers/session.php` | Week 10, "setcookie()" and "Safer cookies: the options array" |
| Login, protected pages, logout | `helpers/session.php`, `controllers/AuthController.php` | Week 10, "login.php" and "Protect a page, and log out" |
| One connection file | `config/db.php` | Week 11, "One connection file, required everywhere" |
| Reading and writing rows | `models/Book.php` | Week 11, "The same SELECT with MySQLi" and "The same INSERT with MySQLi" |
| Prepared statements | every file in `models/` | Week 11, "The safe way: prepared statements" |
| Writing a line to a file | `handleError()` in `config/startup.php` | Week 11 supplement, "One-line shortcuts" |
| Username check | `checkUsername()` in `js/register.js` | Week 12, "The XMLHttpRequest object" to "onload: a shorter way" |
| Live search | `getJson()` and `loadList()` in `js/common.js` | Week 12, "fetch(): the modern way" and the practice "A live student search" |
| Rows from JSON | `showBooks()` in `js/books.js` | Week 12, "Building the table rows" |
| Sending JSON | `sendReminder()` in `js/overdue.js`, `readJsonBody()` in `helpers/api.php` | Week 12, "Sending JSON to the server" |
| CSRF token | `index.php`, `csrfToken()` in `helpers/session.php` | Week 13, "CSRF: a request the user did not send" |
| XSS | `htmlspecialchars()` in `views/`, `textContent` in `js/common.js` | Week 13, "XSS simulation: a comment box" |
| Sessions and passwords | `loginUser()` in `helpers/session.php`, `addUser()` in `models/User.php` | Week 13, "Protecting sessions and passwords" |
| REST methods and status codes | `api/books.php` | Week 13, "REST: resources and methods" and "Status codes an API should use" |
| 401 or 403 | `requireApiRole()` in `helpers/api.php`, `api/requests.php` | Week 13, "Authentication: who are you?" and "Authorisation: may you do this?" |

## 3. What goes further than the slides

These are used where the project needs them. Each has a comment in the code.

| What | Where | Why it is there |
|---|---|---|
| Foreign keys, `UNIQUE`, `ENUM` | `database/booknest.sql` | MySQL itself refuses wrong data, such as a loan for a book that does not exist |
| `JOIN` | `models/Loan.php` | A loan stores only ids. The join adds the title and the name of the student. |
| `COUNT`, `SUM`, `GROUP BY` | `models/Statistics.php` | MySQL counts faster than a PHP loop |
| Transaction | `addUser()` in `models/User.php` | A new account is written to two tables. Either both are saved or none. |
| `set_exception_handler()` | `config/startup.php` | One place decides what happens after any error |
| `data-…` attributes | `views/librarian/issue.php`, `js/issue.js` | PHP writes values into the page that JavaScript reads |
| `Date` | `addDays()` and `daysBetween()` in `js/common.js` | Due dates and late days in the previews |
| `@media` | the end of `css/style.css` | Another layout on phones |
| `.htaccess` | the project folder | Nobody can open the code folders in the browser |

## 4. Viva questions with short answers

### HTML, CSS and JavaScript (CO3)

**Why is there no CSS and no JavaScript code inside the HTML files?**
One style sheet changes all pages at once, the browser loads it only once, and each file has one job.
The views only name the function to call, for example `onsubmit="return validateBook()"`.

**What does the word `return` do in `onsubmit="return validateBook()"`?**
It gives the answer of the function to the browser. `false` stops the form, `true` sends it.

**What are `id`, `name` and `for` used for?**
`name` is the key in `$_POST`. `id` is how JavaScript and a label find the field. `for` connects the
label with the field, so a click on the label selects it.

**How does one registration form ask different questions?**
The page contains the fields of all three types. `chooseType()` calls `showTypeFields()`, which sets
`style.display` so that only one group is visible. PHP also checks only the group that was chosen.

**How are the rows of the book table made?**
`loadBooks()` asks `api/books.php` for JSON. `showBooks()` makes a `<tr>` for each book with
`createElement()`, fills it and adds it with `appendChild()`.

**Why `textContent` and not `innerHTML`?**
`innerHTML` would run HTML that somebody saved as a book title. `textContent` shows it as plain text.

**How does the pop-up before deleting work?**
The view already contains it, hidden by CSS. `openDeleteDialog()` writes the id into a hidden field and
adds the class `show`. "Yes" sends a normal POST form.

### PHP and MVC (CO4)

**What is the job of the model, the view and the controller?**
The model talks to MySQL and knows the rules. The view prints HTML. The controller reads the request,
asks the model and chooses the view.

**JavaScript already checks the form. Why does PHP check it again?**
JavaScript can be switched off, and curl can send a request without any page. Only the check on the
server protects the data.

**Why does the page redirect after saving?**
Without the redirect, pressing Reload would send the form again and add the book twice.

**How do the errors get back into the form?**
The validation returns an array such as `["isbn" => "ISBN must be exactly 13 digits."]`. The view prints
each message beside its field and puts the typed values back.

### MySQL

**What is a prepared statement, and what does `"ssisiis"` mean?**
The SQL is sent first, with `?` in place of the values. The values follow separately, so they can never
become part of the SQL. Each letter is the type of one value: `s` for text, `i` for a whole number.

**Why does the table `books` have no column "available"?**
It can be calculated: copies minus open loans. A second place for the same fact could become wrong.

**Why are there four tables for users?**
`users` holds what everybody has. `students`, `librarians` and `visitors` hold the extra details, so no
row has empty columns that belong to another type.

**Why can a book with old loans not be deleted?**
The loan history and the fines point to it. The foreign key in `loans` would refuse it, so the
controller checks first and shows a clear message.

### Login, session and cookie

**How does the next page know who is logged in?**
After the login, PHP stores the user id and the role in the session on the server. The browser gets only
the session id in the cookie `BOOKNEST` and sends it with every request.

**What is the difference between the session and the cookie in this project?**
The session is on the server and holds the login. The cookie `remember_username` is in the browser and
holds only a username for the login form. A user can change a cookie, so it never decides who is logged in.

**Why `session_regenerate_id(true)`?**
If somebody knew the session id from before the login, that id is worth nothing afterwards.

**How are passwords stored?**
As a hash made by `password_hash()`. `password_verify()` compares. The password itself is saved nowhere.

**An admin blocks a user who is logged in. When does it take effect?**
With the next click. `currentUser()` reads the status from the database on every request.

### AJAX, JSON and API

**What is AJAX used for here?**
For search while typing, the username check, free places in a time slot, the statistics, the section
finder and the reminder button. The page does not reload.

**What do `async` and `await` do?**
`await` waits for the answer of the server without freezing the page. It is allowed only in an `async`
function.

**Why does one page use `XMLHttpRequest` and the others `fetch()`?**
To show both ways from Week 12. They do the same job, and `fetch()` needs less code.

**What do 400, 401, 403, 404 and 409 mean?**
400: the data is wrong. 401: we do not know who you are. 403: we know you, but you may not do this.
404: it does not exist. 409: it conflicts with other data, for example a book with loan records.

### Security

**What is the CSRF token?**
A random text in the session and in every form. Another website can send a form to our address, but it
cannot know this text, so `index.php` refuses the request with 403.

**A student changes the address to `index.php?page=requests&edit=104`, the request of another student.
What happens?**
`findMyPendingRequest()` compares the owner with the user id in the session and answers 404.

**What happens after five wrong passwords?**
The login for that name is paused for 5 minutes, also when the next password is right. This makes
guessing too slow.

**Where do you see the real error message?**
In `logs/error.log`. Visitors get a short page, because details such as table names help an attacker.
