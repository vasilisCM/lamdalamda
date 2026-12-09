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

/***/ "./src/js/services/filterProducts.js":
/*!*******************************************!*\
  !*** ./src/js/services/filterProducts.js ***!
  \*******************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

eval("__webpack_require__.r(__webpack_exports__);\n/* harmony export */ __webpack_require__.d(__webpack_exports__, {\n/* harmony export */   \"default\": () => (/* binding */ filterProducts)\n/* harmony export */ });\n// Initialize Single Price Slider\r\nfunction initializePriceSlider(\r\n  minPrice = 0,\r\n  maxPrice = 1000,\r\n  currentValue = maxPrice\r\n) {\r\n  const priceSlider = document.querySelector(\".woo-filters__range\");\r\n  const minPriceDisplay = document.getElementById(\"min-price\");\r\n  const maxPriceDisplay = document.getElementById(\"max-price\");\r\n\r\n  // Set slider UI\r\n  console.log(priceSlider.min);\r\n  priceSlider.min = minPrice;\r\n  priceSlider.max = maxPrice;\r\n  priceSlider.value = currentValue;\r\n  // priceSlider.innerHTML = `\r\n  //   <input type=\"range\" id=\"price-range\" min=\"${minPrice}\" max=\"${maxPrice}\" value=\"${currentValue}\" step=\"1\">\r\n  // `;\r\n\r\n  const rangeInput = document.getElementById(\"price-range\");\r\n\r\n  // Update UI when slider changes\r\n  function updatePriceDisplay() {\r\n    maxPriceDisplay.innerHTML = `€${rangeInput.value}`; // Update max price dynamically\r\n  }\r\n\r\n  rangeInput.addEventListener(\"input\", updatePriceDisplay);\r\n  updatePriceDisplay(); // Set initial display\r\n}\r\n\r\ninitializePriceSlider();\r\n\r\n// Helper function for clearing field elements\r\nfunction clearFieldElements(elements) {\r\n  elements.forEach((element) => element.remove());\r\n}\r\n\r\n// Helper function for updating field elements\r\nfunction updateFieldElement(element, property, value) {\r\n  if (property === \"src\" || property === \"href\") {\r\n    element.setAttribute(property, value);\r\n  } else {\r\n    element[property] = value;\r\n  }\r\n}\r\n\r\nfunction updateFilterOptions(availableFilters) {\r\n  document.querySelectorAll(\".woo-filters select\").forEach((select) => {\r\n    const attribute = select.name;\r\n    if (availableFilters[attribute]) {\r\n      // Preserve selected value\r\n      const selectedValue = select.value;\r\n\r\n      // Clear existing options\r\n      select.innerHTML = `<option value=\"\">Select ${attribute.replace(\r\n        \"pa_\",\r\n        \"\"\r\n      )}</option>`;\r\n\r\n      // Append only available options with proper labels\r\n      Object.entries(availableFilters[attribute]).forEach(([slug, label]) => {\r\n        const option = document.createElement(\"option\");\r\n        option.value = slug;\r\n        option.textContent = label; // Use the proper formatted label\r\n        if (slug === selectedValue) {\r\n          option.selected = true;\r\n        }\r\n        select.appendChild(option);\r\n      });\r\n    }\r\n\r\n    // Update Price Slider dynamically\r\n    if (\r\n      availableFilters.min_price !== undefined &&\r\n      availableFilters.max_price !== undefined\r\n    ) {\r\n      initializePriceSlider(\r\n        availableFilters.min_price,\r\n        availableFilters.max_price,\r\n        availableFilters.max_price\r\n      );\r\n    }\r\n  });\r\n}\r\n\r\n// Main function\r\nasync function filterProducts({\r\n  html: {\r\n    containerSelector = \".archive-grid\",\r\n    productSelector = \".product-card\",\r\n    // buttonSelector = \".button--load-more\",\r\n    noMorePostsSelector = \".archive-grid__no-more-posts\",\r\n    loaderClass = \"archive-grid__loader\",\r\n    titleSelector = \".product-card__title\",\r\n    contentSelector = \".archive-grid__content\",\r\n    excerptSelector = \".archive-grid__excerpt\",\r\n    featuredImageSelector = \".product-card__image img\",\r\n    featuredImageCaptionSelector = \".archive-grid__featured-image-caption\",\r\n    permalinkSelector = \".product-card__link\",\r\n    priceRangeSelector = \".woo-filters__range\",\r\n    customFieldMappings = [],\r\n    makeWholePostLink = true,\r\n  } = {},\r\n  wordpress: {\r\n    postType = \"product\",\r\n    customTaxonomy = null,\r\n    termSlugs = null,\r\n    searchTerm = null,\r\n    postsNumber = 3,\r\n  } = {},\r\n} = {}) {\r\n  // Get elements\r\n\r\n  const container = document.querySelector(containerSelector);\r\n  //   const button = document.querySelector(buttonSelector);\r\n  // const noMorePostsText = noMorePostsSelector\r\n  //   ? document.querySelector(noMorePostsSelector)\r\n  //   : null;\r\n\r\n  // Set initial offset according to visible posts\r\n  const offset = document.querySelectorAll(productSelector).length;\r\n\r\n  if (!container) {\r\n    console.error(\"Container or button selector is incorrect.\");\r\n    return;\r\n  }\r\n\r\n  // Replace the button with a loader\r\n  const loader = document.querySelector(`.${loaderClass}`);\r\n  loader.classList.remove(\"hidden\");\r\n\r\n  // Price Range\r\n  const priceRange = document.querySelector(priceRangeSelector);\r\n\r\n  try {\r\n    // Prepare form data\r\n    const formData = new FormData();\r\n    formData.append(\"action\", \"filter_products\");\r\n    formData.append(\"postType\", postType);\r\n    if (customTaxonomy) formData.append(\"customTaxonomy\", customTaxonomy);\r\n    if (termSlugs) formData.append(\"termSlugs\", termSlugs);\r\n    if (searchTerm) formData.append(\"searchTerm\", searchTerm);\r\n    if (postsNumber) formData.append(\"postsNumber\", postsNumber);\r\n    if (priceRange) {\r\n      formData.append(\"max_price\", priceRange.value);\r\n    }\r\n    formData.append(\"offset\", offset);\r\n\r\n    // console.log(\"Sending data:\", Object.fromEntries(formData.entries()));\r\n\r\n    // Make AJAX request\r\n    const apiEndPoint = wordpressObject.ajaxUrl;\r\n\r\n    // Collect selected attributes\r\n    document.querySelectorAll(\".woo-filters select\").forEach((select) => {\r\n      if (select.value) {\r\n        formData.append(select.name, select.value);\r\n      }\r\n    });\r\n\r\n    const response = await fetch(apiEndPoint, {\r\n      method: \"POST\",\r\n      body: formData,\r\n    });\r\n\r\n    if (!response.ok) {\r\n      console.error(\"Network response was not ok:\", response);\r\n      throw new Error(\"Network response was not ok\");\r\n    }\r\n\r\n    const data = await response.json();\r\n    console.log(\"Filtered Products:\", data);\r\n\r\n    // Update filter dropdowns dynamically\r\n    updateFilterOptions(data.available_filters);\r\n\r\n    // const result = await response.json();\r\n\r\n    // console.log(\"Received result:\", result);\r\n\r\n    if (!data) {\r\n      throw new Error(\"Invalid response from API\");\r\n    }\r\n\r\n    const productsInfo = data.products;\r\n    // const totalProducts = data.totalProducts;\r\n    console.log(productsInfo);\r\n\r\n    const templateElement = document.querySelector(productSelector);\r\n    if (!templateElement) {\r\n      console.error(\"No product template found.\");\r\n      return;\r\n    }\r\n    const templateClone = templateElement.cloneNode(true);\r\n\r\n    Array.from(container.children).forEach((child) => {\r\n      if (!child.classList.contains(loaderClass)) {\r\n        child.remove();\r\n      }\r\n    });\r\n\r\n    if (productsInfo.length > 0) {\r\n      productsInfo.forEach((post) => {\r\n        // Clone an existing post to use as a template\r\n        const template = templateClone.cloneNode(true);\r\n\r\n        // Remove existing elements for mapped fields\r\n        const elementInfo = customFieldMappings.flatMap((mapping) => {\r\n          const fieldElements = template.querySelectorAll(mapping.selector);\r\n          if (fieldElements.length > 0) {\r\n            const firstElement = fieldElements[0];\r\n            const classList = [...firstElement.classList];\r\n            const parent = firstElement.parentNode;\r\n            clearFieldElements(Array.from(fieldElements));\r\n            return [{ mapping, classList, parent }];\r\n          }\r\n          return [];\r\n        });\r\n\r\n        // Update the cloned template with new data\r\n        const titleElement = template.querySelector(titleSelector);\r\n        const priceElement = template.querySelector(\".product-card__price\");\r\n        // Update the Add to Cart button\r\n        const addToCartElement = template.querySelector(\r\n          \".product-card__add-to-cart\"\r\n        );\r\n\r\n        // const contentElement = template.querySelector(contentSelector);\r\n        // const excerptElement = template.querySelector(excerptSelector);\r\n        const featuredImageElement = template.querySelector(\r\n          featuredImageSelector\r\n        );\r\n        // const featuredImageCaptionElement = template.querySelector(\r\n        //   featuredImageCaptionSelector\r\n        // );\r\n\r\n        // Paint UI\r\n        // Title\r\n        if (titleElement) titleElement.innerHTML = post.title; // Update the price\r\n\r\n        if (priceElement) {\r\n          priceElement.innerHTML = post.price_html; // Replace entire HTML to maintain WooCommerce's markup\r\n        }\r\n\r\n        if (addToCartElement) {\r\n          addToCartElement.innerHTML = post.add_to_cart_html;\r\n        }\r\n\r\n        // Content\r\n        // if (contentElement) contentElement.innerHTML = post.content;\r\n        // Excerpt\r\n        // if (excerptElement) excerptElement.innerHTML = post.excerpt;\r\n        // Image\r\n        console.log(featuredImageElement);\r\n        console.log(post.image);\r\n        if (featuredImageElement) {\r\n          featuredImageElement.src = post.image ?? \"\";\r\n          featuredImageElement.alt = post.title ?? \"\";\r\n        } else {\r\n          const featuredImageContainer = template.querySelector(\r\n            featuredImageSelector.split(\" \")[0]\r\n          );\r\n          if (featuredImageContainer) {\r\n            featuredImageContainer.innerHTML = `<img src=\"${\r\n              post.image ?? \"\"\r\n            }\" alt=\"${post.title ?? \"\"}\">`;\r\n          }\r\n        }\r\n\r\n        /*\r\n        // Image Caption\r\n        if (featuredImageCaptionElement)\r\n          featuredImageCaptionElement.innerHTML = post.image_caption;\r\n\r\n\r\n        // ACF\r\n        elementInfo.forEach(({ mapping, classList, parent }) => {\r\n          let value = post.custom_fields[mapping.fieldName];\r\n\r\n          // Handle repeater subfields\r\n          if (mapping.isRepeater) {\r\n            const repeaterValues = [];\r\n            for (let i = 0; i < value.length; i++) {\r\n              const nestedField = `${mapping.fieldName}_${i}_${mapping.subFieldName}`;\r\n              if (post.custom_fields[nestedField]) {\r\n                repeaterValues.push(post.custom_fields[nestedField]);\r\n              }\r\n            }\r\n            value = repeaterValues; // Store as array to iterate over\r\n          }\r\n\r\n          // console.log(value.length);\r\n\r\n          // Update field element\r\n          if (Array.isArray(value)) {\r\n            value.forEach((subValue) => {\r\n              const newElement = document.createElement(mapping.tag);\r\n              newElement.classList.add(...classList);\r\n              updateFieldElement(newElement, mapping.property, subValue);\r\n              parent.appendChild(newElement);\r\n            });\r\n          } else {\r\n            const newElement = document.createElement(mapping.tag);\r\n            newElement.classList.add(...classList);\r\n            updateFieldElement(newElement, mapping.property, value);\r\n            parent.appendChild(newElement);\r\n          }\r\n        });\r\n\r\n        */\r\n\r\n        if (makeWholePostLink) {\r\n          const linkElement = template.querySelector(permalinkSelector);\r\n          if (linkElement) {\r\n            linkElement.href = post.permalink;\r\n          } else {\r\n            template.href = post.permalink;\r\n          }\r\n        }\r\n\r\n        // Append the updated template to the container\r\n        container.appendChild(template);\r\n      });\r\n\r\n      loader.classList.add(\"hidden\");\r\n      //   loader.replaceWith(button);\r\n    }\r\n\r\n    // UP TO HERE!\r\n\r\n    // else {\r\n    //   if (noMorePostsText) {\r\n    //     noMorePostsText.style.display = \"block\";\r\n    //   }\r\n    //   loader.replaceWith(button);\r\n    //   button.style.display = \"none\";\r\n    // }\r\n  } catch (error) {\r\n    console.error(\"Error fetching posts:\", error);\r\n    // loader.replaceWith(button);\r\n    // if (noMorePostsText) {\r\n    //   noMorePostsText.style.display = \"block\";\r\n    // }\r\n    // button.style.display = \"none\";\r\n  }\r\n}\r\n\n\n//# sourceURL=webpack://boilerplate/./src/js/services/filterProducts.js?");

/***/ }),

