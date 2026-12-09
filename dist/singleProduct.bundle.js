/*
 * ATTENTION: The "eval" devtool has been used (maybe by default in mode: "development").
 * This devtool is neither made for production nor for readable output files.
 * It uses "eval()" calls to create a separate source file in the browser devtools.
 * If you are trying to read the output file, select a different devtool (https://webpack.js.org/configuration/devtool/)
 * or disable the default devtool with "devtool: false".
 * If you are looking for production-ready output files, see mode: "production" (https://webpack.js.org/configuration/mode/).
 */
/******/ (() => { // webpackBootstrap
/******/ 	"use strict";
/******/ 	var __webpack_modules__ = ({

/***/ "./src/js/logic/tabs.js":
/*!******************************!*\
  !*** ./src/js/logic/tabs.js ***!
  \******************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

eval("__webpack_require__.r(__webpack_exports__);\n/* harmony export */ __webpack_require__.d(__webpack_exports__, {\n/* harmony export */   \"default\": () => (__WEBPACK_DEFAULT_EXPORT__)\n/* harmony export */ });\nclass Tabs {\r\n  constructor(\r\n    tabsSelector = \".tabs\",\r\n    buttonSelector = \".tabs__button\",\r\n    contentSelector = \".tabs__content\",\r\n    activeButtonModifier = \"tabs__button--active\",\r\n    hiddenContentModifier = \"tabs__content--hidden\"\r\n  ) {\r\n    this.tabsSelector = tabsSelector;\r\n    this.buttonSelector = buttonSelector;\r\n    this.contentSelector = contentSelector;\r\n    this.activeButtonModifier = activeButtonModifier;\r\n    this.hiddenContentModifier = hiddenContentModifier;\r\n\r\n    this.tabsElement = null;\r\n    this.handleTabClick = null;\r\n  }\r\n\r\n  init() {\r\n    this.tabsElement = document.querySelector(this.tabsSelector);\r\n\r\n    // Initialize the first tab as active\r\n    const firstButton = this.tabsElement.querySelector(this.buttonSelector);\r\n    const firstContent = this.tabsElement.querySelector(this.contentSelector);\r\n\r\n    firstButton.classList.add(this.activeButtonModifier);\r\n    firstContent.classList.remove(this.hiddenContentModifier);\r\n\r\n    // We convert to array in order to use the indexOf() method\r\n    const buttons = Array.from(document.querySelectorAll(this.buttonSelector));\r\n    const contents = document.querySelectorAll(this.contentSelector);\r\n\r\n    // Tab Functionality\r\n    this.handleTabClick = (e) => {\r\n      const clickedTab = e.target.closest(this.buttonSelector);\r\n\r\n      // Check if clicked element was valid\r\n      if (!clickedTab) return;\r\n\r\n      // Get index of clicked tab\r\n      const clickedIndex = buttons.indexOf(clickedTab);\r\n\r\n      // Setactive/hidden button\r\n      buttons.forEach((tab, i) => {\r\n        tab.classList.toggle(this.activeButtonModifier, i === clickedIndex);\r\n      });\r\n\r\n      // Show/ Hide content\r\n      contents.forEach((content, index) => {\r\n        if (index === clickedIndex) {\r\n          content.classList.remove(this.hiddenContentModifier);\r\n        } else {\r\n          content.classList.add(this.hiddenContentModifier);\r\n        }\r\n      });\r\n    };\r\n    this.tabsElement.addEventListener(\"click\", this.handleTabClick);\r\n  }\r\n\r\n  destroy() {\r\n    if (!this.tabsElement || !this.handleTabClick) return;\r\n\r\n    // Remove the event listener\r\n    this.tabsElement.removeEventListener(\"click\", this.handleTabClick);\r\n\r\n    // Clear references\r\n    this.tabsElement = null;\r\n    this.handleTabClick = null;\r\n\r\n    // Reset button classes\r\n    const buttons = document.querySelectorAll(this.buttonSelector);\r\n    buttons.forEach((button) => {\r\n      button.classList.remove(this.activeButtonModifier);\r\n    });\r\n\r\n    // Reset content classes\r\n    const contents = document.querySelectorAll(this.contentSelector);\r\n    contents.forEach((content) => {\r\n      content.classList.add(this.hiddenContentModifier);\r\n    });\r\n  }\r\n}\r\n\r\n/* harmony default export */ const __WEBPACK_DEFAULT_EXPORT__ = (Tabs);\r\n\n\n//# sourceURL=webpack://boilerplate/./src/js/logic/tabs.js?");

/***/ }),

/***/ "./src/js/woocommerce/singleProduct.js":
/*!*********************************************!*\
  !*** ./src/js/woocommerce/singleProduct.js ***!
  \*********************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

eval("__webpack_require__.r(__webpack_exports__);\n/* harmony import */ var _logic_tabs_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../logic/tabs.js */ \"./src/js/logic/tabs.js\");\n\r\n\r\nconsole.log(\"Single Product\");\r\n\r\nconst tabs = new _logic_tabs_js__WEBPACK_IMPORTED_MODULE_0__[\"default\"](\".tabs\");\r\ntabs.init();\r\n\n\n//# sourceURL=webpack://boilerplate/./src/js/woocommerce/singleProduct.js?");

/***/ })

