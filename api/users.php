<?php
/* =====================================================================
   api/users.php  -  Live search of the accounts, for the admin only
   ---------------------------------------------------------------------
   GET  api/users.php?q=rahim&role=Student&status=Active     200, 401, 403
   searchUsers() selects only the columns that the table shows. The
   password hash never leaves the server (Week 13).
   ===================================================================== */
const IS_API = true;
require_once __DIR__ . "/../config/startup.php";
require_once __DIR__ . "/../helpers/api.php";

allowOnly("GET");
requireApiRole(["Admin"]);

sendJson(searchUsers(getValue("q"), getValue("role"), getValue("status")));
