// Products accordion: one category open at a time.
// The opened category scrolls to the top of the screen (below the fixed header).
// A link like /proionta/#laurokyd opens that category on load.

function setOpen(item, open, animate = true) {
  const toggle = item.querySelector(".js-accordion-toggle");
  const panel = item.querySelector(".js-accordion-panel");

  if (!animate) panel.style.transition = "none";

  // From "none" (fully open) back to a number, so closing can animate.
  if (!open && panel.style.maxHeight === "none") {
    panel.style.maxHeight = `${panel.scrollHeight}px`;
    panel.offsetHeight; // force reflow
  }

  item.classList.toggle("is-open", open);
  toggle.setAttribute("aria-expanded", open ? "true" : "false");
  panel.style.maxHeight = open ? `${panel.scrollHeight}px` : "0px";

  if (!animate) {
    panel.offsetHeight; // apply without transition
    panel.style.transition = "";
  }
}

function scrollToItem(item) {
  const header = document.querySelector(".header");
  const offset = (header ? header.offsetHeight : 0) + 16;
  const top = item.getBoundingClientRect().top + window.scrollY - offset;
  window.scrollTo({ top, behavior: "smooth" });
}

function openItem(items, target) {
  // Close the others at once, so the page above does not shift while we scroll.
  items.forEach((other) => {
    if (other !== target && other.classList.contains("is-open")) {
      setOpen(other, false, false);
    }
  });
  setOpen(target, true);
  scrollToItem(target);
}

function products() {
  const items = [...document.querySelectorAll(".js-accordion")];
  if (!items.length) return;

  items.forEach((item) => {
    const panel = item.querySelector(".js-accordion-panel");

    item.querySelector(".js-accordion-toggle").addEventListener("click", () => {
      if (item.classList.contains("is-open")) {
        setOpen(item, false);
      } else {
        openItem(items, item);
      }
    });

    // Let the panel grow freely once opened (window resize, fonts).
    panel.addEventListener("transitionend", () => {
      if (item.classList.contains("is-open")) panel.style.maxHeight = "none";
    });
  });

  const openFromHash = () => {
    if (!window.location.hash) return;
    const target = items.find(
      (item) => `#${item.id}` === decodeURIComponent(window.location.hash)
    );
    if (target) openItem(items, target);
  };

  openFromHash();
  window.addEventListener("hashchange", openFromHash);
}

document.addEventListener("DOMContentLoaded", () => {
  document.addEventListener("loaderDone", products);
});
