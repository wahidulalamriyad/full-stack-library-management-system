<?php
/* =====================================================================
   api/usernames.php  -  "Is this username free?" on the register page
   ---------------------------------------------------------------------
   GET  api/usernames.php?username=rahim
        {"username": "rahim", "available": true}
   ===================================================================== */
const IS_API = true;
require_once __DIR__ . "/../config/startup.php";
require_once __DIR__ . "/../helpers/api.php";

allowOnly("GET");

$username = getValue("username");
if ($username === "") {
    sendError("Please send a username", 400);
}

sendJson(["username" => $username, "available" => !isTaken("username", $username)]);
