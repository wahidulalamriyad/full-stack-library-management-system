/* =====================================================================
   rules.js  -  Library Rules (admin): live preview and validation
   ===================================================================== */
const RULE_NAMES = ["fine_per_day", "loan_days", "max_books", "renew_days", "max_renewals"];

// The limits are the min and max attributes that PHP wrote on the input
function isRuleValid(name) {
  const field = document.getElementById(name);
  return isWholeNumber(field.value, Number(field.min), Number(field.max));
}

function previewRules() {
  if (!isRuleValid("loan_days") || !isRuleValid("fine_per_day")) {
    setText("rulesPreview", "please correct the numbers first.");
    return;
  }

  const today = document.getElementById("rulesForm").getAttribute("data-today");
  const dueDate = addDays(today, Number(fieldValue("loan_days")));
  const cost = Number(fieldValue("fine_per_day")) * 3;
  setText("rulesPreview", "a book borrowed today is due on " + showDate(dueDate) +
                          ", and returning it 3 days late costs " + cost + " Tk.");
}

function validateRules() {
  clearErrors(RULE_NAMES);
  let isValid = true;

  for (const name of RULE_NAMES) {
    if (!isRuleValid(name)) {
      const field = document.getElementById(name);
      showError(name, "Enter a whole number from " + field.min + " to " + field.max + ".");
      isValid = false;
    }
  }
  return isValid;
}

previewRules();
