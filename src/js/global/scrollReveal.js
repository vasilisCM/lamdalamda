import gsap from "gsap";
import { ScrollTrigger } from "gsap/ScrollTrigger";

gsap.registerPlugin(ScrollTrigger);

// Scroll reveals used across the site (each plays once, when the element reaches the viewport).
// Initial states are set at once, the triggers start after the loader.

const START = "top 85%";
const STAGGER = 0.2; // Between elements that reach the viewport together

// Section titles
const TITLES = [
  ".basic-section h2.heading-ml",
  ".list-products__heading",
].join(", ");

// Texts with the gradient bar (all built on %home-bar)
const BARS = [
  ".company-bar",
  ".sectors-bar",
  ".responsibility-bar",
  ".about-home__list-item",
  ".sectors-home__intro",
].join(", ");

// Framed photos
const PHOTOS = [
  ".company-image",
  ".strategy-company__image",
  ".network-company__image",
  ".about-home__image",
  ".about-home__image-2",
  ".sectors-home__image",
  ".news-home__image",
  ".intro-sectors__image",
  ".sector-item__image",
  ".intro-responsibility__image",
  ".block-responsibility__image",
  ".post-card__image",
].join(", ");

// Sector banners (pill shapes): wipe in from their own side
const BANNERS = ".sector-item__banner-image";

// Icon + text lists: icon pops, text fades
const POPS = [
  { item: ".values-company__item", icon: ".values-company__icon", body: ".values-company__body" },
  { item: ".block-responsibility__item", icon: ".block-responsibility__icon", body: "span" },
];

function batch(items, onEnter) {
  if (!items.length) return;
  ScrollTrigger.batch(items, { start: START, once: true, onEnter });
}

// 1. Titles: wipe from left to right (as the page titles)
function titles() {
  const items = gsap.utils.toArray(TITLES);
  gsap.set(items, { clipPath: "inset(0 100% 0 0)" });
  return () =>
    batch(items, (els) =>
      gsap.to(els, { clipPath: "inset(0 0% 0 0)", duration: 1.2, ease: "power3.inOut", stagger: STAGGER, clearProps: "clipPath" })
    );
}

// 2. Gradient bar grows downwards, then the text next to it fades in
function bars() {
  const items = gsap.utils.toArray(BARS);
  const inners = items.map((el) => {
    const inner = document.createElement("div");
    inner.className = "reveal-bar__inner";
    while (el.firstChild) inner.appendChild(el.firstChild);
    el.appendChild(inner);
    return inner;
  });
  gsap.set(items, { "--bar": 0 });
  gsap.set(inners, { autoAlpha: 0, x: 16 });
  return () =>
    batch(items, (els) =>
      els.forEach((el, index) => {
        gsap
          .timeline({ delay: index * STAGGER })
          .to(el, { "--bar": 1, duration: 0.8, ease: "power2.inOut" })
          .to(el.querySelector(".reveal-bar__inner"), { autoAlpha: 1, x: 0, duration: 0.8, ease: "power2.out" }, "-=0.3");
      })
    );
}

// 4. Photos: curtain from the bottom with a slight zoom out
function photos() {
  const items = gsap.utils.toArray(PHOTOS).filter((el) => el.querySelector("img"));
  gsap.set(items, { clipPath: "inset(100% 0 0 0)" });
  gsap.set(items.map((el) => el.querySelector("img")), { scale: 1.15 });
  return () =>
    batch(items, (els) =>
      els.forEach((el, index) => {
        const delay = index * STAGGER;
        gsap.to(el, { clipPath: "inset(0% 0 0 0)", duration: 1.3, delay, ease: "power3.inOut", clearProps: "clipPath" });
        // clearProps: hover effects (e.g. news cards zoom) use transform too
        gsap.to(el.querySelector("img"), { scale: 1, duration: 1.8, delay, ease: "power3.out", clearProps: "transform" });
      })
    );
}

// Sector banners: wipe in from the side they are attached to
function banners() {
  const items = gsap.utils.toArray(BANNERS);
  items.forEach((el) => {
    const fromRight = el.closest(".sector-item--right");
    gsap.set(el, { clipPath: fromRight ? "inset(0 0 0 100%)" : "inset(0 100% 0 0)" });
  });
  return () =>
    batch(items, (els) =>
      gsap.to(els, { clipPath: "inset(0 0% 0 0%)", duration: 1.3, ease: "power3.inOut", stagger: STAGGER, clearProps: "clipPath" })
    );
}

// 6. Icon lists: icons pop in one after the other, the text fades in with them
function pops() {
  const starts = POPS.map(({ item, icon, body }) => {
    const items = gsap.utils.toArray(item);
    items.forEach((el) => {
      gsap.set(el.querySelector(icon), { autoAlpha: 0, scale: 0.9 });
      gsap.set(el.querySelector(body), { autoAlpha: 0, y: 16 });
    });
    return () =>
      batch(items, (els) =>
        els.forEach((el, index) => {
          const delay = index * 0.18;
          gsap.to(el.querySelector(icon), { autoAlpha: 1, scale: 1, duration: 0.7, delay, ease: "back.out(1.7)" });
          gsap.to(el.querySelector(body), { autoAlpha: 1, y: 0, duration: 0.8, delay: delay + 0.1, ease: "power2.out" });
        })
      );
  });
  return () => starts.forEach((start) => start());
}

// Home sectors: the 4 cards reveal one after the other (fade in + wipe up)
function cards() {
  const items = gsap.utils.toArray(".sectors-home__card");
  gsap.set(items, { autoAlpha: 0, y: 40, clipPath: "inset(0 0 100% 0)" });
  return () =>
    batch(items, (els) =>
      gsap.to(els, {
        autoAlpha: 1,
        y: 0,
        clipPath: "inset(0 0 0% 0)",
        duration: 1.1,
        ease: "power3.out",
        stagger: 0.18,
        clearProps: "clipPath,transform",
      })
    );
}

const scrollReveal = () => {
  if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;

  const starts = [titles(), bars(), photos(), banners(), pops(), cards()];

  // Images that load late change the page height: recalculate the trigger points
  window.addEventListener("load", () => ScrollTrigger.refresh());
  document.addEventListener("loaderDone", () => starts.forEach((start) => start()), { once: true });
};

export default scrollReveal;
