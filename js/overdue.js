/* =====================================================================
   overdue.js  -  Overdue Report (librarian): send a reminder with AJAX
   ---------------------------------------------------------------------
   Sends JSON to api/reminders.php with POST (Week 12). The page is not
   reloaded: only the button and the message box change.
   ===================================================================== */

// button is the element that was clicked (the word "this" in the onclick)
async function sendReminder(loanId, button) {
  button.disabled = true;                // no second click while we wait

  try {
    const response = await fetch("api/reminders.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ loan_id: loanId, csrf: fieldValue("csrf") })
    });
    const answer = await response.json();
    if (!response.ok) {
      throw new Error(answer.error);
    }

    button.textContent = "Sent";
    showReminderMessage("The reminder for " + answer.student + " was sent.", "success");
  } catch (error) {
    button.disabled = false;             // let the librarian try again
    showReminderMessage("The reminder was not sent: " + error.message, "error");
  }
}

function showReminderMessage(text, type) {
  const box = document.getElementById("reminderMessage");
  box.className = "message " + type;     // without the class "hidden" the box is visible
  box.textContent = text;
}
