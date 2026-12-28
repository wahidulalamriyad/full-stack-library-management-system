<?php
/* =====================================================================
   RequestController.php  -  Book requests
   ---------------------------------------------------------------------
   index.php?page=requests    a student writes, changes, cancels and
                              searches their own requests (CRUD + search)
   index.php?page=answers     a librarian approves or rejects them
   ===================================================================== */
require_once __DIR__ . "/../models/BookRequest.php";

function myRequests(): void
{
    requireRole("Student");

    $userId = currentUserId();
    $editId = (int) getValue("edit");           // 0 = the form writes a new request
    $request = ["title" => "", "author" => "", "request_type" => "", "priority" => "Normal", "reason" => ""];
    $errors = [];

    if ($editId > 0) {
        $request = findMyPendingRequest($editId);
    }

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if (isset($_POST["delete_id"])) {
            cancelRequest((int) postValue("delete_id"));
        }

        $request = [
            "title"        => postValue("title"),
            "author"       => postValue("author"),
            "request_type" => postValue("request_type"),
            "priority"     => postValue("priority"),
            "reason"       => postValue("reason"),
        ];
        $errors = validateRequest($request, $userId, $editId);
        if (count($errors) === 0) {
            saveRequest($editId, $request);
        }
    }

    $title = "My Book Requests";
    $scripts = ["requests.js"];
    require __DIR__ . "/../views/student/requests.php";
}

// Loads a request only when it belongs to this student and is still pending.
// Without this check a student could open the request of somebody else by
// changing the number in the URL (Broken Access Control, Week 13).
function findMyPendingRequest(int $requestId): array
{
    $request = findRequest($requestId);
    if ($request === null || $request["user_id"] !== currentUserId()) {
        showErrorPage(404, "Request not found", "You have no request with the id R-" . $requestId . ".");
    }
    if ($request["status"] !== "Pending") {
        setMessage("Request R-" . $requestId . " was already answered, so it cannot be changed.", "error");
        redirect("requests");
    }
    return $request;
}

function saveRequest(int $editId, array $request): void
{
    if ($editId === 0) {
        $newId = addRequest(currentUserId(), $request);
        addLog("Request", "Asked for the book: " . $request["title"]);
        setMessage("Request R-" . $newId . " for “" . $request["title"] . "” was sent.");
    } else {
        updateRequest($editId, $request);
        setMessage("Request R-" . $editId . " was updated.");
    }
    redirect("requests");
}

function cancelRequest(int $requestId): void
{
    $request = findMyPendingRequest($requestId);
    deleteRequest($requestId);
    addLog("Request", "Cancelled the request for: " . $request["title"]);
    setMessage("Request R-" . $requestId . " for “" . $request["title"] . "” was cancelled.", "info");
    redirect("requests");
}


// The librarian's side: one small form with Approve and Reject in every pending row
function answerRequests(): void
{
    requireRole("Librarian");

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        saveAnswer((int) postValue("request_id"), postValue("answer"), postValue("reply"));
    }

    $status = getValue("status");               // the filter: ?page=answers&status=Pending
    $requests = getAllRequests($status);

    $title = "Student Requests";
    $scripts = [];
    require __DIR__ . "/../views/librarian/answers.php";
}

function saveAnswer(int $requestId, string $answer, string $reply): void
{
    $request = findRequest($requestId);

    if ($request === null || !in_array($answer, ["Approved", "Rejected"], true)) {
        setMessage("This request could not be answered.", "error");
    } elseif (!isLengthBetween($reply, 0, 200)) {
        setMessage("The reply can have at most 200 characters.", "error");
    } elseif (!answerRequest($requestId, $answer, $reply)) {
        setMessage("Request R-" . $requestId . " was already answered.", "error");
    } else {
        addLog("Request", $answer . " request R-" . $requestId . ": " . $request["title"]);
        setMessage("Request R-" . $requestId . " for “" . $request["title"] . "” was " . strtolower($answer) . ".");
    }
    redirect("answers");
}
