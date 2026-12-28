/* =====================================================================
   passes.js  -  Visit Passes (visitor)
   ===================================================================== */

/* ---------- READ + SEARCH ---------- */
function loadPasses() {
  const url = "api/passes.php?q=" + encodeURIComponent(fieldValue("search")) +
              "&date=" + fieldValue("dateFilter");
  loadList(url, showPasses, "passCount");
}

// answer is { total: 2, passes: [ ... ] }
function showPasses(answer) {
  const tbody = document.getElementById("passTableBody");
  tbody.innerHTML = "";

  for (const pass of answer.passes) {
    const row = document.createElement("tr");
    addCell(row, "P-" + pass.pass_id);

    const name = addCell(row, pass.full_name);
    addHint(name, pass.email);

    addCell(row, pass.phone);

    const visit = addCell(row, showDate(pass.visit_date));
    visit.className = "date";
    addHint(visit, pass.slot);

    addCell(row, pass.purpose);
    addCell(row, 1 + pass.guests);

    const actions = addCell(row, "");
    if (pass.upcoming) {
      addEditLink(actions, "index.php?page=passes&edit=" + pass.pass_id);
      addButton(actions, "Cancel", "btn-danger", function () {
        openDeleteDialog(pass.pass_id, "P-" + pass.pass_id + " on " + showDate(pass.visit_date), "Cancel this pass?");
      });
    } else {
      addHint(actions, "Past visit");
    }
    tbody.appendChild(row);
  }

  if (answer.passes.length === 0) {
    showEmptyRow(tbody, 7, answer.total === 0 ? "You have no passes yet." : "No passes found.");
  }
  setText("passCount", "Showing " + answer.passes.length + " of " + answer.total + " passes");
}

function clearPassFilters() {
  document.getElementById("search").value = "";
  document.getElementById("dateFilter").value = "";
  loadPasses();
}


/* ---------------------------------------------------------------------
   Free places: when a date is chosen, ask the server how many people
   still fit into each time slot of that day.
   --------------------------------------------------------------------- */
async function loadPlaces() {
  const date = fieldValue("visit_date");
  clearErrors(["visit_date"]);

  if (date === "") {
    setText("placesHint", "Choose a date to see the free places.");
    return;
  }

  // A pass that is being edited must not count against itself
  const passId = document.getElementById("passForm").getAttribute("data-edit-id");
  try {
    const slots = await getJson("api/slots.php?date=" + date + "&pass_id=" + passId);

    const parts = [];
    for (const item of slots) {
      parts.push(item.slot + ": " + (item.problem === "" ? plural(item.places_left, "place") : "not available"));
    }
    setText("placesHint", parts.join(", "));
  } catch (error) {
    setText("placesHint", "");
    showError("visit_date", error.message);      // e.g. "Visit passes are not available on Fridays."
  }
}


/* ---------- CREATE + UPDATE: check the form ---------- */
function validatePass() {
  let isValid = validateContact();               // name, email and phone: see common.js
  clearErrors(["visit_date", "slot", "purpose", "guests"]);

  // PHP wrote the first and the last possible day into min and max
  const date = document.getElementById("visit_date");
  if (date.value === "") {
    showError("visit_date", "Please choose a date.");
    isValid = false;
  } else if (date.value < date.min) {
    showError("visit_date", "The date cannot be in the past.");
    isValid = false;
  } else if (date.value > date.max) {
    showError("visit_date", "You can book until " + showDate(date.max) + ".");
    isValid = false;
  } else if (new Date(date.value).getUTCDay() === 5) {
    showError("visit_date", "Visit passes are not available on Fridays.");
    isValid = false;
  }

  if (fieldValue("slot") === "") {
    showError("slot", "Please choose a time slot.");
    isValid = false;
  }

  if (radioValue("purpose") === "") {
    showError("purpose", "Please choose the purpose of your visit.");
    isValid = false;
  }

  const maxGuests = Number(document.getElementById("guests").max);
  if (!isWholeNumber(fieldValue("guests"), 0, maxGuests)) {
    showError("guests", "Extra guests must be from 0 to " + maxGuests + ".");
    isValid = false;
  }

  return isValid;
}

loadPasses();
if (fieldValue("visit_date") !== "") {
  loadPlaces();                                  // the page opened with a date: edit or a second try
}
