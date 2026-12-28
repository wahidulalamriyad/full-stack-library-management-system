/* =====================================================================
   common.js  -  Functions that every page can use
   ---------------------------------------------------------------------
   views/partials/footer.php loads this file first and then the script of
   the page, for example js/books.js.
     1. Reading, showing and hiding    4. Dates and counting words
     2. Errors beside the fields       5. AJAX: asking the server for JSON
     3. Checking values                6. Building tables and the pop-up
   ===================================================================== */


/* ---------------------------------------------------------------------
   1. READING, SHOWING AND HIDING
   --------------------------------------------------------------------- */

// What the user typed or selected, without spaces at both ends
function fieldValue(id) {
  return document.getElementById(id).value.trim();
}

// The chosen radio button of a group, or "" when none is chosen
function radioValue(name) {
  const radios = document.getElementsByName(name);
  for (const radio of radios) {
    if (radio.checked) {
      return radio.value;
    }
  }
  return "";
}

// The selected <option> of a list, to read its data-... attributes
function selectedOption(id) {
  const list = document.getElementById(id);
  return list.options[list.selectedIndex];
}

function showElement(id, isVisible) {
  document.getElementById(id).style.display = isVisible ? "block" : "none";
}

function setText(id, text) {
  document.getElementById(id).textContent = text;
}


/* ---------------------------------------------------------------------
   2. ERRORS BESIDE THE FIELDS
   Every field has a <span class="error" id="titleError"> next to it.
   PHP prints its messages into the same span.
   --------------------------------------------------------------------- */
function showError(name, message) {
  setText(name + "Error", message);

  // A group of radio buttons has no element with this id
  const field = document.getElementById(name);
  if (field !== null) {
    field.style.borderColor = "red";
  }
}

function clearErrors(names) {
  for (const name of names) {
    setText(name + "Error", "");
    const field = document.getElementById(name);
    if (field !== null) {
      field.style.borderColor = "";       // "" gives the border back to style.css
    }
  }
}

// When PHP sent the form back with messages, give those fields a red border too
function markServerErrors() {
  const spans = document.getElementsByClassName("error");
  for (const span of spans) {
    if (span.id !== "" && span.textContent !== "") {
      showError(span.id.replace("Error", ""), span.textContent);
    }
  }
}
markServerErrors();


/* ---------------------------------------------------------------------
   3. CHECKING VALUES
   Each function answers true or false. The rules are the same as in
   helpers/validation.php. pattern.test(text) is the JavaScript version
   of preg_match(pattern, text) from Week 09.
   --------------------------------------------------------------------- */
function isLengthBetween(text, min, max) {
  return text.length >= min && text.length <= max;
}

function isValidEmail(email) {
  return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);      // something @ something . something
}

function isWholeNumber(text, min, max) {
  return /^\d+$/.test(text) && Number(text) >= min && Number(text) <= max;
}

// Name, email and phone: four forms ask for them (register, users, profile, passes)
function validateContact() {
  clearErrors(["full_name", "email", "phone"]);
  let isValid = true;

  const name = fieldValue("full_name");
  if (!isLengthBetween(name, 3, 60)) {
    showError("full_name", "Full name must be 3 to 60 characters.");
    isValid = false;
  } else if (!/^[a-zA-Z-' .]+$/.test(name)) {
    showError("full_name", "Use letters, spaces, dots and hyphens only.");
    isValid = false;
  }

  if (!isValidEmail(fieldValue("email"))) {
    showError("email", "Please enter a valid email address.");
    isValid = false;
  }

  if (!/^01\d{9}$/.test(fieldValue("phone"))) {
    showError("phone", "Phone must be 11 digits and start with 01.");
    isValid = false;
  }

  return isValid;
}

// A new password. It is read with .value and not with fieldValue(),
// because a space at the end belongs to the password.
function validatePassword() {
  clearErrors(["password"]);
  const password = document.getElementById("password").value;

  if (password.length < 8) {
    showError("password", "Password must be at least 8 characters.");
    return false;
  }
  if (!/\d/.test(password)) {
    showError("password", "Password must contain at least one digit.");
    return false;
  }
  return true;
}

function validateConfirm() {
  clearErrors(["confirm"]);
  if (document.getElementById("confirm").value !== document.getElementById("password").value) {
    showError("confirm", "Password and Confirm Password must match.");
    return false;
  }
  return true;
}


/* ---------------------------------------------------------------------
   4. DATES AND COUNTING WORDS
   Dates travel as text "YYYY-MM-DD", the format of <input type="date">
   and of MySQL. Two dates in this format can be compared with < and >.
   --------------------------------------------------------------------- */
const MONTH_NAMES = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];

