/* =====================================================================
   statistics.js  -  Statistics Report (admin)
   ---------------------------------------------------------------------
   Reads all numbers from api/statistics.php. "Refresh report" calls the
   same function again, so the page never has to be reloaded.
   ===================================================================== */
async function loadStatistics() {
  try {
    const report = await getJson("api/statistics.php");

    // The id of each number on the page is its name in the JSON answer
    const names = ["users", "active_users", "pending", "requests", "titles", "copies",
                   "on_loan", "overdue", "fines", "usage"];
    for (const name of names) {
      setText(name, report[name]);
    }

    setText("generated_at", "Made on " + report.generated_at);
    drawBars("roleChart", report.by_role);
    drawBars("categoryChart", report.by_category);
    showElement("reportError", false);
  } catch (error) {
    setText("reportError", "Could not load the report: " + error.message);
    showElement("reportError", true);
  }
}

// A bar chart from <div> elements. rows is [{name: "Admin", total: 1}, ...]
function drawBars(boxId, rows) {
  const box = document.getElementById(boxId);
  box.innerHTML = "";

  // The longest bar belongs to the largest number (at least 1, so we never divide by 0)
  let largest = 1;
  for (const item of rows) {
    if (item.total > largest) {
      largest = item.total;
    }
  }

  for (const item of rows) {
    const row = document.createElement("div");
    row.className = "bar-row";

    const label = document.createElement("span");
    label.className = "bar-label";
    label.textContent = item.name;

    const track = document.createElement("div");
    track.className = "bar-track";
    const bar = document.createElement("div");
    bar.className = "bar-fill";
    bar.style.width = item.total / largest * 100 + "%";
    track.appendChild(bar);

    const value = document.createElement("span");
    value.className = "bar-value";
    value.textContent = item.total;

    row.appendChild(label);
    row.appendChild(track);
    row.appendChild(value);
    box.appendChild(row);
  }
}

loadStatistics();
