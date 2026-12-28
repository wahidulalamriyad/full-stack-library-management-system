/* =====================================================================
   profile.js  -  My Profile: two forms, two checks
   ===================================================================== */
function validateProfile() {
  return validateContact();              // name, email and phone: see common.js
}

function validateNewPassword() {
  clearErrors(["current"]);
  let isValid = true;

  if (document.getElementById("current").value === "") {
    showError("current", "Please enter your current password.");
    isValid = false;
  }

  const passwordIsValid = validatePassword();
  const confirmIsValid = validateConfirm();
  return isValid && passwordIsValid && confirmIsValid;
}
