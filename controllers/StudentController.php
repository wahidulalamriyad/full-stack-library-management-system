<?php
/* =====================================================================
   StudentController.php  -  The three unique features of the student
   ---------------------------------------------------------------------
   1. Due-Date Reminders   2. Renew Book   3. Reading Goal
   (My Book Requests is in RequestController.php)
   ===================================================================== */
require_once __DIR__ . "/../models/Loan.php";
require_once __DIR__ . "/../models/ReadingGoal.php";

// index.php?page=reminders
function showReminders(): void
{
    requireRole("Student");

    $rules = getRules();
    $history = getReturnedLoansOf(currentUserId());

    // Every open loan gets a level (its colour) and a sentence for the card
    $loans = [];
    $overdueCount = 0;
    foreach (getOpenLoansOf(currentUserId()) as $loan) {
        $daysLeft = daysBetween(today(), $loan["due_date"]);
        $loan["level"] = reminderLevel($daysLeft);
        $loan["text"] = reminderText($daysLeft, $rules["fine_per_day"]);
        $loans[] = $loan;

        if ($daysLeft < 0) {
            $overdueCount++;
        }
    }

    $title = "Due-Date Reminders";
    $scripts = [];
    require __DIR__ . "/../views/student/reminders.php";
}

// A CSS class: "late" is red, "soon" is orange, "fine" is green
function reminderLevel(int $daysLeft): string
{
    if ($daysLeft < 0) {
        return "late";
    }
    return $daysLeft <= 3 ? "soon" : "fine";
}

function reminderText(int $daysLeft, int $finePerDay): string
{
    if ($daysLeft < 0) {
        $daysLate = -$daysLeft;
        return "Overdue by " . plural($daysLate, "day") . ". Fine so far: " . $daysLate * $finePerDay .
               " Tk. Please return it now.";
    }
    if ($daysLeft === 0) {
        return "Due TODAY. Return or renew it today to avoid a fine.";
    }
    if ($daysLeft <= 3) {
        return "Due soon: " . plural($daysLeft, "day") . " left.";
    }
    return plural($daysLeft, "day") . " left.";
}


// index.php?page=renew
function renewBook(): void
{
    requireRole("Student");

    $rules = getRules();
    $loanId = 0;
    $error = "";

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $loanId = (int) postValue("loan_id");
        $loan = findLoan($loanId);

        // The loan must exist, be open and belong to this student
        if ($loan === null || $loan["user_id"] !== currentUserId() || $loan["return_date"] !== null) {
            $error = "Please choose a book to renew.";
        } else {
            $error = whyNotRenewable($loan, $rules);
        }

        if ($error === "") {
            $newDueDate = addDays($loan["due_date"], $rules["renew_days"]);
            renewLoan($loanId, $newDueDate);
            addLog("Loan", "Renewed " . $loan["title"] . " until " . showDate($newDueDate));
            setMessage("“" . $loan["title"] . "” was renewed. The due date moved from " .
                       showDate($loan["due_date"]) . " to " . showDate($newDueDate) . ".");
            redirect("renew");
        }
    }

    $loans = getOpenLoansOf(currentUserId());

    $title = "Renew Book";
    $scripts = ["renew.js"];
    require __DIR__ . "/../views/student/renew.php";
}


// index.php?page=goal: three small forms, told apart by the hidden field "form"
function readingGoal(): void
{
    requireRole("Student");

    $userId = currentUserId();
    $student = findStudent($userId);
    $target = $student["goal_target"];
    $period = $student["goal_period"];
    $errors = [];

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        switch (postValue("form")) {
            case "goal":
                $target = postValue("goal_target");
                $period = postValue("goal_period");
                $errors = changeGoal($userId, $target, $period);
                break;
            case "add":
                $errors = addReadBook($userId, postValue("extra_title"));
                break;
            case "remove":
                deleteExtraBook($userId, (int) postValue("extra_id"));
                setMessage("The book was removed from your list.", "info");
                redirect("goal");
        }
    }

    // The progress always follows the saved goal, not a wrong value in the form
    $goal = $student["goal_target"];
    $start = periodStart($student["goal_period"]);
    $libraryBooks = getLibraryBooksRead($userId, $start);
    $extraBooks = getExtraBooks($userId, $start);
    $booksRead = count($libraryBooks) + count($extraBooks);
    $percent = min(100, (int) round($booksRead / $goal * 100));       // never more than 100
    $advice = goalAdvice($percent);

    $title = "Reading Goal";
    $scripts = ["goal.js"];
    require __DIR__ . "/../views/student/goal.php";
}

function changeGoal(int $userId, string $target, string $period): array
{
    $errors = [];
    if (!isWholeNumber($target, 1, 100)) {
        $errors["goal_target"] = "Enter a goal from 1 to 100 books.";
    }
    if (!in_array($period, GOAL_PERIODS, true)) {
        $errors["goal_period"] = "Please choose a time period.";
    }

    if (count($errors) === 0) {
        saveGoal($userId, (int) $target, $period);
        setMessage("Your reading goal was saved.");
        redirect("goal");
    }
    return $errors;
}

function addReadBook(int $userId, string $bookTitle): array
{
    if (!isLengthBetween($bookTitle, 2, 150)) {
        return ["extra_title" => "Type a book title first (2 to 150 characters)."];
    }

    addExtraBook($userId, $bookTitle);
    setMessage("“" . $bookTitle . "” was added to your list.");
    redirect("goal");
}

function goalAdvice(int $percent): string
{
    if ($percent >= 100) {
        return "Goal reached! Well done. Set a bigger goal?";
    }
    if ($percent >= 50) {
        return "More than halfway there. Keep going!";
    }
    if ($percent > 0) {
        return "A good start. Try reading a little every day.";
    }
    return "Pick your first book from the catalogue.";
}
