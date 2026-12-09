/*
 * ATTENTION: The "eval" devtool has been used (maybe by default in mode: "development").
 * This devtool is neither made for production nor for readable output files.
 * It uses "eval()" calls to create a separate source file in the browser devtools.
 * If you are trying to read the output file, select a different devtool (https://webpack.js.org/configuration/devtool/)
 * or disable the default devtool with "devtool: false".
 * If you are looking for production-ready output files, see mode: "production" (https://webpack.js.org/configuration/mode/).
 */
/******/ (() => { // webpackBootstrap
/******/ 	var __webpack_modules__ = ({

/***/ "./src/js/woocommerce/cart.js":
/*!************************************!*\
  !*** ./src/js/woocommerce/cart.js ***!
  \************************************/
/***/ (() => {

eval("console.log(\"Cart\");\r\n\r\ndocument.addEventListener(\"DOMContentLoaded\", function () {\r\n  const cartContainer = document.querySelector(\".cart-custom\"); // Parent container for delegation\r\n\r\n  // Function to handle enabling the Update Cart button\r\n  function enableUpdateCartButton() {\r\n    const updateCartButton = document.querySelector(\"[name='update_cart']\");\r\n    if (updateCartButton) {\r\n      updateCartButton.disabled = false;\r\n    }\r\n  }\r\n\r\n  if (cartContainer) {\r\n    cartContainer.addEventListener(\"click\", function (event) {\r\n      const target = event.target;\r\n\r\n      // Check if a plus or minus button was clicked\r\n      const isPlusButton = target.classList.contains(\"quantity__button--plus\");\r\n      const isMinusButton = target.classList.contains(\r\n        \"quantity__button--minus\"\r\n      );\r\n\r\n      if (isPlusButton || isMinusButton) {\r\n        const quantityInput = target\r\n          .closest(\".quantity\")\r\n          .querySelector(\".quantity__input\");\r\n\r\n        let currentValue = parseInt(quantityInput.value, 10) || 0;\r\n        const minValue = parseInt(quantityInput.min, 10) || 0;\r\n        const maxValue = parseInt(quantityInput.max, 10) || Infinity;\r\n\r\n        // Adjust the value based on the button type\r\n        if (isPlusButton && currentValue < maxValue) {\r\n          currentValue++;\r\n        } else if (isMinusButton && currentValue > minValue) {\r\n          currentValue--;\r\n        }\r\n\r\n        // Update the input value and trigger the change event\r\n        quantityInput.value = currentValue;\r\n        quantityInput.dispatchEvent(new Event(\"change\")); // Trigger WooCommerce quantity change\r\n\r\n        // Enable the Update Cart button\r\n        enableUpdateCartButton();\r\n      }\r\n    });\r\n\r\n    // Also enable Update Cart button if the quantity input value changes directly\r\n    cartContainer.addEventListener(\"change\", function (event) {\r\n      if (event.target.classList.contains(\"quantity__input\")) {\r\n        enableUpdateCartButton();\r\n      }\r\n    });\r\n\r\n    // Rebind logic after cart is updated via WooCommerce AJAX\r\n    document.body.addEventListener(\"updated_wc_div\", function () {\r\n      enableUpdateCartButton(); // Ensure the new Update Cart button is functional\r\n    });\r\n  }\r\n});\r\n\n\n//# sourceURL=webpack://boilerplate/./src/js/woocommerce/cart.js?");

/***/ })

/******/ 	});
/************************************************************************/
/******/ 	
/******/ 	// startup
/******/ 	// Load entry module and return exports
/******/ 	// This entry module can't be inlined because the eval devtool is used.
/******/ 	var __webpack_exports__ = {};
/******/ 	__webpack_modules__["./src/js/woocommerce/cart.js"]();
/******/ 	
/******/ })()
;