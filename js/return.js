/* =====================================================================
   return.js  -  Return & Fine (librarian)
   ---------------------------------------------------------------------
   Shows the fine while the librarian fills in the form. It is only a
   preview: calculateFine() in models/Loan.php works out the fine that
   is saved, because a visitor could change anything in the browser.
   ===================================================================== */
const returnForm = document.getElementById("returnForm");

function previewFine() {
  const returnDate = fieldValue("return_date");
  const isReady = fieldValue("loan_id") !== "" && returnDate !== "";
  showElement("fineBox", isReady);
  showElement("fineHint", !isReady);
  if (!isReady) {
    return;
  }

  const loan = selectedOption("loan_id");
  const dueDate = loan.getAttribute("data-due");
  const finePerDay = Number(returnForm.getAttribute("data-fine-per-day"));
  const isDamaged = document.getElementById("damaged").checked;

  const daysLate = Math.max(0, daysBetween(dueDate, returnDate));      // returned early: 0
  const lateFine = daysLate * finePerDay;
  const damageCharge = isDamaged ? Number(returnForm.getAttribute("data-damage-charge")) : 0;

  setText("fineTitle", loan.getAttribute("data-title"));
  setText("fineName", loan.getAttribute("data-name"));
  setText("fineDue", showDate(dueDate));
  setText("fineReturned", showDate(returnDate));
  setText("fineLate", plural(daysLate, "day") + " x " + finePerDay + " Tk = " + lateFine + " Tk");
  setText("fineDamage", damageCharge);
  setText("fineTotal", lateFine + damageCharge);

  // The colour shows how late the book is
  const badge = document.getElementById("fineBadge");
  if (daysLate === 0) {
    badge.className = "badge green";
    badge.textContent = "On time";
  } else {
    badge.className = daysLate <= 7 ? "badge orange" : "badge red";
    badge.textContent = plural(daysLate, "day") + " late";
  }
}

function validateReturn() {
  clearErrors(["loan_id", "return_date"]);
  let isValid = true;

  if (fieldValue("loan_id") === "") {
    showError("loan_id", "Please choose a loan.");
    isValid = false;
  }

  const returnDate = fieldValue("return_date");
  if (returnDate === "") {
    showError("return_date", "Please choose the return date.");
    isValid = false;
  } else if (returnDate > document.getElementById("return_date").max) {
    showError("return_date", "The return date cannot be in the future.");
    isValid = false;
  } else if (isValid) {
    const issued = selectedOption("loan_id").getAttribute("data-issued");
    if (returnDate < issued) {
      showError("return_date", "The return date cannot be before the issue date (" + showDate(issued) + ").");
      isValid = false;
    }
  }

  return isValid;
}

previewFine();            // the Overdue Report opens this page with a loan already chosen
