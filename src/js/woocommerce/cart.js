console.log("Cart");

document.addEventListener("DOMContentLoaded", function () {
  const cartContainer = document.querySelector(".cart-custom"); // Parent container for delegation

  // Function to handle enabling the Update Cart button
  function enableUpdateCartButton() {
    const updateCartButton = document.querySelector("[name='update_cart']");
    if (updateCartButton) {
      updateCartButton.disabled = false;
    }
  }

  if (cartContainer) {
    cartContainer.addEventListener("click", function (event) {
      const target = event.target;

      // Check if a plus or minus button was clicked
      const isPlusButton = target.classList.contains("quantity__button--plus");
      const isMinusButton = target.classList.contains(
        "quantity__button--minus"
      );

      if (isPlusButton || isMinusButton) {
        const quantityInput = target
          .closest(".quantity")
          .querySelector(".quantity__input");

        let currentValue = parseInt(quantityInput.value, 10) || 0;
        const minValue = parseInt(quantityInput.min, 10) || 0;
        const maxValue = parseInt(quantityInput.max, 10) || Infinity;

        // Adjust the value based on the button type
        if (isPlusButton && currentValue < maxValue) {
          currentValue++;
        } else if (isMinusButton && currentValue > minValue) {
          currentValue--;
        }

        // Update the input value and trigger the change event
        quantityInput.value = currentValue;
        quantityInput.dispatchEvent(new Event("change")); // Trigger WooCommerce quantity change

        // Enable the Update Cart button
        enableUpdateCartButton();
      }
    });

    // Also enable Update Cart button if the quantity input value changes directly
    cartContainer.addEventListener("change", function (event) {
      if (event.target.classList.contains("quantity__input")) {
        enableUpdateCartButton();
      }
    });

    // Rebind logic after cart is updated via WooCommerce AJAX
    document.body.addEventListener("updated_wc_div", function () {
      enableUpdateCartButton(); // Ensure the new Update Cart button is functional
    });
  }
});
