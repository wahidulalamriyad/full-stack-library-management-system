<?php
/* =====================================================================
   PassController.php  -  Visit Passes (visitor): create, read, update,
                          delete and search reading-room passes
   ---------------------------------------------------------------------
   index.php?page=passes             the list and an empty "Book" form
   index.php?page=passes&edit=102    the same page with pass 102 in the form
   ===================================================================== */
require_once __DIR__ . "/../models/VisitPass.php";

function myPasses(): void
{
    requireRole("Visitor");

    $editId = (int) getValue("edit");           // 0 = the form books a new pass
    $pass = emptyPass();
    $errors = [];

    if ($editId > 0) {
        $pass = findMyUpcomingPass($editId);
    }

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if (isset($_POST["delete_id"])) {
            cancelPass((int) postValue("delete_id"));
        }

        $pass = readPassForm();
        $errors = validatePass($pass, $editId);
        if (count($errors) === 0) {
            savePass($editId, $pass);
        }
    }

    $title = "Visit Passes";
    $scripts = ["passes.js"];
    require __DIR__ . "/../views/visitor/passes.php";
}

// A new pass starts with the visitor's own name, email and phone
function emptyPass(): array
{
    $user = findUser(currentUserId());
    return [
        "full_name" => $user["full_name"], "email" => $user["email"], "phone" => $user["phone"],
        "visit_date" => "", "slot" => "", "purpose" => "", "guests" => 0,
    ];
}

function readPassForm(): array
{
    return [
        "full_name"  => postValue("full_name"),
        "email"      => postValue("email"),
        "phone"      => postValue("phone"),
        "visit_date" => postValue("visit_date"),
        "slot"       => postValue("slot"),
        "purpose"    => postValue("purpose"),
        "guests"     => postValue("guests"),
    ];
}

// Loads a pass only when it belongs to this visitor and the day is not over
function findMyUpcomingPass(int $passId): array
{
    $pass = findPass($passId);
    if ($pass === null || $pass["user_id"] !== currentUserId()) {
        showErrorPage(404, "Pass not found", "You have no pass with the id P-" . $passId . ".");
    }
    if ($pass["visit_date"] < today()) {
        setMessage("Pass P-" . $passId . " is from the past, so it cannot be changed.", "error");
        redirect("passes");
    }
    return $pass;
}

function savePass(int $editId, array $pass): void
{
    $when = showDate($pass["visit_date"]) . ", " . SLOTS[$pass["slot"]]["label"];

    if ($editId === 0) {
        $newId = addPass(currentUserId(), $pass);
        addLog("Pass", "Booked pass P-" . $newId . " for " . $when);
        setMessage("Pass P-" . $newId . " is booked for " . $when . ". Show this pass id at the front desk.");
    } else {
        updatePass($editId, $pass);
        addLog("Pass", "Changed pass P-" . $editId . " to " . $when);
        setMessage("Pass P-" . $editId . " was updated.");
    }
    redirect("passes");
}

function cancelPass(int $passId): void
{
    findMyUpcomingPass($passId);                // stops here when it is not allowed
    deletePass($passId);
    addLog("Pass", "Cancelled pass P-" . $passId);
    setMessage("Pass P-" . $passId . " was cancelled.", "info");
    redirect("passes");
}
