/* =====================================================================
   login.js  -  The login page
   ===================================================================== */

// Runs before the form is sent: return false keeps the user on the page
function validateLogin() {
  clearErrors(["login", "password"]);
  let isValid = true;

  if (fieldValue("login") === "") {
    showError("login", "Please enter your username or email.");
    isValid = false;
  }

  if (document.getElementById("password").value === "") {
    showError("password", "Please enter your password.");
    isValid = false;
  }

  return isValid;
}

// Changing the type of the input shows or hides the password
function togglePassword() {
  const isTicked = document.getElementById("showPassword").checked;
  document.getElementById("password").type = isTicked ? "text" : "password";
}

// The "Use" buttons of the demo accounts
function fillDemo(username, password) {
  document.getElementById("login").value = username;
  document.getElementById("password").value = password;
  clearErrors(["login", "password"]);
}
