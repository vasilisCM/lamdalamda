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

/***/ "./src/js/pages/products.js":
/*!**********************************!*\
  !*** ./src/js/pages/products.js ***!
  \**********************************/
/***/ (() => {

eval("// Products accordion: one category open at a time.\n// A link like /proionta/#laurokyd opens that category on load.\nfunction setOpen(item, open) {\n  const toggle = item.querySelector(\".js-accordion-toggle\");\n  const panel = item.querySelector(\".js-accordion-panel\");\n\n  item.classList.toggle(\"is-open\", open);\n  toggle.setAttribute(\"aria-expanded\", open ? \"true\" : \"false\");\n  panel.style.maxHeight = open ? `${panel.scrollHeight}px` : \"0px\";\n}\n\nfunction products() {\n  const items = [...document.querySelectorAll(\".js-accordion\")];\n  if (!items.length) return;\n\n  items.forEach((item) => {\n    const panel = item.querySelector(\".js-accordion-panel\");\n\n    item.querySelector(\".js-accordion-toggle\").addEventListener(\"click\", () => {\n      const open = !item.classList.contains(\"is-open\");\n      items.forEach((other) => {\n        if (other !== item) setOpen(other, false);\n      });\n      setOpen(item, open);\n    });\n\n    // Let the panel grow freely once opened (window resize, images).\n    panel.addEventListener(\"transitionend\", () => {\n      if (item.classList.contains(\"is-open\")) panel.style.maxHeight = \"none\";\n    });\n  });\n\n  const openFromHash = () => {\n    if (!window.location.hash) return;\n    const target = items.find(\n      (item) => `#${item.id}` === decodeURIComponent(window.location.hash)\n    );\n    if (!target) return;\n    items.forEach((other) => setOpen(other, other === target));\n    target.scrollIntoView({ behavior: \"smooth\", block: \"start\" });\n  };\n\n  openFromHash();\n  window.addEventListener(\"hashchange\", openFromHash);\n}\n\ndocument.addEventListener(\"DOMContentLoaded\", () => {\n  document.addEventListener(\"loaderDone\", products);\n});\n\n\n//# sourceURL=webpack://boilerplate/./src/js/pages/products.js?");

/***/ })

/******/ 	});
/************************************************************************/
/******/ 	
/******/ 	// startup
/******/ 	// Load entry module and return exports
/******/ 	// This entry module can't be inlined because the eval devtool is used.
/******/ 	var __webpack_exports__ = {};
/******/ 	__webpack_modules__["./src/js/pages/products.js"]();
/******/ 	
/******/ })()
;