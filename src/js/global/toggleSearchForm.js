function toggleSearchForm(
  toggleButtonSelector = ".search__toggle .search__submit-button",
  searchFormSelector = ".search__header",
  hiddenModifier = "search--hidden",
) {
  const toggleButton = document.querySelector(toggleButtonSelector);
  const searchForm = document.querySelector(searchFormSelector);
  const closeButton = searchForm?.querySelector(".search__close-button");

  if (!toggleButton || !searchForm || !closeButton) return;

  toggleButton.addEventListener("click", () => {
    searchForm.classList.toggle(hiddenModifier);
  });

  closeButton.addEventListener("click", () => {
    searchForm.classList.add(hiddenModifier);
  });
}

export default toggleSearchForm;
