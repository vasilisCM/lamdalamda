import gsap from "gsap";
import { ScrollTrigger } from "gsap/ScrollTrigger";

gsap.registerPlugin(ScrollTrigger);

// Company page: reveal animations on scroll (each plays once).
// Initial states are set at once, the triggers start after the loader.

const START = "top 85%";

// Run fn(el) when el reaches the viewport
function onEnter(elements, fn) {
  elements.forEach((el) => {
    ScrollTrigger.create({ trigger: el, start: START, once: true, onEnter: () => fn(el) });
  });
}

// 1. Section titles: wipe from left to right (as the page titles)
function titles() {
  const items = gsap.utils.toArray(".company-main .basic-section h2");
  gsap.set(items, { clipPath: "inset(0 100% 0 0)" });
  return () =>
    onEnter(items, (el) =>
      gsap.to(el, { clipPath: "inset(0 0% 0 0)", duration: 1.2, ease: "power3.inOut", clearProps: "clipPath" })
    );
}

// 2. Texts with the gradient bar: the bar grows downwards, then the text fades in
function bars() {
  const items = gsap.utils.toArray(".company-main .company-bar");
  const inners = items.map((el) => {
    const inner = document.createElement("div");
    inner.className = "company-bar__inner";
    while (el.firstChild) inner.appendChild(el.firstChild);
    el.appendChild(inner);
    return inner;
  });
  gsap.set(items, { "--bar": 0 });
  gsap.set(inners, { autoAlpha: 0, x: 16 });
  return () =>
    onEnter(items, (el) => {
      gsap
        .timeline()
        .to(el, { "--bar": 1, duration: 0.8, ease: "power2.inOut" })
        .to(el.querySelector(".company-bar__inner"), { autoAlpha: 1, x: 0, duration: 0.8, ease: "power2.out" }, "-=0.3");
    });
}

// 4. Photos: curtain reveal from the bottom with a slight zoom out.
// Photos side by side (Who we are) follow each other.
function photos() {
  const items = gsap.utils.toArray(
    ".company-main .company-image, .strategy-company__image, .network-company__image"
  );
  gsap.set(items, { clipPath: "inset(100% 0 0 0)" });
  gsap.set(items.map((el) => el.querySelector("img")), { scale: 1.15 });
  return () =>
    onEnter(items, (el) => {
      const delay = el.classList.contains("who-company__image--2") ? 0.25 : 0;
      gsap.to(el, { clipPath: "inset(0% 0 0 0)", duration: 1.3, delay, ease: "power3.inOut", clearProps: "clipPath" });
      gsap.to(el.querySelector("img"), { scale: 1, duration: 1.8, delay, ease: "power3.out" });
    });
}

// 6. Values: icons pop in one after the other, title and text fade in with them
function values() {
  const items = gsap.utils.toArray(".values-company__item");
  gsap.set(items.map((el) => el.querySelector(".values-company__icon")), { autoAlpha: 0, scale: 0.9 });
  gsap.set(items.map((el) => el.querySelector(".values-company__body")), { autoAlpha: 0, y: 16 });
  return () =>
    ScrollTrigger.batch(items, {
      start: START,
      once: true,
      onEnter: (batch) => {
        batch.forEach((item, index) => {
          const delay = index * 0.18;
          gsap.to(item.querySelector(".values-company__icon"), { autoAlpha: 1, scale: 1, duration: 0.7, delay, ease: "back.out(1.7)" });
          gsap.to(item.querySelector(".values-company__body"), { autoAlpha: 1, y: 0, duration: 0.8, delay: delay + 0.1, ease: "power2.out" });
        });
      },
    });
}

function company() {
  if (!document.querySelector(".company-main")) return;
  if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;

  const starts = [titles(), bars(), photos(), values()];
  document.addEventListener("loaderDone", () => starts.forEach((start) => start()), { once: true });
}

document.addEventListener("DOMContentLoaded", company);
