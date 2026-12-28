<?php
/* =====================================================================
   validation.php  -  Reading, cleaning and checking user input (Week 09)
   ---------------------------------------------------------------------
   Three different jobs:
     clean     when the data comes in   -> test_input()
     validate  before the data is used  -> the functions below + the models
     escape    when the data goes out   -> htmlspecialchars() in the views
   JavaScript checks the same rules first, but only to help the user.
   These PHP checks are the ones that protect the system.
   ===================================================================== */

// The cleaning function from the lecture
function test_input($data)
{
    $data = trim($data);              // no spaces at both ends
    $data = stripslashes($data);      // no backslashes
    return $data;
}


/* ---------- Reading values ---------- */

// One text value from a POST form, already cleaned. "" when it is missing.
function postValue(string $name): string
{
    $value = $_POST[$name] ?? "";
    // Somebody can send title[]=x instead of title=x. Then it is not a text.
    return is_string($value) ? test_input($value) : "";
}

// The same for the URL, e.g. index.php?page=books&edit=101
function getValue(string $name): string
{
    $value = $_GET[$name] ?? "";
    return is_string($value) ? test_input($value) : "";
}

// Passwords are read exactly as typed: a space or a backslash belongs to them
function postPassword(string $name): string
{
    $value = $_POST[$name] ?? "";
    return is_string($value) ? $value : "";
}

// A group of checkboxes, name="interests[]", as one text: "Reading, Events".
// Only values from the allowed list are kept.
function postCheckboxes(string $name, array $allowed): string
{
    $ticked = $_POST[$name] ?? [];
    if (!is_array($ticked)) {
        return "";
    }

    $kept = [];
    foreach ($allowed as $option) {
        if (in_array($option, $ticked, true)) {
            $kept[] = $option;
        }
    }
    return implode(", ", $kept);
}


/* ---------- Checking values: each function answers true or false ---------- */

// mb_strlen counts letters, also in Bangla (strlen counts bytes)
function isLengthBetween(string $text, int $min, int $max): bool
{
    $length = mb_strlen($text);
    return $length >= $min && $length <= $max;
}

// Letters, space, hyphen and apostrophe as in the lecture, plus a dot for "Md. Karim"
function isValidName(string $name): bool
{
    return preg_match("/^[a-zA-Z-' .]+$/", $name) === 1;
}

function isValidEmail(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// 11 digits that start with 01
function isValidPhone(string $phone): bool
{
    return preg_match("/^01\d{9}$/", $phone) === 1;
}

// A whole number from $min to $max. "12abc", "3.5" and "" are all false.
function isWholeNumber(string $value, int $min, int $max): bool
{
    $number = filter_var($value, FILTER_VALIDATE_INT);
    return $number !== false && $number >= $min && $number <= $max;
}


/* ---------- Search ---------- */

// Turns what the user typed into a LIKE pattern: "code" becomes "%code%".
// % and _ have a special meaning in LIKE, so they get a backslash first.
function likePattern(string $keyword): string
{
    return "%" . addcslashes($keyword, "%_\\") . "%";
}
