/* =====================================================================
   issue.js  -  Issue Book (librarian)
   ---------------------------------------------------------------------
   PHP wrote the details of every book and student into data-...
   attributes, so this page needs no extra request to the server.
   ===================================================================== */
const issueForm = document.getElementById("issueForm");

function showDueDate() {
  const issueDate = fieldValue("issue_date");
  const loanDays = Number(issueForm.getAttribute("data-loan-days"));
  setText("dueDate", issueDate === "" ? "-" : showDate(addDays(issueDate, loanDays)));
}

function showIssueInfo() {
  let bookText = "";
  let studentText = "";

  if (fieldValue("book_id") !== "") {
    const book = selectedOption("book_id");
    bookText = book.getAttribute("data-title") + " by " + book.getAttribute("data-author") +
               ": shelf " + book.getAttribute("data-shelf") + ", " +
               book.getAttribute("data-available") + " of " + book.getAttribute("data-copies") +
               " copies on the shelf.";
  }

  if (fieldValue("user_id") !== "") {
    const student = selectedOption("user_id");
    studentText = student.getAttribute("data-name") + " holds " + student.getAttribute("data-holding") +
                  " of " + issueForm.getAttribute("data-max-books") + " books.";
  }

  if (bookText === "" && studentText === "") {
    bookText = "Choose a book and a student to see the details.";
  }
  setText("bookInfo", bookText);
  setText("studentInfo", studentText);
}

function validateIssue() {
  clearErrors(["book_id", "user_id", "issue_date"]);
  let isValid = true;

  if (fieldValue("book_id") === "") {
    showError("book_id", "Please choose a book.");
    isValid = false;
  }

  if (fieldValue("user_id") === "") {
    showError("user_id", "Please choose a student.");
    isValid = false;
  } else {
    const holding = Number(selectedOption("user_id").getAttribute("data-holding"));
    const maxBooks = Number(issueForm.getAttribute("data-max-books"));
    if (holding >= maxBooks) {
      showError("user_id", "This student already holds the maximum of " + maxBooks + " books.");
      isValid = false;
    }
  }

  // PHP wrote today's date into the max attribute of the input
  const issueDate = fieldValue("issue_date");
  if (issueDate === "") {
    showError("issue_date", "Please choose the issue date.");
    isValid = false;
  } else if (issueDate > document.getElementById("issue_date").max) {
    showError("issue_date", "The issue date cannot be in the future.");
    isValid = false;
  }

  return isValid;
}

showDueDate();
showIssueInfo();
