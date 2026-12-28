<?php
/* =====================================================================
   api/sections.php  -  Where is this section? (Section Finder)
   ---------------------------------------------------------------------
   GET  api/sections.php?id=5
        {"name": "History", "floor_no": 3, "floor": "3rd floor",
         "place": "...", "tip": "...", "titles": ["Sapiens"]}
   ===================================================================== */
const IS_API = true;
require_once __DIR__ . "/../config/startup.php";
require_once __DIR__ . "/../helpers/api.php";
require_once __DIR__ . "/../models/Section.php";

allowOnly("GET");
requireApiRole(["Visitor"]);

$section = findSection((int) getValue("id"));
if ($section === null) {
    sendError("Section not found", 404);
}

sendJson([
    "name"     => $section["section_name"],
    "floor_no" => $section["floor_no"],
    "floor"    => FLOOR_NAMES[$section["floor_no"]],
    "place"    => $section["place"],
    "tip"      => $section["tip"],
    "titles"   => getTitlesInSection($section["section_id"]),
]);
