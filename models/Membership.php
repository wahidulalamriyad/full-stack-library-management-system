<?php
/* =====================================================================
   Membership.php  -  Membership plans for visitors
   ---------------------------------------------------------------------
   The prices are written here once. The view prints them into the form
   and js/fees.js reads them from there, so a new price is one change.
   ===================================================================== */

// Prices are in Taka for one month
const PLANS = [
    "Basic"    => ["price" => 200, "books" => 2, "extra" => ""],
    "Standard" => ["price" => 350, "books" => 4, "extra" => ""],
    "Premium"  => ["price" => 500, "books" => 6, "extra" => " + reading room"],
];

// Length in months => discount in percent
const LENGTH_DISCOUNTS = [1 => 0, 3 => 0, 6 => 10, 12 => 15];

const CONCESSION_DISCOUNT = 10;      // percent, for students and senior citizens
const CARD_DEPOSIT = 500;            // Taka, paid back when the card is returned
