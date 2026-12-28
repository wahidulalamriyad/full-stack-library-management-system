/* =====================================================================
   hours.js  -  Opening Hours Checker (visitor)
   ===================================================================== */

// "14:30" becomes 870 minutes after midnight, so two times can be compared
function toMinutes(time) {
  return Number(time.slice(0, 2)) * 60 + Number(time.slice(3, 5));
}

// 95 becomes "1 h 35 min"
function showMinutes(minutes) {
  return Math.floor(minutes / 60) + " h " + (minutes % 60) + " min";
}

// "20:00" becomes "8:00 PM"
function showTime(time) {
  const hour = Number(time.slice(0, 2));
  const hour12 = hour % 12 === 0 ? 12 : hour % 12;
  return hour12 + ":" + time.slice(3, 5) + (hour < 12 ? " AM" : " PM");
}

function checkOpen() {
  clearErrors(["time"]);
  const time = fieldValue("time");
  if (time === "") {
    showError("time", "Please choose a time.");
    return false;
  }

  const days = document.getElementById("day").options;
  const today = selectedOption("day");
  const tomorrow = days[(today.index + 1) % 7];            // after Saturday comes Sunday
  const opens = today.getAttribute("data-open");
  const closes = today.getAttribute("data-close");

  if (toMinutes(time) < toMinutes(opens)) {
    showAnswer("Closed", "red", "On " + today.text + " the library opens at " + showTime(opens) +
               ", in " + showMinutes(toMinutes(opens) - toMinutes(time)) + ".");
  } else if (toMinutes(time) >= toMinutes(closes)) {
    showAnswer("Closed", "red", "On " + today.text + " the library closed at " + showTime(closes) +
               ". Next day: " + tomorrow.text + " from " + showTime(tomorrow.getAttribute("data-open")) + ".");
  } else {
    const left = toMinutes(closes) - toMinutes(time);
    const text = "Open until " + showTime(closes) + ": " + showMinutes(left) + " left.";
    if (left <= 60) {
      showAnswer("Closing soon", "orange", text);
    } else {
      showAnswer("Open", "green", text);
    }
  }
  return false;                                            // the form is never sent
}

function showAnswer(status, color, text) {
  const badge = document.getElementById("openBadge");
  badge.className = "badge " + color;
  badge.textContent = status;
  setText("openText", text);
}

// Fills in the day and the time of this computer and checks them
function checkRightNow() {
  const now = new Date();
  const hours = String(now.getHours()).padStart(2, "0");       // 9 becomes "09"
  const minutes = String(now.getMinutes()).padStart(2, "0");

  document.getElementById("day").value = now.getDay();         // 0 = Sunday ... 6 = Saturday
  document.getElementById("time").value = hours + ":" + minutes;
  checkOpen();
}
