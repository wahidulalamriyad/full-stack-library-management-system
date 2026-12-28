<?php
/* =====================================================================
   api/statistics.php  -  The numbers of the admin's Statistics Report
   ---------------------------------------------------------------------
   GET  api/statistics.php      200, 401, 403
   ===================================================================== */
const IS_API = true;
require_once __DIR__ . "/../config/startup.php";
require_once __DIR__ . "/../helpers/api.php";
require_once __DIR__ . "/../models/Statistics.php";

allowOnly("GET");
requireApiRole(["Admin"]);

sendJson(getStatistics());
