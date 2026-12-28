<?php
/* =====================================================================
   index.php  -  The single entry point of BookNest (the router)
   ---------------------------------------------------------------------
   Every page is opened as   index.php?page=NAME
   This file loads the code, checks the CSRF token of every form, and
   calls ONE controller function. It contains no HTML and no SQL (Week 08).

   The journey of one request:
     browser -> index.php -> controller -> model (MySQL) -> view -> browser
   ===================================================================== */
require_once __DIR__ . "/config/startup.php";

require_once __DIR__ . "/controllers/HomeController.php";
require_once __DIR__ . "/controllers/AuthController.php";
require_once __DIR__ . "/controllers/ProfileController.php";
require_once __DIR__ . "/controllers/AdminController.php";
require_once __DIR__ . "/controllers/UserController.php";
require_once __DIR__ . "/controllers/BookController.php";
require_once __DIR__ . "/controllers/LoanController.php";
require_once __DIR__ . "/controllers/RequestController.php";
require_once __DIR__ . "/controllers/StudentController.php";
require_once __DIR__ . "/controllers/PassController.php";
require_once __DIR__ . "/controllers/VisitorController.php";

// Every form of the site is checked here, before any controller runs,
// so no page can forget it (Week 13: CSRF).
if ($_SERVER["REQUEST_METHOD"] === "POST" && !isValidCsrf($_POST["csrf"] ?? "")) {
    showErrorPage(403, "This form has expired",
        "The page was open for too long, or the form did not come from this site. " .
        "Go back, reload the page and try again.");
}

switch (currentPage()) {
    // ---------- Everyone ----------
    case "home":        showHome();           break;
    case "login":       login();              break;
    case "register":    register();           break;
    case "logout":      logout();             break;

    // ---------- Every logged-in user ----------
    case "profile":     myProfile();          break;

    // ---------- Admin ----------
    case "statistics":  showStatistics();     break;
    case "users":       manageUsers();        break;
    case "rules":       libraryRules();       break;
    case "log":         activityLog();        break;

    // ---------- Librarian ----------
    case "books":       manageBooks();        break;
    case "issue":       issueBook();          break;
    case "return":      returnBook();         break;
    case "overdue":     showOverdue();        break;
    case "answers":     answerRequests();     break;

    // ---------- Student ----------
    case "reminders":   showReminders();      break;
    case "requests":    myRequests();         break;
    case "renew":       renewBook();          break;
    case "goal":        readingGoal();        break;

    // ---------- Visitor ----------
    case "passes":      myPasses();           break;
    case "fees":        showFees();           break;
    case "hours":       showHours();          break;
    case "finder":      showFinder();         break;

    // ---------- Student and visitor ----------
    case "catalogue":   showCatalogue();      break;

    default:
        showErrorPage(404, "Page not found", "There is no page at this address. Check the link or start from the home page.");
}
