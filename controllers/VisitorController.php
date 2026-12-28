<?php
/* =====================================================================
   VisitorController.php  -  The three unique features of the visitor
   ---------------------------------------------------------------------
   1. Membership Fees   2. Opening Hours   3. Section Finder
   (Visit Passes is in PassController.php)
   These pages change nothing in the database. PHP hands the data to the
   view, and JavaScript works with it in the browser.
   ===================================================================== */
require_once __DIR__ . "/../models/Membership.php";
require_once __DIR__ . "/../models/OpeningHours.php";
require_once __DIR__ . "/../models/Section.php";

// index.php?page=fees
function showFees(): void
{
    requireRole("Visitor");

    $title = "Membership Fees";
    $scripts = ["fees.js"];
    require __DIR__ . "/../views/visitor/fees.php";
}

// index.php?page=hours
function showHours(): void
{
    requireRole("Visitor");

    $todayNumber = (int) date("w");             // 0 = Sunday ... 6 = Saturday
    $openNow = isOpenNow();

    $title = "Opening Hours";
    $scripts = ["hours.js"];
    require __DIR__ . "/../views/visitor/hours.php";
}

// index.php?page=finder
function showFinder(): void
{
    requireRole("Visitor");

    $sections = getSections();

    // Collect the section names of every floor for the map: [1 => ["Computer Science", ...], ...]
    $floors = [];
    foreach ($sections as $section) {
        $floors[$section["floor_no"]][] = $section["section_name"];
    }
    krsort($floors);                            // the top floor comes first

    $title = "Section Finder";
    $scripts = ["finder.js"];
    require __DIR__ . "/../views/visitor/finder.php";
}
