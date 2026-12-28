/* =====================================================================
   renew.js  -  Renew Book (student): preview of the new due date
   ===================================================================== */
function previewRenewal() {
  clearErrors(["loan_id"]);
  const isChosen = fieldValue("loan_id") !== "";
  showElement("renewPreview", isChosen);
  showElement("renewHint", !isChosen);
  if (!isChosen) {
    return;
  }

  const loan = selectedOption("loan_id");
  const dueDate = loan.getAttribute("data-due");
  const problem = loan.getAttribute("data-problem");         // "" when the loan can be renewed
  const renewDays = Number(document.getElementById("renewForm").getAttribute("data-renew-days"));

  setText("renewTitle", loan.getAttribute("data-title"));
  setText("oldDueDate", showDate(dueDate));
  setText("newDueDate", problem === "" ? showDate(addDays(dueDate, renewDays)) : "Cannot be renewed");
}

function validateRenewal() {
  clearErrors(["loan_id"]);

  if (fieldValue("loan_id") === "") {
    showError("loan_id", "Please choose a book to renew.");
    return false;
  }

  const problem = selectedOption("loan_id").getAttribute("data-problem");
  if (problem !== "") {
    showError("loan_id", problem);
    return false;
  }
  return true;
}
