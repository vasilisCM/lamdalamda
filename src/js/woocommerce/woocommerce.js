console.log("WooCommerce");

document.addEventListener("DOMContentLoaded", function () {
  const quantityContainers = document.querySelectorAll(
    ".single-product__quantity-container"
  );
  const updateCartButton = document.querySelector("[name='update_cart']"); // WooCommerce Update Cart button

  quantityContainers.forEach((container) => {
    const plusButton = container.querySelector(".quantity__button--plus");
    const minusButton = container.querySelector(".quantity__button--minus");
    const quantityInput = container.querySelector(".quantity__input");

    const enableUpdateCartButton = () => {
      if (updateCartButton) {
        updateCartButton.disabled = false;
      }
    };

    if (plusButton) {
      plusButton.addEventListener("click", () => {
        const currentValue = parseInt(quantityInput.value, 10) || 0;
        const maxValue = parseInt(quantityInput.max, 10) || Infinity;
        if (currentValue < maxValue) {
          quantityInput.value = currentValue + 1;
          quantityInput.dispatchEvent(new Event("change")); // Trigger WooCommerce quantity change
          enableUpdateCartButton(); // Enable Update Cart button
        }
      });
    }

    if (minusButton) {
      minusButton.addEventListener("click", () => {
        const currentValue = parseInt(quantityInput.value, 10) || 0;
        const minValue = parseInt(quantityInput.min, 10) || 0;
        if (currentValue > minValue) {
          quantityInput.value = currentValue - 1;
          quantityInput.dispatchEvent(new Event("change")); // Trigger WooCommerce quantity change
          enableUpdateCartButton(); // Enable Update Cart button
        }
      });
    }

    // Also enable Update Cart button if the quantity input value changes directly
    quantityInput.addEventListener("change", enableUpdateCartButton);
  });
});
