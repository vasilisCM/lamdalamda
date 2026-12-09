import gsap from "gsap";

// Products accordion: one category open at a time.
// The opened category scrolls to the top of the screen (below the fixed header).
// A link like /proionta/#laurokyd opens that category on load.

const EASE = "power2.inOut";
const easeInOut = (t) => (t < 0.5 ? 2 * t * t : 1 - Math.pow(-2 * t + 2, 2) / 2); // same curve as power2.inOut

// Taller panels take a little longer, so the speed feels the same
function durationFor(panel) {
  const height = panel.scrollHeight;
  return gsap.utils.clamp(0.6, 1.1, 0.45 + height / 2000);
}

function setOpen(item, open, animate = true) {
  const toggle = item.querySelector(".js-accordion-toggle");
  const panel = item.querySelector(".js-accordion-panel");
  const duration = animate ? durationFor(panel) : 0;

  item.classList.toggle("is-open", open);
  toggle.setAttribute("aria-expanded", open ? "true" : "false");

  gsap.killTweensOf(panel);
  gsap.to(panel, {
    height: open ? "auto" : 0,
    duration,
    ease: EASE,
  });

  return duration;
}

function scrollToItem(item, closingAbove, duration) {
  const header = document.querySelector(".header");
  const offset = (header ? header.offsetHeight : 0) + 16;
  // Where the item will be once the panels above it have closed
  const top = item.getBoundingClientRect().top + window.scrollY - closingAbove - offset;

  if (window.lenis) {
    window.lenis.scrollTo(top, { duration: Math.max(duration, 0.6), easing: easeInOut });
  } else {
    window.scrollTo({ top, behavior: duration ? "smooth" : "auto" });
  }
}

function openItem(items, target, animate = true) {
  let closingAbove = 0;
  const targetIndex = items.indexOf(target);

  items.forEach((other, index) => {
    if (other !== target && other.classList.contains("is-open")) {
      if (index < targetIndex) {
        closingAbove += other.querySelector(".js-accordion-panel").offsetHeight;
      }
      setOpen(other, false, animate);
    }
  });

  const duration = setOpen(target, true, animate);
  scrollToItem(target, closingAbove, duration);
}

function products() {
  const items = [...document.querySelectorAll(".js-accordion")];
  if (!items.length) return;

  items.forEach((item) => {
    item.querySelector(".js-accordion-toggle").addEventListener("click", () => {
      if (item.classList.contains("is-open")) {
        setOpen(item, false);
      } else {
        openItem(items, item);
      }
    });
  });

  const openFromHash = (animate) => {
    if (!window.location.hash) return;
    const target = items.find(
      (item) => `#${item.id}` === decodeURIComponent(window.location.hash)
    );
    if (target) openItem(items, target, animate);
  };

  openFromHash(true);
  window.addEventListener("hashchange", () => openFromHash(true));
}

document.addEventListener("DOMContentLoaded", () => {
  document.addEventListener("loaderDone", products);
});
