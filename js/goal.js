/* =====================================================================
   goal.js  -  Reading Goal (student)
   ===================================================================== */

// PHP worked out the percentage. Here we only change the CSS of the bar
// with the DOM (Week 06: element.style.property).
function drawGoalBar() {
  const bar = document.getElementById("goalBar");
  const percent = Number(bar.getAttribute("data-percent"));
  bar.style.width = percent + "%";

  if (percent >= 100) {
    bar.style.backgroundColor = "#2E7D32";        // green: finished
  } else if (percent >= 50) {
    bar.style.backgroundColor = "#1565C0";        // blue: more than halfway
  } else {
    bar.style.backgroundColor = "#C75000";        // orange: started
  }
}

function validateGoal() {
  clearErrors(["goal_target"]);
  if (!isWholeNumber(fieldValue("goal_target"), 1, 100)) {
    showError("goal_target", "Enter a goal from 1 to 100 books.");
    return false;
  }
  return true;
}

function validateExtraBook() {
  clearErrors(["extra_title"]);
  if (!isLengthBetween(fieldValue("extra_title"), 2, 150)) {
    showError("extra_title", "Type a book title first (2 to 150 characters).");
    return false;
  }
  return true;
}

drawGoalBar();
