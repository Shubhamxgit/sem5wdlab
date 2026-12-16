// Plain JavaScript updates the character count while the student types.
const reason = document.getElementById("reason");
const reasonCount = document.getElementById("reason-count");

function updateCount() {
  reasonCount.textContent = reason.value.length + " / " + reason.maxLength + " characters";
}

reason.addEventListener("input", updateCount);
updateCount();

// jQuery shows a hint for the currently selected workshop.
if (window.jQuery) {
  const workshop = $("#workshop");
  const hint = $("#workshop-hint");

  function updateWorkshopHint() {
    const selectedOption = workshop.find("option:selected");
    hint.text(selectedOption.attr("data-hint") || "");
  }

  workshop.on("change", updateWorkshopHint);
  updateWorkshopHint();
}
