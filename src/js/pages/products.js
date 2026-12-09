// Products accordion: one category open at a time.
// A link like /proionta/#laurokyd opens that category on load.
function setOpen(item, open) {
  const toggle = item.querySelector(".js-accordion-toggle");
  const panel = item.querySelector(".js-accordion-panel");

  item.classList.toggle("is-open", open);
  toggle.setAttribute("aria-expanded", open ? "true" : "false");
  panel.style.maxHeight = open ? `${panel.scrollHeight}px` : "0px";
}

function products() {
  const items = [...document.querySelectorAll(".js-accordion")];
  if (!items.length) return;

  items.forEach((item) => {
    const panel = item.querySelector(".js-accordion-panel");

    item.querySelector(".js-accordion-toggle").addEventListener("click", () => {
      const open = !item.classList.contains("is-open");
      items.forEach((other) => {
        if (other !== item) setOpen(other, false);
      });
      setOpen(item, open);
    });

    // Let the panel grow freely once opened (window resize, images).
    panel.addEventListener("transitionend", () => {
      if (item.classList.contains("is-open")) panel.style.maxHeight = "none";
    });
  });

  const openFromHash = () => {
    if (!window.location.hash) return;
    const target = items.find(
      (item) => `#${item.id}` === decodeURIComponent(window.location.hash)
    );
    if (!target) return;
    items.forEach((other) => setOpen(other, other === target));
    target.scrollIntoView({ behavior: "smooth", block: "start" });
  };

  openFromHash();
  window.addEventListener("hashchange", openFromHash);
}

document.addEventListener("DOMContentLoaded", () => {
  document.addEventListener("loaderDone", products);
});
