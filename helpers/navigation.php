<?php
/* =====================================================================
   navigation.php  -  Menus, redirects and error pages
   ===================================================================== */

// The menu of each role: page name => text on the menu.
// The first page of the list is the dashboard that opens after login.
function getMenu(string $role): array
{
    switch ($role) {
        case "Admin":
            return [
                "statistics" => "Statistics Report",
                "users"      => "Manage Users",
                "rules"      => "Library Rules",
                "log"        => "Activity Log",
            ];
        case "Librarian":
            return [
                "books"    => "Manage Books",
                "issue"    => "Issue Book",
                "return"   => "Return & Fine",
                "overdue"  => "Overdue Report",
                "answers"  => "Student Requests",
            ];
        case "Student":
            return [
                "reminders" => "Due-Date Reminders",
                "requests"  => "My Book Requests",
                "renew"     => "Renew Book",
                "goal"      => "Reading Goal",
                "catalogue" => "Search Catalogue",
            ];
        case "Visitor":
            return [
                "passes"    => "Visit Passes",
                "catalogue" => "Browse Books",
                "fees"      => "Membership Fees",
                "hours"     => "Opening Hours",
                "finder"    => "Section Finder",
            ];
        default:
            return [];
    }
}

// The first menu page of a role, e.g. "books" for a librarian
function dashboardPage(string $role): string
{
    return array_key_first(getMenu($role)) ?? "home";
}

// Sends the browser to another page and stops (Post / Redirect / Get, Week 09).
// It can carry more values: redirect("books&edit=101")
function redirect(string $page): void
{
    header("Location: index.php?page=" . $page);
    exit;
}

// Shows a full error page with the right status code and stops
function showErrorPage(int $status, string $heading, string $text): void
{
    http_response_code($status);
    $title = $heading;
    require __DIR__ . "/../views/errors/error.php";
    exit;
}

// The page name from the URL, used to highlight the menu
function currentPage(): string
{
    $page = $_GET["page"] ?? "home";
    return is_string($page) ? $page : "home";
}
