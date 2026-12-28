/* =====================================================================
   fees.js  -  Membership Fee Calculator (visitor)
   ---------------------------------------------------------------------
   Everything happens in the browser, so the form is never sent: the
   function always returns false.
   ===================================================================== */
function calculateFee() {
  const form = document.getElementById("feeForm");

  // Find the radio button that is chosen, to read its data-... attributes
  let plan;
  for (const radio of document.getElementsByName("plan")) {
    if (radio.checked) {
      plan = radio;
    }
  }

  const price = Number(plan.getAttribute("data-price"));
  const months = Number(fieldValue("months"));
  const deposit = Number(form.getAttribute("data-deposit"));

  // Discounts are added together, in percent
  let discount = Number(selectedOption("months").getAttribute("data-discount"));
  if (document.getElementById("concession").checked) {
    discount += Number(form.getAttribute("data-concession"));
  }

  const subtotal = price * months;
  const saved = Math.round(subtotal * discount / 100);
  const total = subtotal - saved;

  setText("planName", plan.value);
  setText("planBooks", plan.getAttribute("data-books"));
  setText("feeSum", price + " Tk x " + plural(months, "month") + " = " + subtotal + " Tk");
  setText("feeDiscount", discount === 0 ? "Discount: none" : "Discount: " + discount + "% = -" + saved + " Tk");
  setText("feeTotal", total);
  setText("feeNote", "Plus a refundable card deposit of " + deposit + " Tk. First payment: " + (total + deposit) +
                     " Tk. That is about " + Math.round(total / months) + " Tk per month.");
  return false;
}

calculateFee();
