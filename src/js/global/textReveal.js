import gsap from "gsap";

// Wipe-in reveal for page titles (left to right), played once the loader is gone.
const textReveal = (selector) => {
  const items = gsap.utils.toArray(selector);
  if (!items.length) return;

  if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;

  gsap.set(items, { clipPath: "inset(0 100% 0 0)" });

  document.addEventListener(
    "loaderDone",
    () => {
      gsap.to(items, {
        clipPath: "inset(0 0% 0 0)",
        duration: 1.2,
        ease: "power3.inOut",
        stagger: 0.2,
      });
    },
    { once: true },
  );
};

export default textReveal;
