import paintProductCard, { resolveCardTemplate } from "./renderProductCard.js";

// Main function
export default async function filterProducts({
  html: {
    containerSelector = ".archive-grid",
    productSelector = ".product-card",
    templateSelector = ".product-card-template",
    buttonSelector = ".button--load-more",
    noMorePostsSelector = ".archive-grid__no-more-posts",
    loaderClass = "loader__spinner",
  } = {},
  wordpress: {
    postType = "product",
    categories = [],
    postsNumber = 3,
  } = {},
} = {}) {
  const container = document.querySelector(containerSelector);
  const button = document.querySelector(buttonSelector);
  const noMorePostsText = noMorePostsSelector
    ? document.querySelector(noMorePostsSelector)
    : null;
  const loader = document.querySelector(`.${loaderClass}`);

  if (!container) {
    console.error("Container selector is incorrect.");
    return;
  }

  if (loader) loader.classList.remove("hidden");
  if (button) button.style.display = "";
  if (noMorePostsText) noMorePostsText.style.display = "none";

  try {
    const formData = new FormData();
    formData.append("action", "filter_products");
    formData.append("postType", postType);
    formData.append("postsNumber", postsNumber);
    formData.append("offset", 0);
    categories.forEach((slug) => formData.append("product_categories[]", slug));

    const apiEndPoint = wordpressObject.ajaxUrl;
    const response = await fetch(apiEndPoint, {
      method: "POST",
      body: formData,
    });

    if (!response.ok) {
      throw new Error("Network response was not ok");
    }

    const result = await response.json();

    if (!result || !result.data) {
      throw new Error("Invalid response from API");
    }

    const postsInfo = result.data.data.postsInfo;
    const totalPosts = result.data.data.totalPosts;

    const templateElement = resolveCardTemplate(templateSelector, productSelector);
    if (!templateElement) {
      console.error("No product card template found.");
      return;
    }
    const templateClone = templateElement.cloneNode(true);

    // Clear the current grid (keep the loader)
    Array.from(container.children).forEach((child) => {
      if (!child.classList.contains(loaderClass)) {
        child.remove();
      }
    });

    postsInfo.forEach((post) => {
      const card = templateClone.cloneNode(true);
      paintProductCard(card, post);
      container.appendChild(card);
    });

    if (postsInfo.length === 0) {
      if (noMorePostsText) noMorePostsText.style.display = "block";
      if (button) button.style.display = "none";
    } else if (totalPosts <= postsInfo.length) {
      if (button) button.style.display = "none";
    }
  } catch (error) {
    console.error("Error filtering products:", error);
  } finally {
    if (loader) loader.classList.add("hidden");
  }
}