/******/ 	});
/************************************************************************/
/******/ 	// The module cache
/******/ 	var __webpack_module_cache__ = {};
/******/ 	
/******/ 	// The require function
/******/ 	function __webpack_require__(moduleId) {
/******/ 		// Check if module is in cache
/******/ 		var cachedModule = __webpack_module_cache__[moduleId];
/******/ 		if (cachedModule !== undefined) {
/******/ 			return cachedModule.exports;
/******/ 		}
/******/ 		// Create a new module (and put it into the cache)
/******/ 		var module = __webpack_module_cache__[moduleId] = {
/******/ 			// no module.id needed
/******/ 			// no module.loaded needed
/******/ 			exports: {}
/******/ 		};
/******/ 	
/******/ 		// Execute the module function
/******/ 		__webpack_modules__[moduleId](module, module.exports, __webpack_require__);
/******/ 	
/******/ 		// Return the exports of the module
/******/ 		return module.exports;
/******/ 	}
/******/ 	
/************************************************************************/
/******/ 	/* webpack/runtime/define property getters */
/******/ 	(() => {
/******/ 		// define getter functions for harmony exports
/******/ 		__webpack_require__.d = (exports, definition) => {
/******/ 			for(var key in definition) {
/******/ 				if(__webpack_require__.o(definition, key) && !__webpack_require__.o(exports, key)) {
/******/ 					Object.defineProperty(exports, key, { enumerable: true, get: definition[key] });
/******/ 				}
/******/ 			}
/******/ 		};
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/hasOwnProperty shorthand */
/******/ 	(() => {
/******/ 		__webpack_require__.o = (obj, prop) => (Object.prototype.hasOwnProperty.call(obj, prop))
/******/ 	})();
/******/ 	
/******/ 	/* webpack/runtime/make namespace object */
/******/ 	(() => {
/******/ 		// define __esModule on exports
/******/ 		__webpack_require__.r = (exports) => {
/******/ 			if(typeof Symbol !== 'undefined' && Symbol.toStringTag) {
/******/ 				Object.defineProperty(exports, Symbol.toStringTag, { value: 'Module' });
/******/ 			}
/******/ 			Object.defineProperty(exports, '__esModule', { value: true });
/******/ 		};
/******/ 	})();
/******/ 	
/************************************************************************/
/******/ 	
/******/ 	// startup
/******/ 	// Load entry module and return exports
/******/ 	// This entry module can't be inlined because the eval devtool is used.
/******/ 	var __webpack_exports__ = __webpack_require__("./src/js/woocommerce/singleProduct.js");
/******/ 	
/******/ })()
;