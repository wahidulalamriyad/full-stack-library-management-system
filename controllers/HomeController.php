<?php
/* =====================================================================
   HomeController.php  -  The home page and the catalogue page
   ---------------------------------------------------------------------
   A controller reads the request, asks the models for data and chooses
   a view. It contains no SQL and no HTML (Week 08).
   ===================================================================== */
require_once __DIR__ . "/../models/Book.php";
require_once __DIR__ . "/../models/Rule.php";
require_once __DIR__ . "/../models/OpeningHours.php";

// index.php or index.php?page=home
function showHome(): void
{
    $sections = getBookSections();
    $rules = getRules();
    $openNow = isOpenNow();

    $title = "Home";
    $scripts = ["catalogue.js"];
    require __DIR__ . "/../views/home/home.php";
}

// index.php?page=catalogue: the same search for students and visitors
function showCatalogue(): void
{
    requireLogin();

    // Admins and librarians have no catalogue page in their menu
    if (!in_array($_SESSION["role"], ["Student", "Visitor"], true)) {
        redirect(dashboardPage($_SESSION["role"]));
    }

    $sections = getBookSections();

    $title = "Catalogue";
    $scripts = ["catalogue.js"];
    require __DIR__ . "/../views/home/catalogue.php";
}
