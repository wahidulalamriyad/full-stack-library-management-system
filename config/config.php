<?php
/* =====================================================================
   config.php  -  Settings that can be different on every computer
   ---------------------------------------------------------------------
   The values below are the XAMPP defaults. Change them here once and
   the whole site follows.
   This file holds secrets (a password and a key), so .gitignore keeps
   it out of GitHub. Commit config.example.php instead.
   ===================================================================== */

// ---------- Database (Week 11) ----------
const DB_HOST = "localhost";
const DB_USER = "root";        // XAMPP default user
const DB_PASS = "";            // XAMPP default: no password
const DB_NAME = "booknest";

// ---------- API key (Week 13) ----------
// Other programs must send this key to add, change or delete books through
// api/books.php. Use your own long random text on a real server.
const API_KEY = "booknest-demo-key-9f2c41e7";

// ---------- Behaviour ----------
const SHOW_ERRORS = false;          // true = show PHP errors on the page while you are developing
const SHOW_DEMO_ACCOUNTS = true;    // false = hide the demo accounts on the login page
