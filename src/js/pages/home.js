import gsap from "gsap";
import { ScrollTrigger } from "gsap/ScrollTrigger";

gsap.registerPlugin(ScrollTrigger);

const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

// Sectors: the 4 cards reveal one after the other (fade in + wipe up) when they reach the viewport
function sectorsCards() {
  const cards = gsap.utils.toArray(".sectors-home__card");
  if (!cards.length || reduceMotion) return;

  gsap.set(cards, { autoAlpha: 0, y: 40, clipPath: "inset(0 0 100% 0)" });

  document.addEventListener(
    "loaderDone",
    () => {
      ScrollTrigger.batch(cards, {
        start: "top 85%",
        once: true,
        onEnter: (batch) =>
          gsap.to(batch, {
            autoAlpha: 1,
            y: 0,
            clipPath: "inset(0 0 0% 0)",
            duration: 1.1,
            ease: "power3.out",
            stagger: 0.18,
            clearProps: "clipPath,transform",
          }),
      });
    },
    { once: true }
  );
}

document.addEventListener("DOMContentLoaded", sectorsCards);