/***/ "./src/js/woocommerce/archiveProduct.js":
/*!**********************************************!*\
  !*** ./src/js/woocommerce/archiveProduct.js ***!
  \**********************************************/
/***/ ((__unused_webpack_module, __webpack_exports__, __webpack_require__) => {

eval("__webpack_require__.r(__webpack_exports__);\n/* harmony import */ var _services_filterProducts_js__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../services/filterProducts.js */ \"./src/js/services/filterProducts.js\");\n\r\n\r\nconsole.log(\"Archive Product\");\r\n\r\ndocument.addEventListener(\"DOMContentLoaded\", function () {\r\n  const filterContainer = document.querySelector(\".woo-filters\");\r\n\r\n  // Attach event listener with event delegation\r\n  filterContainer.addEventListener(\"change\", async function (event) {\r\n    if (event.target.tagName === \"SELECT\" || event.target.type === \"range\") {\r\n      await (0,_services_filterProducts_js__WEBPACK_IMPORTED_MODULE_0__[\"default\"])();\r\n    }\r\n  });\r\n});\r\n\n\n//# sourceURL=webpack://boilerplate/./src/js/woocommerce/archiveProduct.js?");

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
/******/ 	var __webpack_exports__ = __webpack_require__("./src/js/woocommerce/archiveProduct.js");
/******/ 	
/******/ })()
;