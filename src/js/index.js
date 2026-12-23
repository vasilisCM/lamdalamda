import loader from "./global/loader.js";
import stickyHeader from "./global/stickyHeader.js";
import hamburgerMenu from "./global/hamburgerMenu.js";
import backToTop from "./global/backToTop.js";
import toggleSearchForm from "./global/toggleSearchForm.js";
import textReveal from "./global/textReveal.js";
import scrollReveal from "./global/scrollReveal.js";
import networkMap from "./global/networkMap.js";

function global() {
  textReveal(".text-reveal");
  scrollReveal();
  networkMap();
  loader(".body", ".loader", ".loader__spinner");
  stickyHeader(".header", "header--sticky");
  hamburgerMenu(
    ".hamburger",
    "hamburger--pressed",
    ".main-menu",
    "main-menu--closed",
  );
  toggleSearchForm();
  backToTop(".back-to-top", "back-to-top--visible");
}

document.addEventListener("DOMContentLoaded", global);

/*
// Search
const searchToggle = document.querySelector(".search-form__button--toggle");
const searchForm = document.querySelector(".search");
const searchInput = document.querySelector(".search__input");
const closeSearchButton = document.querySelector(".search__close-button");

searchToggle.addEventListener("click", () => {
  searchForm.classList.add("search--open");
  searchInput.focus();
});
closeSearchButton.addEventListener("click", () => {
  searchForm.classList.remove("search--open");
});
*/

console.log("JavaScript");
