/* =====================================================================
   register.js  -  The registration page
   ===================================================================== */

// Runs when a type card is clicked, and once when the page opens
function chooseType() {
  const type = radioValue("role");
  showTypeFields(type);
  showElement("formBody", type !== "");

  // Give the chosen card another style
  for (const name of ["Student", "Librarian", "Visitor"]) {
    const card = document.getElementById("card" + name);
    card.className = name === type ? "type-option selected" : "type-option";
  }
}

// DHTML (Week 02): the button works only while the box is ticked
function toggleRegisterButton() {
  document.getElementById("registerButton").disabled = !document.getElementById("terms").checked;
}

function showPasswordStrength() {
  const password = document.getElementById("password").value;
  let text;

  if (password === "") {
    text = "";
  } else if (password.length < 8 || !/\d/.test(password)) {
    text = "Weak: use at least 8 characters with a digit";
  } else if (password.length < 12) {
    text = "Good password";
  } else {
    text = "Strong password";
  }
  setText("passwordHint", text);
}


/* ---------------------------------------------------------------------
   "This username is already taken", before the form is sent.
   Written with XMLHttpRequest, the older way of Week 12. The other pages
   use fetch(), so the project shows both.
   --------------------------------------------------------------------- */
let takenUsername = "";                  // the last name that the server called taken

function checkUsername() {
  const username = fieldValue("username");
  clearErrors(["username"]);
  setText("usernameHint", "");

  if (username.length < 4) {
    return;                              // too short: wait until the user has typed more
  }

  const xhttp = new XMLHttpRequest();
  xhttp.onload = function () {
    // Ignore the answer when the text was changed in the meantime
    if (xhttp.status !== 200 || username !== fieldValue("username")) {
      return;
    }
    const answer = JSON.parse(xhttp.responseText);
    if (answer.available) {
      setText("usernameHint", "This username is free.");
    } else {
      takenUsername = username;
      showError("username", "This username is already taken.");
    }
  };
  xhttp.open("GET", "api/usernames.php?username=" + encodeURIComponent(username), true);
  xhttp.send();
}


/* ---------------------------------------------------------------------
   Validation of the whole form. Every part is checked before the answer
   is given, so the user sees all mistakes at once.
   --------------------------------------------------------------------- */
function validateRegister() {
  const partsAreValid = [
    validateContact(),
    validatePersonal(),
    validateDetails(radioValue("role")),
    validateUsername(),
    validatePassword(),
    validateConfirm()
  ];
  return !partsAreValid.includes(false);
}

function validatePersonal() {
  clearErrors(["gender", "date_of_birth"]);
  let isValid = true;

  if (radioValue("gender") === "") {
    showError("gender", "Please select an option.");
    isValid = false;
  }
  if (fieldValue("date_of_birth") === "") {
    showError("date_of_birth", "Please enter a valid date of birth.");
    isValid = false;
  }
  return isValid;
}

function validateUsername() {
  const username = fieldValue("username");
  clearErrors(["username"]);

  if (!/^[a-zA-Z0-9._]{4,30}$/.test(username)) {
    showError("username", "Use 4 to 30 letters, digits, dots or underscores, without spaces.");
    return false;
  }
  if (username === takenUsername) {
    showError("username", "This username is already taken.");
    return false;
  }
  return true;                           // PHP asks the database again before it saves
}

// When the page opens: PHP may already have ticked a type (index.php?page=register&type=Student)
chooseType();
toggleRegisterButton();
