// The deferred script runs after the browser has read the page's HTML.
const printButton = document.querySelector(".print-button");

if (printButton) {
  printButton.addEventListener("click", function () {
    window.print();
  });
}

// If jQuery is unavailable, the project details remain visible.
if (window.jQuery) {
  const button = jQuery(".project-toggle");
  const details = jQuery(document.getElementById(button.attr("aria-controls")));

  if (button.length && details.length) {
    details.prop("hidden", true);
    button.prop("hidden", false);

    button.on("click", function () {
      const shouldExpand = details.prop("hidden");
      details.prop("hidden", !shouldExpand);
      button.attr("aria-expanded", String(shouldExpand));
      button.text(shouldExpand ? "Hide project details" : "Show project details");
    });
  }
}
