/* =====================================================================
   user_fields.js  -  The extra fields of students, librarians, visitors
   ---------------------------------------------------------------------
   Used on two pages with the same fields: Register and Manage Users.
   ===================================================================== */

// Shows the fields of the chosen role and hides the other two groups
function showTypeFields(role) {
  showElement("studentFields", role === "Student");
  showElement("librarianFields", role === "Librarian");
  showElement("visitorFields", role === "Visitor");
}

// Checks only the fields of the chosen role
function validateDetails(role) {
  switch (role) {
    case "Student":
      return validateStudent();
    case "Librarian":
      return validateLibrarian();
    case "Visitor":
      return validateVisitor();
    default:
      return true;                       // an admin has no extra fields
  }
}

function validateStudent() {
  clearErrors(["student_id", "department", "semester"]);
  let isValid = true;

  if (!/^\d{2}-\d{5}-\d$/.test(fieldValue("student_id"))) {
    showError("student_id", "Use the format 23-51234-1.");
    isValid = false;
  }
  if (fieldValue("department") === "") {
    showError("department", "Please select a department.");
    isValid = false;
  }
  if (fieldValue("semester") === "") {
    showError("semester", "Please select a semester.");
    isValid = false;
  }
  return isValid;
}

function validateLibrarian() {
  clearErrors(["employee_id", "qualification", "experience_years", "shift"]);
  let isValid = true;

  if (!/^EMP-\d{4}$/.test(fieldValue("employee_id").toUpperCase())) {
    showError("employee_id", "Use the format EMP-1234.");
    isValid = false;
  }
  if (fieldValue("qualification") === "") {
    showError("qualification", "Please select a qualification.");
    isValid = false;
  }
  if (!isWholeNumber(fieldValue("experience_years"), 0, 40)) {
    showError("experience_years", "Enter a whole number from 0 to 40.");
    isValid = false;
  }
  if (radioValue("shift") === "") {
    showError("shift", "Please choose a shift.");
    isValid = false;
  }
  return isValid;
}

function validateVisitor() {
  clearErrors(["nid", "occupation", "organization", "address"]);
  let isValid = true;

  if (!/^(\d{10}|\d{13}|\d{17})$/.test(fieldValue("nid"))) {
    showError("nid", "NID must be 10, 13 or 17 digits.");
    isValid = false;
  }
  if (fieldValue("occupation") === "") {
    showError("occupation", "Please select an occupation.");
    isValid = false;
  }
  if (!isLengthBetween(fieldValue("organization"), 0, 100)) {
    showError("organization", "Organization must be 100 characters or less.");
    isValid = false;
  }
  if (!isLengthBetween(fieldValue("address"), 10, 200)) {
    showError("address", "Please write the full address (10 to 200 characters).");
    isValid = false;
  }
  return isValid;
}