// "2026-12-28" is shown to people as "28 Dec 2026"
function showDate(text) {
  const parts = text.split("-");                        // ["2026", "12", "28"]
  return parts[2] + " " + MONTH_NAMES[Number(parts[1]) - 1] + " " + parts[0];
}

// addDays("2026-12-28", 14) gives "2027-01-11"
function addDays(text, days) {
  const date = new Date(text);                          // midnight in UTC, so we also read it back in UTC
  date.setUTCDate(date.getUTCDate() + days);            // a day after the 31st moves on to the next month
  return date.toISOString().slice(0, 10);
}

// How many days from first to second. Negative when second is earlier.
function daysBetween(first, second) {
  const oneDay = 24 * 60 * 60 * 1000;                   // milliseconds in one day
  return Math.round((new Date(second) - new Date(first)) / oneDay);
}

// plural(1, "day") gives "1 day", plural(3, "day") gives "3 days"
function plural(count, word) {
  return count + " " + word + (count === 1 ? "" : "s");
}


/* ---------------------------------------------------------------------
   5. AJAX (Week 12): ask the server for JSON without loading a new page
   --------------------------------------------------------------------- */
async function getJson(url) {
  const response = await fetch(url);

  if (response.status === 401) {                        // the login has ended
    window.location.href = "index.php?page=login";
  }

  const data = await response.json();
  if (!response.ok) {                                   // fetch() does not treat 404 or 500 as an error
    throw new Error(data.error);                        // the message that sendError() wrote in PHP
  }
  return data;
}

// Loads the rows of a table and gives them to showRows(). Fast typing starts
// many searches, and an old answer can arrive after a newer one. The number
// makes sure that only the newest answer is shown.
let newestSearch = 0;

async function loadList(url, showRows, countId) {
  newestSearch++;
  const thisSearch = newestSearch;

  try {
    const data = await getJson(url);
    if (thisSearch === newestSearch) {
      showRows(data);
    }
  } catch (error) {
    setText(countId, "Could not load the list: " + error.message);
  }
}


/* ---------------------------------------------------------------------
   6. BUILDING TABLES AND THE POP-UP
   Values from the database are written with textContent and never with
   innerHTML. Then a stored <script> is shown as text and cannot run
   (XSS, Week 13).
   --------------------------------------------------------------------- */
function addCell(row, text) {
  const cell = document.createElement("td");
  cell.textContent = text;
  row.appendChild(cell);
  return cell;
}

// color is a class of style.css: green, orange, red, blue, grey or a role
function addBadge(cell, text, color) {
  const badge = document.createElement("span");
  badge.className = "badge " + color;
  badge.textContent = text;
  cell.appendChild(badge);
}

// Small grey text on its own line inside a cell
function addHint(cell, text) {
  const hint = document.createElement("div");
  hint.className = "hint";
  hint.textContent = text;
  cell.appendChild(hint);
}

function addEditLink(cell, url) {
  const link = document.createElement("a");
  link.href = url;
  link.className = "btn btn-small";
  link.textContent = "Edit";
  cell.appendChild(link);
}

function addButton(cell, text, color, onClick) {
  const button = document.createElement("button");
  button.type = "button";
  button.className = "btn btn-small " + color;
  button.textContent = text;
  button.addEventListener("click", onClick);
  cell.appendChild(button);
}

// One wide row for "No books found."
function showEmptyRow(tbody, columns, text) {
  const row = document.createElement("tr");
  const cell = addCell(row, text);
  cell.colSpan = columns;
  cell.className = "empty-row";
  tbody.appendChild(row);
}

// The pop-up of views/partials/delete_dialog.php. The class "show" displays it.
function openDeleteDialog(id, name, question) {
  document.getElementById("deleteId").value = id;
  setText("deleteName", name);
  setText("deleteQuestion", question);
  document.getElementById("deleteDialog").className = "overlay show";
}

function closeDeleteDialog() {
  document.getElementById("deleteDialog").className = "overlay";
}
