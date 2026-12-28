/* =====================================================================
   requests.js  -  My Book Requests (student)
   ===================================================================== */

/* ---------- READ + SEARCH ---------- */
function loadRequests() {
  const url = "api/requests.php?q=" + encodeURIComponent(fieldValue("search")) +
              "&status=" + fieldValue("statusFilter");
  loadList(url, showRequests, "requestCount");
}

// answer is { total: 4, requests: [ ... ] }
function showRequests(answer) {
  const statusColors = { Pending: "orange", Approved: "green", Rejected: "red" };
  const priorityColors = { Low: "grey", Normal: "blue", Urgent: "red" };
  const tbody = document.getElementById("requestTableBody");
  tbody.innerHTML = "";

  for (const request of answer.requests) {
    const row = document.createElement("tr");
    addCell(row, "R-" + request.request_id);

    const book = addCell(row, request.title);
    addHint(book, request.author);
    if (request.reply !== "") {
      addHint(book, "Librarian: " + request.reply);
    }

    addCell(row, request.request_type);
    addBadge(addCell(row, ""), request.priority, priorityColors[request.priority]);
    addCell(row, showDate(request.requested_on)).className = "date";
    addBadge(addCell(row, ""), request.status, statusColors[request.status]);

    const actions = addCell(row, "");
    if (request.status === "Pending") {
      addEditLink(actions, "index.php?page=requests&edit=" + request.request_id);
      addButton(actions, "Cancel", "btn-danger", function () {
        openDeleteDialog(request.request_id, request.title + " (R-" + request.request_id + ")", "Cancel this request?");
      });
    } else {
      addHint(actions, "Answered");
    }
    tbody.appendChild(row);
  }

  if (answer.requests.length === 0) {
    showEmptyRow(tbody, 7, answer.total === 0 ? "You have no requests yet." : "No requests found.");
  }
  setText("requestCount", "Showing " + answer.requests.length + " of " + answer.total + " requests");
}


/* ---------- CREATE + UPDATE: check the form ---------- */
function countReason() {
  setText("reasonCounter", document.getElementById("reason").value.length + " / 200 characters");
}

function validateRequest() {
  clearErrors(["title", "author", "request_type", "reason"]);
  let isValid = true;

  if (!isLengthBetween(fieldValue("title"), 2, 150)) {
    showError("title", "Title must be 2 to 150 characters.");
    isValid = false;
  }

  if (!isLengthBetween(fieldValue("author"), 3, 100)) {
    showError("author", "Author must be 3 to 100 characters.");
    isValid = false;
  }

  if (radioValue("request_type") === "") {
    showError("request_type", "Choose Purchase or Reserve.");
    isValid = false;
  }

  if (!isLengthBetween(fieldValue("reason"), 10, 200)) {
    showError("reason", "Please write 10 to 200 characters.");
    isValid = false;
  }

  return isValid;
}

countReason();
loadRequests();
