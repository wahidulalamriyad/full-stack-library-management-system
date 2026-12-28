<?php
/* =====================================================================
   api/requests.php  -  Book requests as JSON
   ---------------------------------------------------------------------
   GET  api/requests.php?q=deep&status=Pending   a student's own requests
   GET  api/requests.php?id=103                  one request
   Three questions are asked in this order (Week 13):
     Who are you?          no login            -> 401
     May you see this?     not your request    -> 403
     Does it exist?        no such id          -> 404
   ===================================================================== */
const IS_API = true;
require_once __DIR__ . "/../config/startup.php";
require_once __DIR__ . "/../helpers/api.php";
require_once __DIR__ . "/../models/BookRequest.php";

allowOnly("GET");
requireApiRole(["Student", "Librarian"]);

if (isset($_GET["id"])) {
    $request = findRequest((int) getValue("id"));
    if ($request === null) {
        sendError("Request not found", 404);
    }
    // A librarian may read every request, a student only their own
    if ($_SESSION["role"] !== "Librarian" && $request["user_id"] !== currentUserId()) {
        sendError("Not allowed", 403);
    }
    sendJson($request);
}

sendJson([
    "total"    => countRequests(currentUserId()),
    "requests" => searchRequests(currentUserId(), getValue("q"), getValue("status")),
]);
