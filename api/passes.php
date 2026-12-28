<?php
/* =====================================================================
   api/passes.php  -  Live search of a visitor's own passes
   ---------------------------------------------------------------------
   GET  api/passes.php?q=farhana&date=2026-12-31      200, 401, 403
   The visitor's id comes from the session, never from the URL, so
   nobody can ask for the passes of somebody else.
   ===================================================================== */
const IS_API = true;
require_once __DIR__ . "/../config/startup.php";
require_once __DIR__ . "/../helpers/api.php";
require_once __DIR__ . "/../models/VisitPass.php";

allowOnly("GET");
requireApiRole(["Visitor"]);

sendJson([
    "total"  => countPasses(currentUserId()),
    "passes" => searchPasses(currentUserId(), getValue("q"), getValue("date")),
]);
