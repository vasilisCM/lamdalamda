import filterProducts from "../services/filterProducts.js";

console.log("Archive Product");

document.addEventListener("DOMContentLoaded", function () {
  const filterContainer = document.querySelector(".woo-filters");

  // Attach event listener with event delegation
  filterContainer.addEventListener("change", async function (event) {
    if (event.target.tagName === "SELECT" || event.target.type === "range") {
      await filterProducts();
    }
  });
});
