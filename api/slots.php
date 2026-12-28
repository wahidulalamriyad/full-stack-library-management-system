<?php
/* =====================================================================
   api/slots.php  -  How many places are left on one day?
   ---------------------------------------------------------------------
   GET  api/slots.php?date=2026-12-31&pass_id=0
        [{"slot": "Morning", "places_left": 3, "problem": ""}, ...]
        400 when passes cannot be booked for that day at all
   pass_id is the pass that is being edited: its people do not count.
   ===================================================================== */
const IS_API = true;
require_once __DIR__ . "/../config/startup.php";
require_once __DIR__ . "/../helpers/api.php";
require_once __DIR__ . "/../models/VisitPass.php";

allowOnly("GET");
requireApiRole(["Visitor"]);

$date = getValue("date");
$passId = (int) getValue("pass_id");

$problem = whyNotThisDate($date);
if ($problem !== "") {
    sendError($problem, 400);
}

$answer = [];
foreach (SLOTS as $slot => $info) {
    $answer[] = [
        "slot"        => $slot,
        "places_left" => placesLeft($date, $slot, $passId),
        "problem"     => whyNotThisSlot($date, $slot),
    ];
}
sendJson($answer);
