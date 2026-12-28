<?php
/* =====================================================================
   dates.php  -  Small functions for dates and for counting words
   ---------------------------------------------------------------------
   Dates travel through the whole project as text "YYYY-MM-DD": that is
   what <input type="date"> sends and what a MySQL DATE column stores.
   In this format an earlier date is also "smaller" text, so two dates
   can be compared with < and >.
   ===================================================================== */

function today(): string
{
    return date("Y-m-d");
}

// addDays("2026-12-28", 14) gives "2027-01-11"
function addDays(string $date, int $days): string
{
    return date("Y-m-d", strtotime($date . " +" . $days . " days"));
}

// How many days from $first to $second. Negative when $second is earlier.
function daysBetween(string $first, string $second): int
{
    $oneDay = 24 * 60 * 60;                      // seconds in one day
    return (int) round((strtotime($second) - strtotime($first)) / $oneDay);
}

// true for a real date only: 2026-02-30 has the right pattern but does not exist
function isValidDate(string $date): bool
{
    if (!preg_match("/^\d{4}-\d{2}-\d{2}$/", $date)) {
        return false;
    }
    $year  = (int) substr($date, 0, 4);
    $month = (int) substr($date, 5, 2);
    $day   = (int) substr($date, 8, 2);
    return checkdate($month, $day, $year);
}

// "2026-12-28" is shown to people as "28 Dec 2026"
function showDate(string $date): string
{
    return date("d M Y", strtotime($date));
}

// "2026-12-28 18:05:00" is shown as "28 Dec 2026, 6:05 PM"
function showDateTime(string $dateTime): string
{
    return date("d M Y, g:i A", strtotime($dateTime));
}

// "20:00" is shown as "8:00 PM"
function showTime(string $time): string
{
    return date("g:i A", strtotime($time));
}

// plural(1, "day") gives "1 day", plural(3, "day") gives "3 days"
function plural(int $count, string $word): string
{
    return $count . " " . $word . ($count === 1 ? "" : "s");
}
