// Resolves the node to clone for each product card. Prefers a <template>
// (always present, even when the grid starts out with zero posts) and
// falls back to an already-rendered card in the DOM.
export function resolveCardTemplate(templateSelector, fallbackSelector) {
  const templateNode = templateSelector
    ? document.querySelector(templateSelector)
    : null;

  if (templateNode instanceof HTMLTemplateElement) {
    return templateNode.content.firstElementChild;
  }
  if (templateNode) return templateNode;

  return document.querySelector(fallbackSelector);
}

// Paints a single product's data onto a cloned .product-card template.
// Shared between filterProducts.js and loadMorePosts.js so both endpoints
// render the exact same markup.
export default function paintProductCard(card, post) {
  const titleElement = card.querySelector(".product-card__title");
  if (titleElement) titleElement.innerHTML = post.title ?? "";

  const skuElement = card.querySelector(".product-card__sku-value");
  if (skuElement) {
    skuElement.innerHTML = post.custom_fields?.sku__single_product ?? "";
  }

  const imageElement = card.querySelector(".product-card__image img");
  if (imageElement) {
    imageElement.src = post.featured_image ?? "";
    imageElement.alt = post.title ?? "";
  } else {
    const imageContainer = card.querySelector(".product-card__image");
    if (imageContainer && post.featured_image) {
      imageContainer.innerHTML = `<img src="${post.featured_image}" alt="${
        post.title ?? ""
      }">`;
    }
  }

  card.href = post.permalink ?? "#";
}
