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

/***/ "./src/js/woocommerce/woocommerce.js":
/*!*******************************************!*\
  !*** ./src/js/woocommerce/woocommerce.js ***!
  \*******************************************/
/***/ (() => {

eval("console.log(\"WooCommerce\");\r\n\r\ndocument.addEventListener(\"DOMContentLoaded\", function () {\r\n  const quantityContainers = document.querySelectorAll(\r\n    \".single-product__quantity-container\"\r\n  );\r\n  const updateCartButton = document.querySelector(\"[name='update_cart']\"); // WooCommerce Update Cart button\r\n\r\n  quantityContainers.forEach((container) => {\r\n    const plusButton = container.querySelector(\".quantity__button--plus\");\r\n    const minusButton = container.querySelector(\".quantity__button--minus\");\r\n    const quantityInput = container.querySelector(\".quantity__input\");\r\n\r\n    const enableUpdateCartButton = () => {\r\n      if (updateCartButton) {\r\n        updateCartButton.disabled = false;\r\n      }\r\n    };\r\n\r\n    if (plusButton) {\r\n      plusButton.addEventListener(\"click\", () => {\r\n        const currentValue = parseInt(quantityInput.value, 10) || 0;\r\n        const maxValue = parseInt(quantityInput.max, 10) || Infinity;\r\n        if (currentValue < maxValue) {\r\n          quantityInput.value = currentValue + 1;\r\n          quantityInput.dispatchEvent(new Event(\"change\")); // Trigger WooCommerce quantity change\r\n          enableUpdateCartButton(); // Enable Update Cart button\r\n        }\r\n      });\r\n    }\r\n\r\n    if (minusButton) {\r\n      minusButton.addEventListener(\"click\", () => {\r\n        const currentValue = parseInt(quantityInput.value, 10) || 0;\r\n        const minValue = parseInt(quantityInput.min, 10) || 0;\r\n        if (currentValue > minValue) {\r\n          quantityInput.value = currentValue - 1;\r\n          quantityInput.dispatchEvent(new Event(\"change\")); // Trigger WooCommerce quantity change\r\n          enableUpdateCartButton(); // Enable Update Cart button\r\n        }\r\n      });\r\n    }\r\n\r\n    // Also enable Update Cart button if the quantity input value changes directly\r\n    quantityInput.addEventListener(\"change\", enableUpdateCartButton);\r\n  });\r\n});\r\n\n\n//# sourceURL=webpack://boilerplate/./src/js/woocommerce/woocommerce.js?");

/***/ })

/******/ 	});
/************************************************************************/
/******/ 	
/******/ 	// startup
/******/ 	// Load entry module and return exports
/******/ 	// This entry module can't be inlined because the eval devtool is used.
/******/ 	var __webpack_exports__ = {};
/******/ 	__webpack_modules__["./src/js/woocommerce/woocommerce.js"]();
/******/ 	
/******/ })()
;