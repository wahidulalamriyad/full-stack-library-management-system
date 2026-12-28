<?php
/* =====================================================================
   OpeningHours.php  -  The weekly timetable of the library
   ---------------------------------------------------------------------
   The timetable almost never changes, so it is an array and not a table.
   The home page, the Opening Hours page and the visit passes all use it.
   A model does not have to be a database table: it is the place where
   the data and its rules live.
   ===================================================================== */

// The index is the number that date("w") gives: 0 = Sunday ... 6 = Saturday
const OPENING_HOURS = [
    ["day" => "Sunday",    "open" => "08:00", "close" => "20:00"],
    ["day" => "Monday",    "open" => "08:00", "close" => "20:00"],
    ["day" => "Tuesday",   "open" => "08:00", "close" => "20:00"],
    ["day" => "Wednesday", "open" => "08:00", "close" => "20:00"],
    ["day" => "Thursday",  "open" => "08:00", "close" => "18:00"],
    ["day" => "Friday",    "open" => "15:00", "close" => "20:00"],
    ["day" => "Saturday",  "open" => "09:00", "close" => "20:00"],
];

// The timetable row for a date, e.g. hoursOn("2026-12-31") is Thursday's row
function hoursOn(string $date): array
{
    return OPENING_HOURS[(int) date("w", strtotime($date))];
}

function isOpenNow(): bool
{
    $hours = hoursOn(today());
    $now = date("H:i");                      // "14:05": text in this form can be compared
    return $now >= $hours["open"] && $now < $hours["close"];
}
