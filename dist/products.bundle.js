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

eval("// Products accordion: one category open at a time.\n// The opened category scrolls to the top of the screen (below the fixed header).\n// A link like /proionta/#laurokyd opens that category on load.\n\nfunction setOpen(item, open, animate = true) {\n  const toggle = item.querySelector(\".js-accordion-toggle\");\n  const panel = item.querySelector(\".js-accordion-panel\");\n\n  if (!animate) panel.style.transition = \"none\";\n\n  // From \"none\" (fully open) back to a number, so closing can animate.\n  if (!open && panel.style.maxHeight === \"none\") {\n    panel.style.maxHeight = `${panel.scrollHeight}px`;\n    panel.offsetHeight; // force reflow\n  }\n\n  item.classList.toggle(\"is-open\", open);\n  toggle.setAttribute(\"aria-expanded\", open ? \"true\" : \"false\");\n  panel.style.maxHeight = open ? `${panel.scrollHeight}px` : \"0px\";\n\n  if (!animate) {\n    panel.offsetHeight; // apply without transition\n    panel.style.transition = \"\";\n  }\n}\n\nfunction scrollToItem(item) {\n  const header = document.querySelector(\".header\");\n  const offset = (header ? header.offsetHeight : 0) + 16;\n  const top = item.getBoundingClientRect().top + window.scrollY - offset;\n  window.scrollTo({ top, behavior: \"smooth\" });\n}\n\nfunction openItem(items, target) {\n  // Close the others at once, so the page above does not shift while we scroll.\n  items.forEach((other) => {\n    if (other !== target && other.classList.contains(\"is-open\")) {\n      setOpen(other, false, false);\n    }\n  });\n  setOpen(target, true);\n  scrollToItem(target);\n}\n\nfunction products() {\n  const items = [...document.querySelectorAll(\".js-accordion\")];\n  if (!items.length) return;\n\n  items.forEach((item) => {\n    const panel = item.querySelector(\".js-accordion-panel\");\n\n    item.querySelector(\".js-accordion-toggle\").addEventListener(\"click\", () => {\n      if (item.classList.contains(\"is-open\")) {\n        setOpen(item, false);\n      } else {\n        openItem(items, item);\n      }\n    });\n\n    // Let the panel grow freely once opened (window resize, fonts).\n    panel.addEventListener(\"transitionend\", () => {\n      if (item.classList.contains(\"is-open\")) panel.style.maxHeight = \"none\";\n    });\n  });\n\n  const openFromHash = () => {\n    if (!window.location.hash) return;\n    const target = items.find(\n      (item) => `#${item.id}` === decodeURIComponent(window.location.hash)\n    );\n    if (target) openItem(items, target);\n  };\n\n  openFromHash();\n  window.addEventListener(\"hashchange\", openFromHash);\n}\n\ndocument.addEventListener(\"DOMContentLoaded\", () => {\n  document.addEventListener(\"loaderDone\", products);\n});\n\n\n//# sourceURL=webpack://boilerplate/./src/js/pages/products.js?");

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